<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/db.php';

$status = ['ok' => false, 'db' => false, 'time' => date('c')];
try {
    $stmt = $pdo->query('SELECT 1');
    $status['db'] = $stmt !== false;
    // quick product count if table exists
    $count = 0;
    try {
        $cstmt = $pdo->query('SELECT COUNT(*) as c FROM products');
        $row = $cstmt->fetch();
        if ($row) $count = (int)$row['c'];
    } catch (Exception $e) {
        // ignore
    }
    $status['products'] = $count;
    $status['ok'] = true;
} catch (Exception $e) {
    $status['error'] = $e->getMessage();
}

echo json_encode($status);
