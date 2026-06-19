<?php
/**
 * User Registration API
 * Handles sign-up with validation, password encryption, and visitor ID generation
 */

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method.'], 405);
}

$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;

$firstName = sanitize($input['first_name'] ?? '');
$lastName  = sanitize($input['last_name'] ?? '');
$email     = strtolower(trim($input['email'] ?? ''));
$password  = $input['password'] ?? '';
$confirm   = $input['confirm_password'] ?? '';

$errors = [];

if (empty($firstName) || strlen($firstName) < 2) {
    $errors[] = 'First name must be at least 2 characters.';
}
if (empty($lastName) || strlen($lastName) < 2) {
    $errors[] = 'Last name must be at least 2 characters.';
}
if (!isValidEmail($email)) {
    $errors[] = 'Please enter a valid email address.';
}
if (strlen($password) < 8) {
    $errors[] = 'Password must be at least 8 characters.';
}
if (!preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
    $errors[] = 'Password must contain at least one uppercase letter and one number.';
}
if ($password !== $confirm) {
    $errors[] = 'Passwords do not match.';
}

if (!empty($errors)) {
    jsonResponse(['success' => false, 'message' => implode(' ', $errors), 'errors' => $errors]);
}

try {
    $pdo = getDBConnection();

    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        jsonResponse(['success' => false, 'message' => 'An account with this email already exists.']);
    }

    $visitorId = generateVisitorId($pdo);
    $passwordHash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

    $stmt = $pdo->prepare(
        'INSERT INTO users (visitor_id, first_name, last_name, email, password_hash) VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute([$visitorId, $firstName, $lastName, $email, $passwordHash]);

    $userId = (int) $pdo->lastInsertId();

    loginUser([
        'id' => $userId,
        'visitor_id' => $visitorId,
        'first_name' => $firstName,
        'last_name' => $lastName,
    ]);

    jsonResponse([
        'success' => true,
        'message' => 'Registration successful! Welcome to PlasticPollutions.',
        'visitor_id' => $visitorId,
        'redirect' => 'dashboard.php',
    ]);
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => 'Registration failed. Please try again.'], 500);
}
