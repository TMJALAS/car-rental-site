<?php
/**
 * Pure Validation Functions
 * Centralized validation logic for all form inputs
 */

/**
 * Validate email address
 * @param string $email
 * @return array ['valid' => bool, 'error' => string|null]
 */
function validateEmail($email) {
    $email = trim($email ?? '');
    
    if (empty($email)) {
        return ['valid' => false, 'error' => 'Email is required'];
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['valid' => false, 'error' => 'Invalid email format'];
    }
    
    return ['valid' => true, 'error' => null, 'value' => $email];
}

/**
 * Validate required field
 * @param string $value
 * @param string $fieldName
 * @return array
 */
function validateRequired($value, $fieldName) {
    $value = trim($value ?? '');
    
    if (empty($value)) {
        return ['valid' => false, 'error' => "$fieldName is required"];
    }
    
    return ['valid' => true, 'error' => null, 'value' => $value];
}

/**
 * Validate phone number
 * @param string $phone
 * @return array
 */
function validatePhone($phone) {
    $phone = trim($phone ?? '');
    
    if (empty($phone)) {
        return ['valid' => false, 'error' => 'Phone number is required'];
    }
    
    // Basic phone validation - allows digits, spaces, dashes, plus sign
    if (!preg_match('/^[\d\s\-\+]{7,20}$/', $phone)) {
        return ['valid' => false, 'error' => 'Invalid phone number format'];
    }
    
    return ['valid' => true, 'error' => null, 'value' => $phone];
}

/**
 * Validate date format
 * @param string $date
 * @param string $fieldName
 * @return array
 */
function validateDate($date, $fieldName) {
    $date = trim($date ?? '');
    
    if (empty($date)) {
        return ['valid' => false, 'error' => "$fieldName is required"];
    }
    
    if (!strtotime($date)) {
        return ['valid' => false, 'error' => "Invalid $fieldName format"];
    }
    
    return ['valid' => true, 'error' => null, 'value' => $date];
}

/**
 * Validate time format
 * @param string $time
 * @param string $fieldName
 * @return array
 */
function validateTime($time, $fieldName) {
    $time = trim($time ?? '');
    
    if (empty($time)) {
        return ['valid' => false, 'error' => "$fieldName is required"];
    }
    
    return ['valid' => true, 'error' => null, 'value' => $time];
}

/**
 * Validate positive number
 * @param mixed $number
 * @param string $fieldName
 * @return array
 */
function validatePositiveNumber($number, $fieldName) {
    $number = floatval($number);
    
    if ($number <= 0) {
        return ['valid' => false, 'error' => "$fieldName must be greater than 0"];
    }
    
    return ['valid' => true, 'error' => null, 'value' => $number];
}

/**
 * Validate integer
 * @param mixed $integer
 * @param string $fieldName
 * @return array
 */
function validateInteger($integer, $fieldName) {
    $integer = intval($integer);
    
    if ($integer <= 0) {
        return ['valid' => false, 'error' => "Invalid $fieldName"];
    }
    
    return ['valid' => true, 'error' => null, 'value' => $integer];
}

/**
 * Validate contact form data
 * @param array $data
 * @return array ['valid' => bool, 'errors' => array, 'data' => array]
 */
function validateContactForm($data) {
    $errors = [];
    $validated = [];
    
    // Validate name
    $nameResult = validateRequired($data['name'] ?? '', 'Name');
    if (!$nameResult['valid']) {
        $errors[] = $nameResult['error'];
    } else {
        $validated['name'] = $nameResult['value'];
    }
    
    // Validate email
    $emailResult = validateEmail($data['email'] ?? '');
    if (!$emailResult['valid']) {
        $errors[] = $emailResult['error'];
    } else {
        $validated['email'] = $emailResult['value'];
    }
    
    // Validate subject
    $subjectResult = validateRequired($data['subject'] ?? '', 'Subject');
    if (!$subjectResult['valid']) {
        $errors[] = $subjectResult['error'];
    } else {
        $validated['subject'] = $subjectResult['value'];
    }
    
    // Validate message
    $messageResult = validateRequired($data['message'] ?? '', 'Message');
    if (!$messageResult['valid']) {
        $errors[] = $messageResult['error'];
    } else {
        $validated['message'] = $messageResult['value'];
    }
    
    return [
        'valid' => empty($errors),
        'errors' => $errors,
        'data' => $validated
    ];
}

/**
 * Validate booking form data
 * @param array $data
 * @return array ['valid' => bool, 'errors' => array, 'data' => array]
 */
function validateBookingForm($data) {
    $errors = [];
    $validated = [];
    
    // Validate car type
    $carTypeResult = validateRequired($data['car_type'] ?? '', 'Car type');
    if (!$carTypeResult['valid']) {
        $errors[] = $carTypeResult['error'];
    } else {
        $validated['car_type'] = $carTypeResult['value'];
    }
    
    // Validate pickup location
    $pickupResult = validateRequired($data['pickup_location'] ?? '', 'Pickup location');
    if (!$pickupResult['valid']) {
        $errors[] = $pickupResult['error'];
    } else {
        $validated['pickup_location'] = $pickupResult['value'];
    }
    
    // Validate dropoff location (optional)
    if (!empty($data['dropoff_location'])) {
        $validated['dropoff_location'] = trim($data['dropoff_location']);
    } else {
        $validated['dropoff_location'] = '';
    }
    
    // Validate pickup date
    $pickupDateResult = validateDate($data['pickup_date'] ?? '', 'Pickup date');
    if (!$pickupDateResult['valid']) {
        $errors[] = $pickupDateResult['error'];
    } else {
        $validated['pickup_date'] = $pickupDateResult['value'];
    }
    
    // Validate pickup time
    $pickupTimeResult = validateTime($data['pickup_time'] ?? '', 'Pickup time');
    if (!$pickupTimeResult['valid']) {
        $errors[] = $pickupTimeResult['error'];
    } else {
        $validated['pickup_time'] = $pickupTimeResult['value'];
    }
    
    // Validate dropoff date (optional)
    if (!empty($data['dropoff_date'])) {
        $dropoffDateResult = validateDate($data['dropoff_date'], 'Dropoff date');
        if (!$dropoffDateResult['valid']) {
            $errors[] = $dropoffDateResult['error'];
        } else {
            $validated['dropoff_date'] = $dropoffDateResult['value'];
        }
    } else {
        $validated['dropoff_date'] = '';
    }
    
    // Validate dropoff time (optional)
    if (!empty($data['dropoff_time'])) {
        $validated['dropoff_time'] = trim($data['dropoff_time']);
    } else {
        $validated['dropoff_time'] = '';
    }
    
    // Validate name
    $nameResult = validateRequired($data['name'] ?? '', 'Name');
    if (!$nameResult['valid']) {
        $errors[] = $nameResult['error'];
    } else {
        $validated['name'] = $nameResult['value'];
    }
    
    // Validate email
    $emailResult = validateEmail($data['email'] ?? '');
    if (!$emailResult['valid']) {
        $errors[] = $emailResult['error'];
    } else {
        $validated['email'] = $emailResult['value'];
    }
    
    // Validate phone
    $phoneResult = validatePhone($data['phone'] ?? '');
    if (!$phoneResult['valid']) {
        $errors[] = $phoneResult['error'];
    } else {
        $validated['phone'] = $phoneResult['value'];
    }
    
    return [
        'valid' => empty($errors),
        'errors' => $errors,
        'data' => $validated
    ];
}

/**
 * Validate car data for add/update
 * @param array $data
 * @param bool $isUpdate
 * @return array
 */
function validateCarForm($data, $isUpdate = false) {
    $errors = [];
    $validated = [];
    
    // Validate ID for update
    if ($isUpdate) {
        $idResult = validateInteger($data['id'] ?? 0, 'Car ID');
        if (!$idResult['valid']) {
            $errors[] = $idResult['error'];
        } else {
            $validated['id'] = $idResult['value'];
        }
    }
    
    // Validate name
    $nameResult = validateRequired($data['name'] ?? '', 'Car name');
    if (!$nameResult['valid']) {
        $errors[] = $nameResult['error'];
    } else {
        $validated['name'] = $nameResult['value'];
    }
    
    // Validate type
    $typeResult = validateRequired($data['type'] ?? '', 'Car type');
    if (!$typeResult['valid']) {
        $errors[] = $typeResult['error'];
    } else {
        $validated['type'] = $typeResult['value'];
    }
    
    // Validate price
    $priceResult = validatePositiveNumber($data['price'] ?? 0, 'Price');
    if (!$priceResult['valid']) {
        $errors[] = $priceResult['error'];
    } else {
        $validated['price'] = $priceResult['value'];
    }
    
    // Optional fields
    $validated['image'] = trim($data['image'] ?? '');
    $validated['seats'] = intval($data['seats'] ?? 0);
    $validated['transmission'] = trim($data['transmission'] ?? '');
    $validated['fuel'] = trim($data['fuel'] ?? '');
    $validated['year'] = intval($data['year'] ?? 0);
    $validated['mileage'] = trim($data['mileage'] ?? '');
    $validated['description'] = trim($data['description'] ?? '');
    $validated['available'] = isset($data['available']) ? 1 : 0;
    
    return [
        'valid' => empty($errors),
        'errors' => $errors,
        'data' => $validated
    ];
}
