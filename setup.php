<?php
// ══════════════════════════════════════════════════
//  Database Setup
//  Visit this page ONCE to create tables + admin.
// ══════════════════════════════════════════════════
$host = '127.0.0.1'; $user = 'root'; $pass = ''; $dbname = 'sophielia_shop';

$messages = [];
$success  = true;

try {
    // Connect without selecting DB first
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$dbname`");
    $messages[] = ['ok', 'Database <strong>sophielia_shop</strong> ready.'];

    // Users table
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id            INT AUTO_INCREMENT PRIMARY KEY,
        full_name     VARCHAR(100)         NOT NULL,
        email         VARCHAR(150)         NOT NULL UNIQUE,
        password      VARCHAR(255)         NOT NULL,
        phone         VARCHAR(20)          DEFAULT NULL,
        address       TEXT                 DEFAULT NULL,
        role          ENUM('user','admin') NOT NULL DEFAULT 'user',
        reward_points INT                  NOT NULL DEFAULT 0,
        created_at    TIMESTAMP            DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");
    $messages[] = ['ok', 'Table <strong>users</strong> ready.'];

    // Orders table
    $pdo->exec("CREATE TABLE IF NOT EXISTS orders (
        id               INT AUTO_INCREMENT PRIMARY KEY,
        user_id          INT           NULL,
        customer_name    VARCHAR(100)  NOT NULL,
        customer_email   VARCHAR(150)  NOT NULL,
        customer_contact VARCHAR(20)   NOT NULL,
        delivery_address TEXT          NOT NULL,
        total_amount     DECIMAL(10,2) NOT NULL,
        created_at       TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
    ) ENGINE=InnoDB");
    $messages[] = ['ok', 'Table <strong>orders</strong> ready.'];

    // Order items table
    $pdo->exec("CREATE TABLE IF NOT EXISTS order_items (
        id           INT AUTO_INCREMENT PRIMARY KEY,
        order_id     INT           NOT NULL,
        product_name VARCHAR(255)  NOT NULL,
        unit_price   DECIMAL(10,2) NOT NULL,
        quantity     INT           NOT NULL,
        FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
    ) ENGINE=InnoDB");
    $messages[] = ['ok', 'Table <strong>order_items</strong> ready.'];

    // Notifications table — stores in-app notifications for logged-in users
    $pdo->exec("CREATE TABLE IF NOT EXISTS notifications (
        id         INT AUTO_INCREMENT PRIMARY KEY,
        user_id    INT           NOT NULL,
        type       VARCHAR(50)   NOT NULL DEFAULT 'system',
        message    TEXT          NOT NULL,
        is_read    TINYINT(1)    NOT NULL DEFAULT 0,
        created_at TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB");
    $messages[] = ['ok', 'Table <strong>notifications</strong> ready.'];

    // Insert default admin (skip if already exists)
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute(['admin@sophielia.com']);
    if (!$stmt->fetch()) {
        $hash = password_hash('Admin@123', PASSWORD_DEFAULT);
        $ins  = $pdo->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, 'admin')");
        $ins->execute(['Admin', 'admin@sophielia.com', $hash]);
        $messages[] = ['ok', 'Admin account created — <strong>admin@sophielia.com</strong> / <strong>Admin@123</strong>'];
    } else {
        $messages[] = ['info', 'Admin account already exists.'];
    }

} catch (PDOException $e) {
    $success  = false;
    $messages[] = ['err', 'Error: ' . htmlspecialchars($e->getMessage())];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sophielia — Setup</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;1,400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family:'Jost',sans-serif; background:#fef1f5; display:flex; align-items:center; justify-content:center; min-height:100vh; margin:0; }
        .card { background:#fff; border:1px solid #f5d5e0; padding:50px 48px; max-width:500px; width:100%; }
        h1 { font-family:'Playfair Display',serif; font-size:1.6rem; color:#3a1f28; font-weight:400; font-style:italic; margin-bottom:28px; }
        .msg { padding:10px 14px; margin-bottom:10px; font-size:0.85rem; border-left:3px solid; }
        .ok   { background:#f0fdf4; border-color:#4ade80; color:#166534; }
        .info { background:#eff6ff; border-color:#60a5fa; color:#1e40af; }
        .err  { background:#fef2f2; border-color:#f87171; color:#b91c1c; }
        .done { margin-top:24px; padding:16px 20px; background:#fde0ea; font-size:0.82rem; color:#7a4a58; border:1px solid #f5d5e0; }
        a { color:#b8607a; }
    </style>
</head>
<body>
<div class="card">
    <h1>Sophielia Setup</h1>
    <?php foreach ($messages as [$type, $msg]): ?>
    <div class="msg <?= $type ?>"><?= $msg ?></div>
    <?php endforeach; ?>
    <?php if ($success): ?>
    <div class="done">
        <strong>Setup complete!</strong><br>
        <a href="login.php">Go to Login</a> &nbsp;·&nbsp;
        <strong style="color:#b8607a;">Delete this file (setup.php) after setup.</strong>
    </div>
    <?php endif; ?>
</div>
</body>
</html>
