<?php
// Database configuration for Cental Car Rental Website
// Using SQLite for simplicity - no additional server setup required

class Database {
    private $db;

    public function __construct() {
        $this->connect();
        $this->createTables();
    }

    private function connect() {
        try {
            $this->db = new PDO('sqlite:cental.db');
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }

    private function createTables() {
        // Create contacts table
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS contacts (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                email TEXT NOT NULL,
                subject TEXT NOT NULL,
                message TEXT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");

        // Create bookings table
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS bookings (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                car_type TEXT NOT NULL,
                pickup_location TEXT NOT NULL,
                dropoff_location TEXT,
                pickup_date DATE NOT NULL,
                pickup_time TIME NOT NULL,
                dropoff_date DATE,
                dropoff_time TIME,
                name TEXT,
                email TEXT,
                phone TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");
    }

    public function insertContact($name, $email, $subject, $message) {
        try {
            $stmt = $this->db->prepare("INSERT INTO contacts (name, email, subject, message) VALUES (?, ?, ?, ?)");
            return $stmt->execute([$name, $email, $subject, $message]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function insertBooking($data) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO bookings (car_type, pickup_location, dropoff_location, pickup_date, pickup_time, dropoff_date, dropoff_time, name, email, phone)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            return $stmt->execute([
                $data['car_type'],
                $data['pickup_location'],
                $data['dropoff_location'],
                $data['pickup_date'],
                $data['pickup_time'],
                $data['dropoff_date'],
                $data['dropoff_time'],
                $data['name'],
                $data['email'],
                $data['phone']
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function getContacts() {
        try {
            $stmt = $this->db->query("SELECT * FROM contacts ORDER BY created_at DESC");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    public function getBookings() {
        try {
            $stmt = $this->db->query("SELECT * FROM bookings ORDER BY created_at DESC");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    // ============ Car CRUD Operations ============

    /**
     * Create cars table if not exists
     */
    private function createCarsTable() {
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS cars (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                type TEXT NOT NULL,
                price REAL NOT NULL,
                image TEXT,
                seats INTEGER DEFAULT 4,
                transmission TEXT DEFAULT 'AT/MT',
                fuel TEXT DEFAULT 'Petrol',
                year INTEGER DEFAULT 2015,
                mileage TEXT DEFAULT '0',
                description TEXT,
                available INTEGER DEFAULT 1,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");
    }

    /**
     * Get all cars
     * @return array
     */
    public function getCars() {
        try {
            $this->createCarsTable();
            $stmt = $this->db->query("SELECT * FROM cars ORDER BY created_at DESC");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Get car by ID
     * @param int $id
     * @return array|false
     */
    public function getCarById($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM cars WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Insert new car
     * @param array $data
     * @return bool
     */
    public function insertCar($data) {
        try {
            $this->createCarsTable();
            $stmt = $this->db->prepare("
                INSERT INTO cars (name, type, price, image, seats, transmission, fuel, year, mileage, description)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            return $stmt->execute([
                $data['name'],
                $data['type'],
                $data['price'],
                $data['image'] ?? '',
                $data['seats'] ?? 4,
                $data['transmission'] ?? 'AT/MT',
                $data['fuel'] ?? 'Petrol',
                $data['year'] ?? 2015,
                $data['mileage'] ?? '0',
                $data['description'] ?? ''
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Update car
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function updateCar($id, $data) {
        try {
            $stmt = $this->db->prepare("
                UPDATE cars SET 
                    name = ?,
                    type = ?,
                    price = ?,
                    image = ?,
                    seats = ?,
                    transmission = ?,
                    fuel = ?,
                    year = ?,
                    mileage = ?,
                    description = ?,
                    available = ?
                WHERE id = ?
            ");
            return $stmt->execute([
                $data['name'],
                $data['type'],
                $data['price'],
                $data['image'] ?? '',
                $data['seats'] ?? 4,
                $data['transmission'] ?? 'AT/MT',
                $data['fuel'] ?? 'Petrol',
                $data['year'] ?? 2015,
                $data['mileage'] ?? '0',
                $data['description'] ?? '',
                $data['available'] ?? 1,
                $id
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Delete car
     * @param int $id
     * @return bool
     */
    public function deleteCar($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM cars WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            return false;
        }
    }
}

// Initialize database
$db = new Database();
?>
