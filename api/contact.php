<?php
/**
 * Contact form API
 */

require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method.'], 405);
}

$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;

$name    = sanitize($input['name'] ?? '');
$email   = strtolower(trim($input['email'] ?? ''));
$subject = sanitize($input['subject'] ?? '');
$message = sanitize($input['message'] ?? '');

$errors = [];
if (empty($name) || strlen($name) < 2) {
    $errors[] = 'Please enter your name.';
}
if (!isValidEmail($email)) {
    $errors[] = 'Please enter a valid email address.';
}
if (empty($subject)) {
    $errors[] = 'Subject is required.';
}
if (empty($message) || strlen($message) < 10) {
    $errors[] = 'Message must be at least 10 characters.';
}

if (!empty($errors)) {
    jsonResponse(['success' => false, 'message' => implode(' ', $errors), 'errors' => $errors]);
}

try {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare(
        'INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([$name, $email, $subject, $message]);

    jsonResponse([
        'success' => true,
        'message' => 'Thank you for your message! We will get back to you soon.',
    ]);
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => 'Failed to send message. Please try again.'], 500);
}
