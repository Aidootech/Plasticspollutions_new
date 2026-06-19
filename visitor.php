<?php
/**
 * Visitor counter API — GET count, POST increment
 */

require_once __DIR__ . '/../includes/functions.php';

try {
    $pdo = getDBConnection();

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $count = getSiteStat($pdo, 'visitor_count');
        jsonResponse(['success' => true, 'count' => $count]);
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $count = incrementVisitorCount($pdo);
        jsonResponse(['success' => true, 'count' => $count]);
    }

    jsonResponse(['success' => false, 'message' => 'Invalid request method.'], 405);
} catch (Exception $e) {
    jsonResponse(['success' => false, 'count' => 0], 500);
}
