<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$valid_products = [
    // Outfits (complete sets)
    "Pink Ruffle Mini Dress (Outfit)"          => 120.00,
    "Pink Bow Mini Dress (Outfit)"             => 200.00,
    "Black Puff Sleeve & Ruffle Skirt Set (Outfit)" => 170.00,
    "Light Blue Shirt & Skirt Set (Outfit)"    => 165.00,
    "Cream Tweed & Bubble Skirt Set (Outfit)"  => 220.00,
    "Striped Polo & Cargo Set (Outfit)"        => 188.00,
    // Separates (individual pieces)
    "Black Puff Sleeve Top (Top)"              => 88.00,
    "White Ruffle Layered Skirt (Bottom)"      => 82.00,
    "Light Blue Oxford Shirt (Top)"            => 75.00,
    "Grey Pleated Skirt (Bottom)"              => 90.00,
    "Cream Tweed Jacket (Top)"                 => 128.00,
    "Cream Bubble Skirt (Bottom)"              => 92.00,
    "Striped Polo Top (Top)"                   => 88.00,
    "Cargo Mini Skirt (Bottom)"                => 100.00,
    // Bags
    "Miussy Handbag (Bag)"                 => 350.00,
    "Bloom Tote Bag (Bag)"                 => 255.00,
    "Straw Whity Bag (Bag)"               => 356.00,
    "Floral Handbag (Bag)"                 => 560.00,
    "Chain Strap Mini Bag (Bag)"           => 666.00,
    "Embroidered Flap Bag (Bag)"           => 458.00,
    // Accessories
    "Pinssy Hair Clip (Accessory)"         => 88.00,
    "Crystal Shine Hairband (Accessory)"   => 123.00,
    "Dreamy Knit (Accessory)"              => 99.00,
    "Blue Phelia Cap (Accessory)"          => 178.00,
    "Rose Cat-Eye Sunglasses (Accessory)"  => 333.00,
    "Go Go Shoe (Accessory)"               => 567.00,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // ── ADD TO CART ──
    if ($action === 'add') {
        $product  = htmlspecialchars(trim($_POST['product'] ?? ''));
        $quantity = max(1, min(10, (int)($_POST['quantity'] ?? 1)));

        if (array_key_exists($product, $valid_products)) {
            $_SESSION['cart'][$product] = ($_SESSION['cart'][$product] ?? 0) + $quantity;
        }

        $allowed = ['shop.php', 'cart.php', 'ambassador.php', 'quiz.php'];
        $back = in_array($_POST['redirect'] ?? '', $allowed) ? $_POST['redirect'] : 'shop.php';
        header("Location: $back?added=1");
        exit;
    }

    // ── REMOVE ITEM ──
    if ($action === 'remove') {
        $product = htmlspecialchars(trim($_POST['product'] ?? ''));
        if (array_key_exists($product, $valid_products)) {
            unset($_SESSION['cart'][$product]);
        }
        header("Location: cart.php");
        exit;
    }

    // ── UPDATE QUANTITIES ──
    if ($action === 'update') {
        foreach (($_POST['quantities'] ?? []) as $raw_product => $qty) {
            $product = htmlspecialchars(strip_tags($raw_product));
            $qty = (int)$qty;
            if (array_key_exists($product, $valid_products)) {
                if ($qty <= 0) {
                    unset($_SESSION['cart'][$product]);
                } else {
                    $_SESSION['cart'][$product] = min($qty, 10);
                }
            }
        }
        header("Location: cart.php");
        exit;
    }

    // ── CLEAR CART ──
    if ($action === 'clear') {
        $_SESSION['cart'] = [];
        header("Location: cart.php");
        exit;
    }
}

header("Location: shop.php");
exit;
