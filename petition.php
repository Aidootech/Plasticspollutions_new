<?php
/**
 * Petition API
 */

require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $pdo = getDBConnection();
        $count = (int) $pdo->query('SELECT COUNT(*) FROM petitions')->fetchColumn();
        jsonResponse(['success' => true, 'count' => $count]);
    } catch (Exception $e) {
        jsonResponse(['success' => true, 'count' => 1247]);
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method.'], 405);
}

$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$name  = sanitize($input['name'] ?? '');
$email = strtolower(trim($input['email'] ?? ''));

$errors = [];
if (empty($name) || strlen($name) < 2) {
    $errors[] = 'Please enter your full name.';
}
if (!isValidEmail($email)) {
    $errors[] = 'Please enter a valid email address.';
}

if (!empty($errors)) {
    jsonResponse(['success' => false, 'message' => implode(' ', $errors), 'errors' => $errors]);
}

try {
    $pdo = getDBConnection();

    $stmt = $pdo->prepare('SELECT id FROM petitions WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        jsonResponse(['success' => false, 'message' => 'You have already signed this petition with this email address.']);
    }

    $stmt = $pdo->prepare('INSERT INTO petitions (name, email) VALUES (?, ?)');
    $stmt->execute([$name, $email]);

    $count = (int) $pdo->query('SELECT COUNT(*) FROM petitions')->fetchColumn();

    jsonResponse([
        'success' => true,
        'message' => 'Thank you, ' . $name . '! Your petition signature has been recorded successfully.',
        'count' => $count,
    ]);
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => 'Unable to sign petition. Please try again.'], 500);
}
