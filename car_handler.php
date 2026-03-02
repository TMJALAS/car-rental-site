<?php
require_once 'database.php';

header('Content-Type: application/json');

$db = new Database();

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'get':
        $id = intval($_GET['id'] ?? 0);
        if ($id > 0) {
            $car = $db->getCarById($id);
            if ($car) {
                echo json_encode(['success' => true, 'car' => $car]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Car not found']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid car ID']);
        }
        break;

    case 'add':
        $name = trim($_POST['name'] ?? '');
        $type = trim($_POST['type'] ?? '');
        $price = floatval($_POST['price'] ?? 0);
        $image = trim($_POST['image'] ?? '');
        $seats = intval($_POST['seats'] ?? 0);
        $transmission = trim($_POST['transmission'] ?? '');
        $fuel = trim($_POST['fuel'] ?? '');
        $year = intval($_POST['year'] ?? 0);
        $mileage = trim($_POST['mileage'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if (empty($name) || empty($type) || $price <= 0) {
            echo json_encode(['success' => false, 'message' => 'Name, type, and price are required']);
        } else {
            if ($db->insertCar($name, $type, $price, $image, $seats, $transmission, $fuel, $year, $mileage, $description)) {
                echo json_encode(['success' => true, 'message' => 'Car added successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to add car']);
            }
        }
        break;

    case 'update':
        $id = intval($_POST['id'] ?? 0);
        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'type' => trim($_POST['type'] ?? ''),
            'price' => floatval($_POST['price'] ?? 0),
            'image' => trim($_POST['image'] ?? ''),
            'seats' => intval($_POST['seats'] ?? 0),
            'transmission' => trim($_POST['transmission'] ?? ''),
            'fuel' => trim($_POST['fuel'] ?? ''),
            'year' => intval($_POST['year'] ?? 0),
            'mileage' => trim($_POST['mileage'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'available' => isset($_POST['available']) ? 1 : 0
        ];

        if ($id <= 0 || empty($data['name']) || empty($data['type']) || $data['price'] <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid data provided']);
        } else {
            if ($db->updateCar($id, $data)) {
                echo json_encode(['success' => true, 'message' => 'Car updated successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update car']);
            }
        }
        break;

    case 'delete':
        $id = intval($_POST['id'] ?? 0);
        if ($id > 0) {
            if ($db->deleteCar($id)) {
                echo json_encode(['success' => true, 'message' => 'Car deleted successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete car']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid car ID']);
        }
        break;

    case 'list':
        $cars = $db->getCars();
        echo json_encode(['success' => true, 'cars' => $cars]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}
?>
