<?php
session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add_product') {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $price = floatval($_POST['price'] ?? 0);
        $image = trim($_POST['image'] ?? 'images/product-placeholder.jpg');
        if ($name && $description && $category && $price > 0) {
            $stmt = $pdo->prepare('INSERT INTO products (name, description, price, category, image) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$name, $description, $price, $category, $image]);
        }
    }
}

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $stmt = $pdo->prepare('DELETE FROM products WHERE id = ?');
    $stmt->execute([intval($_GET['delete'])]);
    header('Location: admin-dashboard.php');
    exit;
}

$products = $pdo->query('SELECT * FROM products ORDER BY id DESC')->fetchAll();
$orders = $pdo->query('SELECT * FROM orders ORDER BY created_at DESC LIMIT 15')->fetchAll();

function formatOrderItems($itemsJson) {
    $items = json_decode($itemsJson, true);
    if (!is_array($items)) {
        return nl2br(htmlspecialchars($itemsJson));
    }

    $lines = [];
    foreach ($items as $item) {
        $name = htmlspecialchars($item['name'] ?? 'Product');
        $quantity = intval($item['quantity'] ?? 1);
        $unitPrice = floatval($item['price'] ?? 0);
        $lineTotal = $quantity * $unitPrice;
        $lines[] = sprintf(
            '<li><strong>%s</strong><span>Qty: %d | Unit: ₹%s | Total: ₹%s</span></li>',
            $name,
            $quantity,
            number_format($unitPrice, 2),
            number_format($lineTotal, 2)
        );
    }

    return '<ul class="admin-order-items">' . implode('', $lines) . '</ul>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard | BabyCare</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <header class="site-header admin-header">
        <div class="container">
            <a class="logo" href="index.html">BabyCare</a>
            <nav>
                <a href="index.html">Home</a>
                <a href="products.html">Products</a>
                <a href="checkout.html">Checkout</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>
    <main class="container page-content">
        <h1>Admin Dashboard</h1>
        <section class="admin-grid">
            <div class="panel admin-panel">
                <h2>Add Product</h2>
                <form method="post" class="admin-form">
                    <input type="hidden" name="action" value="add_product" />
                    <label>Name</label>
                    <input type="text" name="name" required />
                    <label>Description</label>
                    <textarea name="description" rows="3" required></textarea>
                    <label>Category</label>
                    <input type="text" name="category" required />
                    <label>Price</label>
                    <input type="number" name="price" step="0.01" required />
                    <label>Image URL</label>
                    <input type="text" name="image" placeholder="images/product-placeholder.jpg" />
                    <button type="submit" class="btn">Add Product</button>
                </form>
            </div>
            <div class="panel admin-panel">
                <h2>Products</h2>
                <table class="admin-table">
                    <thead>
                        <tr><th>ID</th><th>Name</th><th>Price</th><th>Category</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?php echo $product['id']; ?></td>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td>₹<?php echo number_format($product['price'], 2); ?></td>
                            <td><?php echo htmlspecialchars($product['category']); ?></td>
                            <td><a class="text-link" href="admin-dashboard.php?delete=<?php echo $product['id']; ?>">Delete</a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
        <section class="panel admin-panel">
            <h2>Recent Orders</h2>
            <table class="admin-table full-width">
                <thead>
                    <tr><th>Order</th><th>Customer</th><th>Total</th><th>Items</th><th>When</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>#<?php echo $order['id']; ?></td>
                        <td><?php echo htmlspecialchars($order['customer_name']); ?><br /><?php echo htmlspecialchars($order['email']); ?></td>
                        <td>₹<?php echo number_format($order['total_amount'], 2); ?></td>
                        <td><?php echo formatOrderItems($order['items_json']); ?></td>
                        <td><?php echo $order['created_at']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>
    <footer class="site-footer">
        <div class="container"><p>BabyCare Admin Dashboard</p></div>
    </footer>
</body>
</html>
