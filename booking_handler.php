<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get POST data
$car_type = trim($_POST['car_type'] ?? '');
$pickup_location = trim($_POST['pickup_location'] ?? '');
$dropoff_location = trim($_POST['dropoff_location'] ?? '');
$pickup_date = trim($_POST['pickup_date'] ?? '');
$pickup_time = trim($_POST['pickup_time'] ?? '');
$dropoff_date = trim($_POST['dropoff_date'] ?? '');
$dropoff_time = trim($_POST['dropoff_time'] ?? '');
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');

// Validation
$errors = [];

if (empty($car_type)) {
    $errors[] = 'Car type is required';
}

if (empty($pickup_location)) {
    $errors[] = 'Pickup location is required';
}

if (empty($pickup_date)) {
    $errors[] = 'Pickup date is required';
}

if (empty($pickup_time)) {
    $errors[] = 'Pickup time is required';
}

if (empty($name)) {
    $errors[] = 'Name is required';
}

if (empty($email)) {
    $errors[] = 'Email is required';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Invalid email format';
}

if (empty($phone)) {
    $errors[] = 'Phone number is required';
}

// Validate dates
if (!empty($pickup_date) && !strtotime($pickup_date)) {
    $errors[] = 'Invalid pickup date format';
}

if (!empty($dropoff_date) && !strtotime($dropoff_date)) {
    $errors[] = 'Invalid drop-off date format';
}

if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(', ', $errors)]);
    exit;
}

// Prepare booking data
$bookingData = [
    'car_type' => $car_type,
    'pickup_location' => $pickup_location,
    'dropoff_location' => $dropoff_location,
    'pickup_date' => $pickup_date,
    'pickup_time' => $pickup_time,
    'dropoff_date' => $dropoff_date,
    'dropoff_time' => $dropoff_time,
    'name' => $name,
    'email' => $email,
    'phone' => $phone
];

// Insert into database
if ($db->insertBooking($bookingData)) {
    echo json_encode(['success' => true, 'message' => 'Booking submitted successfully! We will contact you soon to confirm your reservation.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Sorry, there was an error processing your booking. Please try again.']);
}
?>
