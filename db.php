<?php
$host = '127.0.0.1';
$db   = 'babycare';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // Fallback to SQLite for local demo if MySQL isn't available
    try {
        $sqliteDir = __DIR__ . DIRECTORY_SEPARATOR . 'data';
        if (!is_dir($sqliteDir)) @mkdir($sqliteDir, 0755, true);
        $sqliteFile = $sqliteDir . DIRECTORY_SEPARATOR . 'babycare.sqlite';
        $sqliteDsn = 'sqlite:' . $sqliteFile;
        $pdo = new PDO($sqliteDsn);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Initialize tables if they do not exist
        $pdo->exec("CREATE TABLE IF NOT EXISTS products (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            description TEXT NOT NULL,
            price REAL NOT NULL,
            category TEXT NOT NULL,
            image TEXT DEFAULT 'https://via.placeholder.com/400x300?text=Baby+Product'
        );");

        $pdo->exec("CREATE TABLE IF NOT EXISTS orders (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            customer_name TEXT NOT NULL,
            email TEXT NOT NULL,
            address TEXT NOT NULL,
            items_json TEXT NOT NULL,
            total_amount REAL NOT NULL,
            created_at TEXT NOT NULL
        );");

        // Seed products if empty
        $count = $pdo->query('SELECT COUNT(*) as c FROM products')->fetchColumn();
        if ($count == 0) {
            $seed = [
                ['Organic Baby Lotion','Moisturizing lotion for newborn skin with natural ingredients.',12.99,'Skin Care','images/lotion.jpg'],
                ['Soft Baby Diapers','Gentle and absorbent diapers designed for comfortable sleep.',18.50,'Diapers','images/wipes.jpg'],
                ['Baby Bottles Set','Easy-feed bottles with anti-colic nipples for feeding time.',24.99,'Feeding','images/toys.jpg'],
                ['Nursery Blanket','Cozy blanket for babies with breathable soft fabric.',19.99,'Nursery','images/towel.jpg'],
                ['Baby Shampoo','Tear-free shampoo that cleans gently and protects scalp.',8.75,'Bath','images/shampoo.jpg'],
                ['Baby Comfort Shoes','Soft non-slip shoes for infants, breathable and flexible.',14.99,'Footwear','images/shoes.jpg']
            ];
            $stmt = $pdo->prepare('INSERT INTO products (name, description, price, category, image) VALUES (?, ?, ?, ?, ?)');
            foreach ($seed as $s) $stmt->execute($s);
        }

    } catch (Exception $ex) {
        http_response_code(500);
        echo json_encode(['error' => 'Database connection failed (MySQL and SQLite): ' . $e->getMessage() . ' | ' . $ex->getMessage()]);
        exit;
    }
}
