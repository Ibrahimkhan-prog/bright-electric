<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed.']);
    exit;
}

require_once __DIR__ . '/includes/db.php';

// Accept both JSON body and form-encoded
$raw  = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!$data) $data = $_POST;

$name     = trim($data['name']    ?? '');
$email    = trim($data['email']   ?? '');
$phone    = trim($data['phone']   ?? '');
$message  = trim($data['message'] ?? '');
$services = $data['services'] ?? [];
if (is_array($services)) $services = implode(', ', $services);
$services = trim($services);
$ip       = $_SERVER['REMOTE_ADDR'] ?? '';

// Validate
$errors = [];
if ($name === '')                         $errors['name']    = 'Name is required.';
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL))
                                          $errors['email']   = 'A valid email is required.';
if ($message === '')                      $errors['message'] = 'Message is required.';

if ($errors) {
    http_response_code(422);
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

$db   = getDB();
$stmt = $db->prepare(
    'INSERT INTO contact_submissions (name, email, phone, services, message, ip_address)
     VALUES (:name, :email, :phone, :services, :message, :ip)'
);
$stmt->execute([
    ':name'     => $name,
    ':email'    => $email,
    ':phone'    => $phone,
    ':services' => $services,
    ':message'  => $message,
    ':ip'       => $ip,
]);

echo json_encode([
    'success' => true,
    'id'      => (int)$db->lastInsertId(),
    'message' => 'Thank you! We\'ll get back to you promptly.',
]);
