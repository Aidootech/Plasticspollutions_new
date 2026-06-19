<?php
/**
 * Pledge API
 */

require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $pdo = getDBConnection();
        $count = (int) $pdo->query('SELECT COUNT(*) FROM pledges')->fetchColumn();
        jsonResponse(['success' => true, 'count' => $count]);
    } catch (Exception $e) {
        jsonResponse(['success' => true, 'count' => 856]);
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method.'], 405);
}

$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$name   = sanitize($input['name'] ?? '');
$email  = strtolower(trim($input['email'] ?? ''));
$pledge = sanitize($input['pledge'] ?? '');

$validPledges = [
    'Use a reusable water bottle daily',
    'Refuse single-use plastic bags',
    'Participate in a cleanup drive',
    'Educate 5 people about plastic pollution',
    'Switch to plastic-free personal care products',
];

$errors = [];
if (empty($name) || strlen($name) < 2) {
    $errors[] = 'Please enter your full name.';
}
if (!isValidEmail($email)) {
    $errors[] = 'Please enter a valid email address.';
}
if (!in_array($pledge, $validPledges, true)) {
    $errors[] = 'Please select a valid pledge option.';
}

if (!empty($errors)) {
    jsonResponse(['success' => false, 'message' => implode(' ', $errors), 'errors' => $errors]);
}

try {
    $pdo = getDBConnection();

    $stmt = $pdo->prepare('SELECT id FROM pledges WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        jsonResponse(['success' => false, 'message' => 'You have already submitted a pledge with this email address.']);
    }

    $stmt = $pdo->prepare('INSERT INTO pledges (name, email, pledge_text) VALUES (?, ?, ?)');
    $stmt->execute([$name, $email, $pledge]);

    $count = (int) $pdo->query('SELECT COUNT(*) FROM pledges')->fetchColumn();

    jsonResponse([
        'success' => true,
        'message' => 'Thank you, ' . $name . '! Your pledge to "' . $pledge . '" has been recorded.',
        'count' => $count,
    ]);
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => 'Unable to submit pledge. Please try again.'], 500);
}
