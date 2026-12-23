<?php
require_once __DIR__ . '/includes/init.php';

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$token = $_POST['csrf_token'] ?? '';
if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
    echo json_encode(['success' => false, 'message' => 'Security token expired. Please refresh the page and try again.']);
    exit;
}

$name    = trim((string)($_POST['name'] ?? ''));
$email   = trim((string)($_POST['email'] ?? ''));
$rawPhone = trim((string)($_POST['phone'] ?? ''));
$subject = trim((string)($_POST['subject'] ?? 'General Inquiry'));
$message = trim((string)($_POST['message'] ?? ''));
$company = trim((string)($_POST['company'] ?? ''));

if ($name === '' || $email === '' || $rawPhone === '') {
    echo json_encode(['success' => false, 'message' => 'Please fill in your name, email, and mobile number.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
    exit;
}

// `inquiries.phone` column is varchar(11) in schema — safely fit last 10-11 digits
$digits = preg_replace('/[^0-9]/', '', $rawPhone);
$dbPhone = strlen($digits) > 10 ? substr($digits, -10) : $digits;
if (strlen($dbPhone) < 7) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid phone number.']);
    exit;
}

$fullMessage = $message;
if ($company !== '') {
    $fullMessage = "Company/Firm: " . $company . "\nPhone: " . $rawPhone . "\n\n" . $message;
}

$stmt = $conn->prepare("INSERT INTO inquiries (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Database error while saving inquiry.']);
    exit;
}

$stmt->bind_param("sssss", $name, $email, $dbPhone, $subject, $fullMessage);
$ok = $stmt->execute();
$stmt->close();

if ($ok) {
    echo json_encode([
        'success' => true,
        'message' => 'Thank you, ' . $name . '! Your inquiry has been received. Our team will contact you shortly.'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Could not save your inquiry right now. Please call or WhatsApp us directly.'
    ]);
}
