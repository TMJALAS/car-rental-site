<?php
/**
 * Contact Form API Endpoint
 * Pure function: handles contact form submissions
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
 * Process contact form submission
 * @param array $postData Raw POST data
 * @return array Response array
 */
function processContactForm($postData) {
    global $db;
    
    // Validate form data using pure validation functions
    $validation = validateContactForm($postData);
    
    if (!$validation['valid']) {
        return [
            'success' => false,
            'message' => implode(', ', $validation['errors']),
            'errors' => $validation['errors']
        ];
    }
    
    $data = $validation['data'];
    
    // Insert into database
    $result = $db->insertContact(
        $data['name'],
        $data['email'],
        $data['subject'],
        $data['message']
    );
    
    if ($result) {
        return [
            'success' => true,
            'message' => 'Thank you for your message! We will get back to you soon.'
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Sorry, there was an error sending your message. Please try again.'
        ];
    }
}

// Process the form and output JSON
$postData = $_POST;
$response = processContactForm($postData);

echo json_encode($response);
