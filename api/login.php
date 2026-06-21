<?php
/**
 * User Login API
 * Includes 3-attempt lockout with 3-minute cooldown
 */

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method.'], 405);
}

$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;

$email    = strtolower(trim($input['email'] ?? ''));
$password = $input['password'] ?? '';

if (!isValidEmail($email)) {
    jsonResponse(['success' => false, 'message' => 'Please enter a valid email address.']);
}
if (empty($password)) {
    jsonResponse(['success' => false, 'message' => 'Password is required.']);
}

try {
    $pdo = getDBConnection();

    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user) {
        jsonResponse(['success' => false, 'message' => 'Invalid email or password.']);
    }

    if (isAccountLocked($user)) {
        $remaining = getLockoutRemaining($user);
        $minutes = ceil($remaining / 60);
        jsonResponse([
            'success' => false,
            'message' => "Account locked due to too many failed attempts. Try again in {$minutes} minute(s).",
            'locked' => true,
            'remaining_seconds' => $remaining,
        ]);
    }

    if (!password_verify($password, $user['password_hash'])) {
        $failedAttempts = (int) $user['failed_attempts'] + 1;
        $lockoutUntil = null;
        $message = 'Invalid email or password.';

        if ($failedAttempts >= 3) {
            $lockoutUntil = date('Y-m-d H:i:s', time() + 180);
            $message = 'Account locked for 3 minutes after 3 failed attempts.';
            $failedAttempts = 0;
        }

        $stmt = $pdo->prepare(
            'UPDATE users SET failed_attempts = ?, lockout_until = ? WHERE id = ?'
        );
        $stmt->execute([$failedAttempts, $lockoutUntil, $user['id']]);

        jsonResponse([
            'success' => false,
            'message' => $message,
            'attempts_remaining' => max(0, 3 - $failedAttempts),
        ]);
    }

    $stmt = $pdo->prepare('UPDATE users SET failed_attempts = 0, lockout_until = NULL WHERE id = ?');
    $stmt->execute([$user['id']]);

    loginUser($user);

    jsonResponse([
        'success' => true,
        'message' => 'Login successful! Welcome back, ' . sanitize($user['first_name']) . '.',
        'redirect' => 'dashboard.php',
    ]);
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => 'Login failed. Please try again.'], 500);
}
