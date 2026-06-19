<?php
/**
 * Shared utility functions for PlasticPollutions
 */

require_once __DIR__ . '/../config/database.php';

/**
 * Sanitize user input
 */
function sanitize(string $input): string
{
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Build a URL-safe asset path (handles spaces in filenames)
 */
function assetUrl(string $path): string
{
    $parts = explode('/', str_replace('\\', '/', $path));
    return implode('/', array_map('rawurlencode', $parts));
}

/**
 * Validate email format
 */
function isValidEmail(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate visitor ID format: PU-YY-MM-XX (Year-Month-Two unique digits)
 */
function isValidVisitorId(string $visitorId): bool
{
    return (bool) preg_match('/^PU-\d{2}-\d{2}-\d{2}$/', $visitorId);
}

/**
 * Generate a unique visitor registration number: PU-YY-MM-XX
 */
function generateVisitorId(PDO $pdo): string
{
    $year = date('y');
    $month = date('m');
    $prefix = "PU-{$year}-{$month}-";

    $stmt = $pdo->prepare(
        'SELECT visitor_id FROM users WHERE visitor_id LIKE ? ORDER BY visitor_id DESC LIMIT 1'
    );
    $stmt->execute([$prefix . '%']);
    $lastId = $stmt->fetchColumn();

    $sequence = 1;
    if ($lastId && isValidVisitorId($lastId)) {
        $sequence = (int) substr($lastId, -2) + 1;
    }

    if ($sequence <= 99) {
        $visitorId = $prefix . str_pad((string) $sequence, 2, '0', STR_PAD_LEFT);
        if (isValidVisitorId($visitorId)) {
            return $visitorId;
        }
    }

    for ($i = 0; $i < 100; $i++) {
        $suffix = str_pad((string) random_int(0, 99), 2, '0', STR_PAD_LEFT);
        $visitorId = $prefix . $suffix;

        if (!isValidVisitorId($visitorId)) {
            continue;
        }

        $stmt = $pdo->prepare('SELECT id FROM users WHERE visitor_id = ?');
        $stmt->execute([$visitorId]);

        if (!$stmt->fetch()) {
            return $visitorId;
        }
    }

    throw new RuntimeException('Unable to generate unique visitor ID.');
}

/**
 * Increment and return visitor counter
 */
function incrementVisitorCount(PDO $pdo): int
{
    $pdo->exec("UPDATE site_stats SET stat_value = stat_value + 1 WHERE stat_key = 'visitor_count'");
    $stmt = $pdo->query("SELECT stat_value FROM site_stats WHERE stat_key = 'visitor_count'");
    return (int) $stmt->fetchColumn();
}

/**
 * Get site statistic
 */
function getSiteStat(PDO $pdo, string $key): int
{
    $stmt = $pdo->prepare('SELECT stat_value FROM site_stats WHERE stat_key = ?');
    $stmt->execute([$key]);
    $result = $stmt->fetchColumn();
    return $result !== false ? (int) $result : 0;
}

/**
 * Get total donations amount
 */
function getTotalDonations(PDO $pdo): float
{
    $stmt = $pdo->query('SELECT COALESCE(SUM(amount), 0) FROM donations');
    return (float) $stmt->fetchColumn();
}

/**
 * Get user donation total
 */
function getUserDonationTotal(PDO $pdo, int $userId): float
{
    $stmt = $pdo->prepare('SELECT COALESCE(SUM(amount), 0) FROM donations WHERE user_id = ?');
    $stmt->execute([$userId]);
    return (float) $stmt->fetchColumn();
}

/**
 * JSON response helper
 */
function jsonResponse(array $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/**
 * Check if user account is locked
 */
function isAccountLocked(array $user): bool
{
    if (empty($user['lockout_until'])) {
        return false;
    }
    return strtotime($user['lockout_until']) > time();
}

/**
 * Get remaining lockout seconds
 */
function getLockoutRemaining(array $user): int
{
    if (!isAccountLocked($user)) {
        return 0;
    }
    return max(0, strtotime($user['lockout_until']) - time());
}
