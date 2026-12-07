<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
    exit;
}

// Sanitize input
function clean($value) {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

$name    = clean($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$dob     = clean($_POST['dob'] ?? '');
$gender  = clean($_POST['gender'] ?? '');
$course  = clean($_POST['course'] ?? '');
$address = clean($_POST['address'] ?? '');

// Server-side validation
if (strlen($name) < 3 || !filter_var($email, FILTER_VALIDATE_EMAIL)
    || !preg_match('/^[0-9]{10}$/', $phone) || $dob === ''
    || $gender === '' || $course === '' || strlen($address) < 5) {
    echo json_encode(['status' => 'error', 'message' => 'Please fill all fields correctly.']);
    exit;
}

date_default_timezone_set('Asia/Kolkata');

echo json_encode([
    'status' => 'success',
    'data' => [
        'id'      => 'REG' . rand(10000, 99999),
        'name'    => $name,
        'email'   => clean($email),
        'phone'   => clean($phone),
        'dob'     => date('d M Y', strtotime($dob)),
        'gender'  => $gender,
        'course'  => $course,
        'address' => nl2br($address),
        'time'    => date('d M Y, h:i A')
    ]
]);