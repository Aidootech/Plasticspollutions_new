<?php
/**
 * Donation API - Create and retrieve donations
 */

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/payment-config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method.'], 405);
}

requireAuth();

$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$action = $input['action'] ?? 'create';

$validCauses = PP_DONATION_CAUSES;

try {
    $pdo = getDBConnection();
    $userId = (int) $_SESSION['user_id'];

    if ($action === 'analytics') {
        $stmt = $pdo->prepare(
            'SELECT cause, COUNT(*) AS donation_count, COALESCE(SUM(amount), 0) AS total_amount
             FROM donations WHERE user_id = ? GROUP BY cause ORDER BY total_amount DESC'
        );
        $stmt->execute([$userId]);
        $byCause = $stmt->fetchAll();

        $stmt = $pdo->prepare(
            'SELECT payment_method, COUNT(*) AS count, COALESCE(SUM(amount), 0) AS total
             FROM donations WHERE user_id = ? GROUP BY payment_method'
        );
        $stmt->execute([$userId]);
        $byPayment = $stmt->fetchAll();

        $total = getUserDonationTotal($pdo, $userId);

        jsonResponse([
            'success' => true,
            'total' => $total,
            'by_cause' => $byCause,
            'by_payment' => $byPayment,
        ]);
    }

    if ($action === 'history') {
        $stmt = $pdo->prepare(
            'SELECT id, amount, cause, payment_method, momo_network, momo_number, message, created_at
             FROM donations WHERE user_id = ? ORDER BY created_at DESC'
        );
        $stmt->execute([$userId]);
        $donations = $stmt->fetchAll();
        $total = getUserDonationTotal($pdo, $userId);

        jsonResponse([
            'success' => true,
            'donations' => $donations,
            'total' => $total,
        ]);
    }

    if ($action === 'payment_info') {
        jsonResponse([
            'success' => true,
            'bank' => [
                'name' => PP_BANK_NAME,
                'account_name' => PP_ACCOUNT_NAME,
                'account_number' => PP_ACCOUNT_NUMBER,
                'branch' => PP_BRANCH,
            ],
            'momo_networks' => PP_MOMO_NETWORKS,
            'causes' => $validCauses,
        ]);
    }

    $amount = filter_var($input['amount'] ?? 0, FILTER_VALIDATE_FLOAT);
    $cause = sanitize($input['cause'] ?? '');
    $paymentMethod = strtolower(trim($input['payment_method'] ?? ''));
    $momoNetwork = sanitize($input['momo_network'] ?? '');
    $momoNumber = preg_replace('/\D/', '', $input['momo_number'] ?? '');

    if ($amount === false || $amount <= 0) {
        jsonResponse(['success' => false, 'message' => 'Please enter a valid donation amount greater than zero.']);
    }
    if ($amount > 100000) {
        jsonResponse(['success' => false, 'message' => 'Maximum donation amount is GHS 100,000.']);
    }
    if (!in_array($cause, $validCauses, true)) {
        jsonResponse(['success' => false, 'message' => 'Please select a valid donation cause.']);
    }
    if (!in_array($paymentMethod, ['bank', 'momo'], true)) {
        jsonResponse(['success' => false, 'message' => 'Please select a payment method.']);
    }

    $stmt = $pdo->prepare('SELECT email FROM users WHERE id = ?');
    $stmt->execute([$userId]);
    $userEmail = $stmt->fetchColumn();

    $message = '';
    if ($paymentMethod === 'bank') {
        $message = 'Bank transfer — Reference: ' . $userEmail;
    } else {
        if (!array_key_exists($momoNetwork, PP_MOMO_NETWORKS)) {
            jsonResponse(['success' => false, 'message' => 'Please select a valid MoMo network.']);
        }
        if (strlen($momoNumber) < 9 || strlen($momoNumber) > 15) {
            jsonResponse(['success' => false, 'message' => 'Please enter a valid MoMo number.']);
        }
        $message = "MoMo ({$momoNetwork}): {$momoNumber}";
    }

    $stmt = $pdo->prepare(
        'INSERT INTO donations (user_id, amount, cause, payment_method, momo_network, momo_number, message)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $userId,
        $amount,
        $cause,
        $paymentMethod,
        $paymentMethod === 'momo' ? $momoNetwork : null,
        $paymentMethod === 'momo' ? $momoNumber : null,
        $message,
    ]);

    $stmt = $pdo->prepare("UPDATE site_stats SET stat_value = stat_value + ? WHERE stat_key = 'total_donations'");
    $stmt->execute([$amount]);

    $responseMessage = 'Thank you for your donation of GHS ' . number_format($amount, 2) . ' to ' . $cause . '!';
    if ($paymentMethod === 'bank') {
        $responseMessage .= ' Please transfer to ' . PP_ACCOUNT_NUMBER . ' (' . PP_BANK_NAME . ') using your email as reference.';
    }

    jsonResponse([
        'success' => true,
        'message' => $responseMessage,
        'donation_id' => (int) $pdo->lastInsertId(),
        'total' => getUserDonationTotal($pdo, $userId),
    ]);
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => 'Donation failed. Please try again.'], 500);
}
