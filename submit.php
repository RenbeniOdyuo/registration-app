<?php
header('Content-Type: application/json');
require __DIR__ . '/db.php';
date_default_timezone_set('Asia/Kolkata');

function fail($message) {
    echo json_encode(['status' => 'error', 'message' => $message]);
    exit;
}
function e($v) { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail('Invalid request.');

$d = [];
foreach (['name', 'email', 'phone', 'dob', 'gender', 'course', 'address'] as $key) {
    $value = $_POST[$key] ?? '';
    $d[$key] = is_string($value) ? trim($value) : '';
}

$dob = DateTime::createFromFormat('Y-m-d', $d['dob']);
if (strlen($d['name']) < 3 || !filter_var($d['email'], FILTER_VALIDATE_EMAIL)
    || !preg_match('/^[0-9]{10}$/', $d['phone']) || !$dob
    || $d['gender'] === '' || $d['course'] === '' || strlen($d['address']) < 5) {
    fail('Please fill all fields correctly.');
}

try {
    $pdo = db();
    $stmt = $pdo->prepare('INSERT INTO registrations
        (name, email, phone, dob, gender, course, address, created_at)
        VALUES (:name, :email, :phone, :dob, :gender, :course, :address, :created_at)');
    $stmt->execute($d + ['created_at' => date('Y-m-d H:i:s')]);
    $id = $pdo->lastInsertId();
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    fail('Could not save your registration. Please try again.');
}

$out = array_map('e', $d);
$out['id']      = 'REG' . str_pad($id, 5, '0', STR_PAD_LEFT);
$out['dob']     = $dob->format('d M Y');
$out['address'] = nl2br($out['address']);
$out['time']    = date('d M Y, h:i A');

echo json_encode(['status' => 'success', 'data' => $out]);