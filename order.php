<?php
header('Content-Type: application/json');
require 'db.php';

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

$customerName = trim($input['customerName'] ?? '');
$email = trim($input['email'] ?? '');
$address = trim($input['address'] ?? '');
$items = $input['items'] ?? [];
$total = floatval($input['total'] ?? 0);

if (!$customerName || !$email || !$address || empty($items)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please fill all required fields and add items to the cart.']);
    exit;
}

try {
    $createdAt = date('Y-m-d H:i:s');
    $stmt = $pdo->prepare('INSERT INTO orders (customer_name, email, address, items_json, total_amount, created_at) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([
        $customerName,
        $email,
        $address,
        json_encode($items, JSON_UNESCAPED_UNICODE),
        $total,
        $createdAt,
    ]);

    $orderId = $pdo->lastInsertId();
    echo json_encode([
        'success' => true,
        'message' => 'Order placed successfully.',
        'order_id' => $orderId,
        'created_at' => $createdAt
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Unable to save order.']);
}
