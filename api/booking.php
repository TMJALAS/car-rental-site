<?php
/**
 * Booking Form API Endpoint
 * Pure function: handles booking form submissions
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/validate.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false, 
        'message' => 'Invalid request method. Use POST.'
    ]);
    exit;
}

/**
 * Process booking form submission
 * @param array $postData Raw POST data
 * @return array Response array
 */
function processBookingForm($postData) {
    global $db;
    
    // Validate form data using pure validation functions
    $validation = validateBookingForm($postData);
    
    if (!$validation['valid']) {
        return [
            'success' => false,
            'message' => implode(', ', $validation['errors']),
            'errors' => $validation['errors']
        ];
    }
    
    $data = $validation['data'];
    
    // Insert into database
    $result = $db->insertBooking($data);
    
    if ($result) {
        return [
            'success' => true,
            'message' => 'Booking submitted successfully! We will contact you soon to confirm your reservation.'
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Sorry, there was an error processing your booking. Please try again.'
        ];
    }
}

// Process the form and output JSON
$postData = $_POST;
$response = processBookingForm($postData);

echo json_encode($response);
