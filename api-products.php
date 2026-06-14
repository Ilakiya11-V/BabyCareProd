<?php
header('Content-Type: application/json');
require 'db.php';

try {
    if (!empty($_GET['id']) && is_numeric($_GET['id'])) {
        $stmt = $pdo->prepare('SELECT id, name, description, price, category, image FROM products WHERE id = ?');
        $stmt->execute([intval($_GET['id'])]);
        $product = $stmt->fetch();
        if ($product) {
            echo json_encode(['product' => $product]);
            exit;
        }
        http_response_code(404);
        echo json_encode(['error' => 'Product not found.']);
        exit;
    }

    $stmt = $pdo->query('SELECT id, name, description, price, category, image FROM products ORDER BY id ASC');
    $products = $stmt->fetchAll();
    echo json_encode(['products' => $products]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Could not load products.']);
}
