<?php
/**
 * CRUD API - Create, Read, Update, Delete user records
 */

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method.'], 405);
}

requireAuth();

$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$action = $input['action'] ?? '';
$userId = (int) $_SESSION['user_id'];

try {
    $pdo = getDBConnection();

    switch ($action) {
        case 'read':
            $stmt = $pdo->prepare(
                'SELECT id, visitor_id, first_name, last_name, email, profile_photo, created_at, updated_at FROM users WHERE id = ?'
            );
            $stmt->execute([$userId]);
            $user = $stmt->fetch();

            if (!$user) {
                jsonResponse(['success' => false, 'message' => 'User not found.'], 404);
            }

            $user['donation_total'] = getUserDonationTotal($pdo, $userId);

            $stmt = $pdo->prepare('SELECT COUNT(*) FROM donations WHERE user_id = ?');
            $stmt->execute([$userId]);
            $user['donation_count'] = (int) $stmt->fetchColumn();

            jsonResponse(['success' => true, 'user' => $user]);
            break;

        case 'update':
            $firstName = sanitize($input['first_name'] ?? '');
            $lastName  = sanitize($input['last_name'] ?? '');
            $email     = strtolower(trim($input['email'] ?? ''));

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

            if (!empty($errors)) {
                jsonResponse(['success' => false, 'message' => implode(' ', $errors), 'errors' => $errors]);
            }

            $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
            $stmt->execute([$email, $userId]);
            if ($stmt->fetch()) {
                jsonResponse(['success' => false, 'message' => 'This email is already in use.']);
            }

            $stmt = $pdo->prepare(
                'UPDATE users SET first_name = ?, last_name = ?, email = ? WHERE id = ?'
            );
            $stmt->execute([$firstName, $lastName, $email, $userId]);

            $_SESSION['user_name'] = $firstName . ' ' . $lastName;

            jsonResponse(['success' => true, 'message' => 'Profile updated successfully.']);
            break;

        case 'change_password':
            $currentPassword = $input['current_password'] ?? '';
            $newPassword     = $input['new_password'] ?? '';
            $confirmPassword = $input['confirm_password'] ?? '';

            if (empty($currentPassword) || empty($newPassword)) {
                jsonResponse(['success' => false, 'message' => 'All password fields are required.']);
            }
            if (strlen($newPassword) < 8) {
                jsonResponse(['success' => false, 'message' => 'New password must be at least 8 characters.']);
            }
            if ($newPassword !== $confirmPassword) {
                jsonResponse(['success' => false, 'message' => 'New passwords do not match.']);
            }

            $stmt = $pdo->prepare('SELECT password_hash FROM users WHERE id = ?');
            $stmt->execute([$userId]);
            $user = $stmt->fetch();

            if (!password_verify($currentPassword, $user['password_hash'])) {
                jsonResponse(['success' => false, 'message' => 'Current password is incorrect.']);
            }

            $newHash = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12]);
            $stmt = $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
            $stmt->execute([$newHash, $userId]);

            jsonResponse(['success' => true, 'message' => 'Password changed successfully.']);
            break;

        case 'delete_donation':
            $donationId = (int) ($input['donation_id'] ?? 0);

            $stmt = $pdo->prepare('SELECT amount FROM donations WHERE id = ? AND user_id = ?');
            $stmt->execute([$donationId, $userId]);
            $donation = $stmt->fetch();

            if (!$donation) {
                jsonResponse(['success' => false, 'message' => 'Donation record not found.']);
            }

            $stmt = $pdo->prepare('DELETE FROM donations WHERE id = ? AND user_id = ?');
            $stmt->execute([$donationId, $userId]);

            $stmt = $pdo->prepare("UPDATE site_stats SET stat_value = GREATEST(0, stat_value - ?) WHERE stat_key = 'total_donations'");
            $stmt->execute([$donation['amount']]);

            jsonResponse(['success' => true, 'message' => 'Donation record deleted.']);
            break;

        case 'delete_account':
            $password = $input['password'] ?? '';

            $stmt = $pdo->prepare('SELECT password_hash FROM users WHERE id = ?');
            $stmt->execute([$userId]);
            $user = $stmt->fetch();

            if (!password_verify($password, $user['password_hash'])) {
                jsonResponse(['success' => false, 'message' => 'Incorrect password. Account not deleted.']);
            }

            $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
            $stmt->execute([$userId]);

            logoutUser();

            jsonResponse([
                'success' => true,
                'message' => 'Your account has been permanently deleted.',
                'redirect' => 'index.php',
            ]);
            break;

        default:
            jsonResponse(['success' => false, 'message' => 'Invalid action.'], 400);
    }
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => 'Operation failed. Please try again.'], 500);
}
