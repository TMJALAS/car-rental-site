<?php
/**
 * Cars API Endpoint
 * Pure function: handles car CRUD operations
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/validate.php';

/**
 * Get all cars
 * @return array
 */
function getAllCars() {
    global $db;
    return $db->getCars();
}

/**
 * Get car by ID
 * @param int $id
 * @return array
 */
function getCar($id) {
    global $db;
    $car = $db->getCarById($id);
    if ($car) {
        return ['success' => true, 'car' => $car];
    } else {
        return ['success' => false, 'message' => 'Car not found'];
    }
}

/**
 * Add new car
 * @param array $data
 * @return array
 */
function addCar($data) {
    global $db;
    
    $validation = validateCarForm($data, false);
    
    if (!$validation['valid']) {
        return [
            'success' => false,
            'message' => implode(', ', $validation['errors']),
            'errors' => $validation['errors']
        ];
    }
    
    $carData = $validation['data'];
    $result = $db->insertCar($carData);
    
    if ($result) {
        return ['success' => true, 'message' => 'Car added successfully'];
    } else {
        return ['success' => false, 'message' => 'Failed to add car'];
    }
}

/**
 * Update car
 * @param array $data
 * @return array
 */
function updateCar($data) {
    global $db;
    
    $validation = validateCarForm($data, true);
    
    if (!$validation['valid']) {
        return [
            'success' => false,
            'message' => implode(', ', $validation['errors']),
            'errors' => $validation['errors']
        ];
    }
    
    $carData = $validation['data'];
    $id = $carData['id'];
    unset($carData['id']);
    
    $result = $db->updateCar($id, $carData);
    
    if ($result) {
        return ['success' => true, 'message' => 'Car updated successfully'];
    } else {
        return ['success' => false, 'message' => 'Failed to update car'];
    }
}

/**
 * Delete car
 * @param int $id
 * @return array
 */
function deleteCar($id) {
    global $db;
    
    $id = intval($id);
    
    if ($id <= 0) {
        return ['success' => false, 'message' => 'Invalid car ID'];
    }
    
    $result = $db->deleteCar($id);
    
    if ($result) {
        return ['success' => true, 'message' => 'Car deleted successfully'];
    } else {
        return ['success' => false, 'message' => 'Failed to delete car'];
    }
}

// Route the request based on method and action
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($method) {
    case 'GET':
        if ($action === 'get') {
            $id = intval($_GET['id'] ?? 0);
            if ($id > 0) {
                echo json_encode(getCar($id));
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid car ID']);
            }
        } else {
            // List all cars (default)
            $cars = getAllCars();
            echo json_encode(['success' => true, 'cars' => $cars]);
        }
        break;

    case 'POST':
        switch ($action) {
            case 'add':
                echo json_encode(addCar($_POST));
                break;
                
            case 'update':
                echo json_encode(updateCar($_POST));
                break;
                
            case 'delete':
                $id = intval($_POST['id'] ?? 0);
                echo json_encode(deleteCar($id));
                break;
                
            default:
                echo json_encode(['success' => false, 'message' => 'Invalid action for POST']);
        }
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
