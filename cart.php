<?php
/**
 * File        : cart.php
 * Description : Shopping cart and checkout page. Displays the items currently
 *               in the user's session cart, calculates the order total with
 *               shipping, and handles the checkout form submission.
 *               On successful checkout, the order is saved to the database
 *               and reward points are awarded to logged-in users.
 * Author      : Tan Wei Ting (23094709)
 * Subject     : WEB2202 WEB PROGRAMMING
 * Date        : February 2026
 */

// Start the session to access the cart stored in $_SESSION['cart']
session_start();

// Load database connection and session utility functions
require_once 'db.php';
require_once 'session_check.php';
require_once 'mailer.php';
require_once 'notif.php';

// Only check for session timeout if the user is currently logged in
if (isLoggedIn()) checkSessionTimeout();

$valid_products = [
    // Outfits (complete sets / singles)
    "Pink Ruffle Mini Dress (Outfit)"               => ['price' => 120.00, 'cat' => 'Outfit',  'img' => 'assets/model%20a.png'],
    "Light Blue Shirt & Skirt Set (Outfit)"         => ['price' => 165.00, 'cat' => 'Outfit',  'img' => 'assets/B%20model%20.png'],
    "Black Puff Sleeve & Ruffle Skirt Set (Outfit)" => ['price' => 170.00, 'cat' => 'Outfit',  'img' => 'assets/model%20c.png'],
    "Pink Bow Mini Dress (Outfit)"                  => ['price' => 200.00, 'cat' => 'Outfit',  'img' => 'assets/model%20d%20.png'],
    "Striped Polo & Cargo Set (Outfit)"             => ['price' => 188.00, 'cat' => 'Outfit',  'img' => 'assets/model%20e.png'],
    "Cream Tweed & Bubble Skirt Set (Outfit)"       => ['price' => 220.00, 'cat' => 'Outfit',  'img' => 'assets/model%20f.png'],
    // Separates (individual pieces)
    "Light Blue Oxford Shirt (Top)"                 => ['price' =>  75.00, 'cat' => 'Top',     'img' => 'assets/b%20shirt%20.png'],
    "Grey Pleated Skirt (Bottom)"                   => ['price' =>  90.00, 'cat' => 'Bottom',  'img' => 'assets/b%20skirt.png'],
    "Black Puff Sleeve Top (Top)"                   => ['price' =>  88.00, 'cat' => 'Top',     'img' => 'assets/c%20shirt.png'],
    "White Ruffle Layered Skirt (Bottom)"           => ['price' =>  82.00, 'cat' => 'Bottom',  'img' => 'assets/c%20skirt.png'],
    "Cream Tweed Jacket (Top)"                      => ['price' => 128.00, 'cat' => 'Top',     'img' => 'assets/f%20shirt.png'],
    "Cream Bubble Skirt (Bottom)"                   => ['price' =>  92.00, 'cat' => 'Bottom',  'img' => 'assets/skirt%20f.png'],
    "Striped Polo Top (Top)"                        => ['price' =>  88.00, 'cat' => 'Top',     'img' => 'assets/e%20shirt%20.png'],
    "Cargo Mini Skirt (Bottom)"                     => ['price' => 100.00, 'cat' => 'Bottom',  'img' => 'assets/skirt%20e%20.png'],
    // Bags
    "Miussy Handbag (Bag)"                          => ['price' => 350.00, 'cat' => 'Bag',     'img' => 'assets/bag%20a.png'],
    "Bloom Tote Bag (Bag)"                          => ['price' => 255.00, 'cat' => 'Bag',     'img' => 'assets/bag%20b.png'],
    "Straw Whity Bag (Bag)"                         => ['price' => 356.00, 'cat' => 'Bag',     'img' => 'assets/bag%20c.png'],
    "Floral Handbag (Bag)"                          => ['price' => 560.00, 'cat' => 'Bag',     'img' => 'assets/bag%20d.png'],
    "Chain Strap Mini Bag (Bag)"                    => ['price' => 666.00, 'cat' => 'Bag',     'img' => 'assets/bag%20e.png'],
    "Embroidered Flap Bag (Bag)"                    => ['price' => 458.00, 'cat' => 'Bag',     'img' => 'assets/bag%20f.png'],
    // Accessories
    "Pinssy Hair Clip (Accessory)"                  => ['price' =>  88.00, 'cat' => 'Accessory', 'img' => 'assets/hairclip%20a.png'],
    "Crystal Shine Hairband (Accessory)"            => ['price' => 123.00, 'cat' => 'Accessory', 'img' => 'assets/Hairband%20d.png'],
    "Dreamy Knit (Accessory)"                       => ['price' =>  99.00, 'cat' => 'Accessory', 'img' => 'assets/hat%20c.png'],
    "Blue Phelia Cap (Accessory)"                   => ['price' => 178.00, 'cat' => 'Accessory', 'img' => 'assets/cap%20b.png'],
    "Rose Cat-Eye Sunglasses (Accessory)"           => ['price' => 333.00, 'cat' => 'Accessory', 'img' => 'assets/F%20sunglasses.png'],
    "Go Go Shoe (Accessory)"                        => ['price' => 567.00, 'cat' => 'Accessory', 'img' => 'assets/e%20shoe.png'],
];

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$cart = $_SESSION['cart'];
$cartTotal = 0;
foreach ($cart as $product => $qty) {
    if (isset($valid_products[$product])) {
        $cartTotal += $valid_products[$product]['price'] * $qty;
    }
}

// ── PRE-FILL FROM SESSION IF LOGGED IN ──
$loggedIn = isLoggedIn();
$prefill  = [];
if ($loggedIn) {
    try {
        $db   = getDB();
        $stmt = $db->prepare("SELECT full_name, email, phone, address FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $prefill = $stmt->fetch() ?: [];
    } catch (Exception $e) { $prefill = []; }
}

// ── CHECKOUT FORM PROCESSING ──
$name    = $prefill['full_name'] ?? '';
$email   = $prefill['email']     ?? '';
$contact = $prefill['phone']     ?? '';
$address = $prefill['address']   ?? '';
$errors  = [];
$isSubmitted  = false;
$orderTotal   = 0;
$pointsEarned = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {

    if (!empty(trim($_POST['name'] ?? ''))) {
        $name = htmlspecialchars(trim($_POST['name']));
    } else { $errors[] = "Please enter your full name."; }

    if (!empty(trim($_POST['email'] ?? ''))) {
        $email = htmlspecialchars(trim($_POST['email']));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Please enter a valid email address.";
        }
    } else { $errors[] = "Please provide your email address."; }

    if (!empty(trim($_POST['contact'] ?? ''))) {
        $contact = htmlspecialchars(trim($_POST['contact']));
    } else { $errors[] = "A contact number is required for delivery updates."; }

    if (!empty(trim($_POST['address'] ?? ''))) {
        $address = htmlspecialchars(trim($_POST['address']));
    } else { $errors[] = "Please provide your delivery address."; }

    if (empty($cart)) {
        $errors[] = "Your cart is empty. Please add items before checking out.";
    }

    if (empty($errors)) {
        $shipping   = ($cartTotal >= 150) ? 0 : 8.00;
        $orderTotal = $cartTotal + $shipping;

        // Save the order to the database
        $db = getDB();
        $userId = $loggedIn ? $_SESSION['user_id'] : null;

        $ins = $db->prepare(
            "INSERT INTO orders (user_id, customer_name, customer_email, customer_contact, delivery_address, total_amount)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $ins->execute([$userId, $name, $email, $contact, $address, $orderTotal]);
        $orderId = $db->lastInsertId();

        // Insert each item from the cart
        $insItem = $db->prepare(
            "INSERT INTO order_items (order_id, product_name, unit_price, quantity) VALUES (?, ?, ?, ?)"
        );
        foreach ($cart as $product => $qty) {
            if (!isset($valid_products[$product])) continue;
            $insItem->execute([$orderId, $product, $valid_products[$product]['price'], $qty]);
        }

        // Award reward points to logged-in users (1 pt per RM 1 spent)
        if ($loggedIn) {
            $pointsEarned = (int)floor($orderTotal);
            $db->prepare("UPDATE users SET reward_points = reward_points + ? WHERE id = ?")
               ->execute([$pointsEarned, $_SESSION['user_id']]);
        }

        // Build a prices map for the email (product name => unit price)
        $priceMap = [];
        foreach ($cart as $product => $qty) {
            if (isset($valid_products[$product])) {
                $priceMap[$product] = $valid_products[$product]['price'];
            }
        }

        // Send order confirmation email to the customer
        sendOrderConfirmationEmail(
            $email,
            $name,
            (int) $orderId,
            $cart,
            $priceMap,
            $orderTotal,
            $address,
            $pointsEarned
        );

        // Create in-app notifications for logged-in users
        if ($loggedIn) {
            $userId = $_SESSION['user_id'];

            // Order placed notification
            addNotification(
                (int) $userId,
                'order',
                'Your order #' . $orderId . ' has been confirmed! Total: RM ' . number_format($orderTotal, 2) . '. Estimated delivery: 3–5 business days.'
            );

            // Reward points notification (if points were earned)
            if ($pointsEarned > 0) {
                addNotification(
                    (int) $userId,
                    'points',
                    'You earned ' . number_format($pointsEarned) . ' reward points from order #' . $orderId . '! Keep shopping to unlock more savings.'
                );
            }
        }

        $isSubmitted = true;
        $_SESSION['cart'] = []; // clear cart
        $cart      = [];
        $cartTotal = 0;
    }
}

$pageTitle = "Cart";
?>
<?php include 'header.php'; ?>

<style>
/* ══════════════════════════════════════
   CART PAGE STYLES
══════════════════════════════════════ */

/* HERO */
.cart-hero {
    background: linear-gradient(135deg, #fef1f5 0%, #fce8f0 50%, #f5cede 100%);
    padding: 60px 40px;
    text-align: center;
    border-bottom: 1px solid var(--rose);
}
.cart-hero-tag {
    display: block;
    font-size: 0.68rem;
    letter-spacing: 0.3em;
    text-transform: uppercase;
    color: var(--dusty-rose);
    margin-bottom: 10px;
}
.cart-hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.8rem, 3.5vw, 2.8rem);
    color: var(--text-dark);
    font-weight: 400;
    margin-bottom: 8px;
}
.cart-hero p {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.05rem;
    color: var(--text-mid);
}

/* MAIN LAYOUT */
.cart-section {
    padding: 70px 40px 100px;
    background: var(--blush);
}
.cart-inner {
    max-width: 1100px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr 480px;
    gap: 50px;
    align-items: start;
}

/* ── CART ITEMS ── */
.cart-panel h2 {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem;
    color: var(--text-dark);
    font-weight: 400;
    margin-bottom: 6px;
}
.cart-panel .panel-sub {
    font-family: 'Cormorant Garamond', serif;
    font-size: 0.95rem;
    color: var(--text-light);
    margin-bottom: 28px;
}
.cart-items { display: flex; flex-direction: column; gap: 14px; }
.cart-item {
    display: flex;
    gap: 18px;
    align-items: center;
    background: var(--cream);
    border: 1px solid var(--rose);
    padding: 16px;
}
.cart-item-thumb {
    width: 72px;
    height: 90px;
    border-radius: 2px;
    flex-shrink: 0;
    overflow: hidden;
    border: 1px solid var(--rose);
    position: relative;
}
.cart-item-thumb img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top center;
}
.cart-item-info { flex: 1; min-width: 0; }
.cart-item-name {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1rem;
    color: var(--text-dark);
    margin-bottom: 3px;
}
.cart-item-cat {
    font-size: 0.62rem;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: var(--text-light);
    margin-bottom: 6px;
}
.cart-item-price {
    font-family: 'Jost', sans-serif;
    font-size: 0.8rem;
    color: var(--dusty-rose);
    letter-spacing: 0.05em;
}
.cart-item-qty {
    font-family: 'Jost', sans-serif;
    font-size: 0.75rem;
    color: var(--text-mid);
    white-space: nowrap;
    text-align: right;
    min-width: 60px;
}
.cart-item-remove {
    display: block;
    font-size: 0.6rem;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--text-light);
    cursor: pointer;
    background: none;
    border: none;
    margin-top: 5px;
    text-align: right;
    transition: color 0.2s;
}
.cart-item-remove:hover { color: var(--deep-rose); }

/* CART TOTAL BAR */
.cart-totals {
    background: var(--petal);
    border: 1px solid var(--rose);
    padding: 20px 22px;
    margin-top: 20px;
}
.totals-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0;
}
.totals-row + .totals-row {
    border-top: 1px solid var(--rose);
    margin-top: 4px;
    padding-top: 12px;
}
.totals-label {
    font-size: 0.68rem;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: var(--text-mid);
}
.totals-value {
    font-family: 'Jost', sans-serif;
    font-size: 0.9rem;
    color: var(--text-dark);
}
.totals-total-label {
    font-size: 0.72rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--text-dark);
    font-weight: 500;
}
.totals-total-amount {
    font-family: 'Playfair Display', serif;
    font-size: 1.6rem;
    color: var(--deep-rose);
}

/* EMPTY CART */
.empty-cart {
    background: var(--cream);
    border: 1px solid var(--rose);
    padding: 60px 30px;
    text-align: center;
}
.empty-cart-icon {
    width: 64px;
    height: 64px;
    background: var(--petal);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}
.empty-cart h3 {
    font-family: 'Playfair Display', serif;
    font-size: 1.3rem;
    color: var(--text-dark);
    font-weight: 400;
    margin-bottom: 10px;
}
.empty-cart p {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1rem;
    color: var(--text-mid);
    margin-bottom: 24px;
}

/* ── CHECKOUT FORM ── */
.form-card {
    background: var(--cream);
    border: 1px solid var(--rose);
    padding: 40px 40px 44px;
}
.form-card-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.3rem;
    color: var(--text-dark);
    font-weight: 400;
    margin-bottom: 28px;
    padding-bottom: 18px;
    border-bottom: 1px solid var(--rose);
}
.form-section-label {
    display: block;
    font-size: 0.62rem;
    letter-spacing: 0.26em;
    text-transform: uppercase;
    color: var(--dusty-rose);
    margin: 24px 0 14px;
}
.form-group { margin-bottom: 18px; }
.form-group label {
    display: block;
    font-size: 0.68rem;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: var(--text-mid);
    margin-bottom: 8px;
}
.form-group input[type="text"],
.form-group input[type="email"],
.form-group textarea {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid var(--rose);
    background: var(--main);
    font-family: 'Cormorant Garamond', serif;
    font-size: 1rem;
    color: var(--text-dark);
    outline: none;
    transition: border-color 0.2s;
    -webkit-appearance: none;
    border-radius: 0;
}
.form-group input:focus,
.form-group textarea:focus {
    border-color: var(--dusty-rose);
    background: #fff;
}
.form-group textarea { resize: vertical; min-height: 80px; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

.order-summary-bar {
    background: var(--petal);
    border: 1px solid var(--rose);
    padding: 14px 18px;
    margin: 20px 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.order-summary-label {
    font-size: 0.66rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--text-mid);
}
.order-summary-amount {
    font-family: 'Playfair Display', serif;
    font-size: 1.4rem;
    color: var(--deep-rose);
}

.submit-btn {
    width: 100%;
    background: var(--deep-rose);
    color: var(--main);
    border: none;
    padding: 17px;
    font-family: 'Jost', sans-serif;
    font-size: 0.75rem;
    letter-spacing: 0.22em;
    text-transform: uppercase;
    cursor: pointer;
    margin-top: 10px;
    transition: background 0.3s;
}
.submit-btn:hover { background: var(--dusty-rose); }
.submit-btn:disabled {
    background: var(--text-light);
    cursor: not-allowed;
}

/* ERROR BOX */
.error-box {
    background: #ffe8ef;
    border-left: 3px solid var(--dusty-rose);
    padding: 16px 20px;
    margin-bottom: 22px;
}
.error-box ul { list-style: none; padding: 0; }
.error-box li {
    font-size: 0.82rem;
    color: var(--deep-rose);
    padding: 3px 0;
    letter-spacing: 0.03em;
}
.error-box li::before { content: '— '; }

/* RECEIPT */
.receipt-wrap { padding: 8px 0; }
.receipt-check {
    width: 60px;
    height: 60px;
    background: var(--petal);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 22px;
}
.receipt-wrap h2 {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem;
    text-align: center;
    color: var(--text-dark);
    margin-bottom: 6px;
}
.receipt-wrap > p {
    text-align: center;
    font-family: 'Cormorant Garamond', serif;
    font-size: 1rem;
    color: var(--text-mid);
    margin-bottom: 28px;
}
.receipt-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
.receipt-table tr { border-bottom: 1px solid var(--rose); }
.receipt-table tr:last-child { border-bottom: none; }
.receipt-table td {
    padding: 11px 6px;
    font-family: 'Cormorant Garamond', serif;
    font-size: 0.98rem;
    color: var(--text-mid);
    vertical-align: top;
}
.receipt-table td:first-child {
    font-family: 'Jost', sans-serif;
    font-size: 0.66rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--text-dark);
    width: 38%;
    padding-right: 12px;
}
.receipt-total {
    background: var(--petal);
    padding: 18px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 26px;
}
.receipt-total-label {
    font-size: 0.68rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--text-mid);
}
.receipt-total-amount {
    font-family: 'Playfair Display', serif;
    font-size: 1.6rem;
    color: var(--deep-rose);
}
.receipt-actions { text-align: center; display: flex; gap: 14px; justify-content: center; }

/* RESPONSIVE */
@media (max-width: 900px) {
    .cart-inner { grid-template-columns: 1fr; gap: 36px; }
    .form-row { grid-template-columns: 1fr; }
    .cart-section { padding: 40px 20px 60px; }
}
@media (max-width: 600px) {
    .cart-hero { padding: 40px 20px; }
    .cart-hero h1 { font-size: clamp(1.8rem, 8vw, 2.4rem); }
    .cart-item { gap: 12px; }
    .cart-item-info { gap: 6px; }
    .order-summary { padding: 24px 20px; }
    .checkout-form { padding: 24px 20px; }
    .checkout-form input,
    .checkout-form textarea,
    .checkout-form select { font-size: 16px; }
}
</style>

<!-- HERO -->
<div class="cart-hero">
    <span class="cart-hero-tag">Sophielia Aura Collection</span>
    <h1><?= $isSubmitted ? 'Order Confirmed' : 'Your Cart' ?></h1>
    <p><?= $isSubmitted ? 'Your dreamy selections are on their way.' : 'Review your selections and complete your order.' ?></p>
</div>

<!-- CART + CHECKOUT -->
<section class="cart-section">
    <div class="cart-inner">

        <!-- LEFT: Cart Items -->
        <div class="cart-panel">
            <h2>Your Selections</h2>
            <p class="panel-sub">
                <?php if ($isSubmitted): ?>
                    Order placed — items cleared from cart.
                <?php elseif (empty($cart)): ?>
                    Your cart is currently empty.
                <?php else: ?>
                    <?= count($cart) ?> item<?= count($cart) > 1 ? 's' : '' ?> in your cart
                <?php endif; ?>
            </p>

            <?php if ($isSubmitted): ?>
                <div class="empty-cart">
                    <div class="empty-cart-icon">
                        <svg width="28" height="28" fill="none" stroke="#b8607a" stroke-width="1.5" viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg>
                    </div>
                    <h3>Order Placed!</h3>
                    <p>Thank you for shopping with Sophielia. Your order details are shown on the right.</p>
                    <a href="shop.php" class="btn-primary" style="text-decoration:none;">Continue Shopping</a>
                </div>

            <?php elseif (empty($cart)): ?>
                <div class="empty-cart">
                    <div class="empty-cart-icon">
                        <svg width="28" height="28" fill="none" stroke="#b8607a" stroke-width="1.5" viewBox="0 0 24 24">
                            <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/>
                        </svg>
                    </div>
                    <h3>Nothing here yet</h3>
                    <p>Explore our categories and add your favourite pieces.</p>
                    <a href="shop.php" class="btn-primary" style="text-decoration:none;">Browse the Collection</a>
                </div>

            <?php else: ?>
                <div class="cart-items">
                    <?php foreach ($cart as $product => $qty):
                        if (!isset($valid_products[$product])) continue;
                        $p = $valid_products[$product];
                        $lineTotal = $p['price'] * $qty;
                    ?>
                    <div class="cart-item">
                        <div class="cart-item-thumb">
                            <img src="<?= $p['img'] ?>" alt="<?= htmlspecialchars($product) ?>">
                        </div>
                        <div class="cart-item-info">
                            <div class="cart-item-name"><?= htmlspecialchars($product) ?></div>
                            <div class="cart-item-cat"><?= $p['cat'] ?></div>
                            <div class="cart-item-price">
                                RM <?= number_format($p['price'], 2) ?> × <?= $qty ?>
                                &nbsp;=&nbsp; RM <?= number_format($lineTotal, 2) ?>
                            </div>
                        </div>
                        <div>
                            <div class="cart-item-qty">Qty: <?= $qty ?></div>
                            <form action="cart_actions.php" method="POST" style="margin:0;">
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="product" value="<?= htmlspecialchars($product) ?>">
                                <button type="submit" class="cart-item-remove">Remove</button>
                            </form>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- TOTALS -->
                <div class="cart-totals">
                    <div class="totals-row">
                        <span class="totals-label">Subtotal</span>
                        <span class="totals-value">RM <?= number_format($cartTotal, 2) ?></span>
                    </div>
                    <div class="totals-row">
                        <span class="totals-label">Shipping</span>
                        <span class="totals-value"><?= $cartTotal >= 150 ? 'Free' : 'RM 8.00' ?></span>
                    </div>
                    <div class="totals-row">
                        <span class="totals-total-label">Order Total</span>
                        <span class="totals-total-amount">
                            RM <?= number_format($cartTotal >= 150 ? $cartTotal : $cartTotal + 8, 2) ?>
                        </span>
                    </div>
                </div>

                <!-- CLEAR CART -->
                <form action="cart_actions.php" method="POST" style="margin-top:14px; text-align:right;">
                    <input type="hidden" name="action" value="clear">
                    <button type="submit" class="back-btn" style="border:none; background:none; color:var(--text-light); font-size:0.62rem; letter-spacing:0.14em; text-transform:uppercase; cursor:pointer; transition:color 0.2s;"
                        onmouseover="this.style.color='var(--deep-rose)'" onmouseout="this.style.color='var(--text-light)'">
                        Clear Cart
                    </button>
                </form>

            <?php endif; ?>

            <!-- TRUST ITEMS -->
            <?php if (!$isSubmitted): ?>
            <div style="margin-top:36px; border-top:1px solid var(--rose); padding-top:24px;">
                <?php
                $trusts = [
                    ['icon' => '<path d="M20 7H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2z"/><path d="M16 3H8l-2 4h12l-2-4z"/>',
                     'title' => 'Gift Wrapping Included', 'desc' => 'Every order arrives beautifully wrapped'],
                    ['icon' => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
                     'title' => '3–5 Day Delivery', 'desc' => 'Carefully shipped to your address'],
                    ['icon' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
                     'title' => 'Secure Checkout', 'desc' => 'Your information is always protected'],
                ];
                foreach ($trusts as $t): ?>
                <div style="display:flex; gap:14px; align-items:center; padding:13px 0; border-bottom:1px solid var(--rose);">
                    <div style="width:36px;height:36px;background:var(--petal);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg width="17" height="17" fill="none" stroke="#b8607a" stroke-width="1.5" viewBox="0 0 24 24"><?= $t['icon'] ?></svg>
                    </div>
                    <div>
                        <strong style="display:block;font-size:0.68rem;letter-spacing:0.12em;text-transform:uppercase;color:var(--text-dark);margin-bottom:2px;"><?= $t['title'] ?></strong>
                        <span style="font-family:'Cormorant Garamond',serif;font-size:0.9rem;color:var(--text-mid);"><?= $t['desc'] ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- RIGHT: Checkout Form or Receipt -->
        <div class="form-card">

            <?php if ($isSubmitted): ?>
            <!-- RECEIPT -->
            <div class="receipt-wrap">
                <div class="receipt-check">
                    <svg width="26" height="26" fill="none" stroke="#b8607a" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M20 6L9 17l-5-5"/>
                    </svg>
                </div>
                <h2>Thank You, <?= $name ?>!</h2>
                <p>Your dreamy selections are being lovingly prepared.</p>
                <table class="receipt-table">
                    <tr><td>Full Name</td><td><?= $name ?></td></tr>
                    <tr><td>Email</td><td><?= $email ?></td></tr>
                    <tr><td>Contact</td><td><?= $contact ?></td></tr>
                    <tr><td>Delivery Address</td><td><?= nl2br($address) ?></td></tr>
                </table>
                <div class="receipt-total">
                    <span class="receipt-total-label">Order Total</span>
                    <span class="receipt-total-amount">RM <?= number_format($orderTotal, 2) ?></span>
                </div>
                <?php if ($loggedIn && $pointsEarned > 0): ?>
                <div style="background:#f0fdf4;border-left:3px solid #4ade80;padding:12px 16px;margin-bottom:20px;font-size:0.82rem;color:#166534;">
                    You earned <strong><?= number_format($pointsEarned) ?> reward points</strong> on this order!
                    <a href="dashboard.php" style="color:#166534;font-weight:500;margin-left:8px;">View Dashboard →</a>
                </div>
                <?php endif; ?>
                <div class="receipt-actions">
                    <a href="shop.php" class="btn-primary" style="text-decoration:none;">Shop Again</a>
                    <a href="index.php" class="btn-outline" style="text-decoration:none;">Back to Home</a>
                </div>
            </div>

            <?php else: ?>
            <!-- CHECKOUT FORM -->
            <div class="form-card-title">Complete Your Order</div>

            <?php if (!empty($errors)): ?>
            <div class="error-box">
                <ul><?php foreach ($errors as $err): ?><li><?= $err ?></li><?php endforeach; ?></ul>
            </div>
            <?php endif; ?>

            <form action="cart.php" method="POST" id="checkout-form">
                <input type="hidden" name="checkout" value="1">

                <span class="form-section-label">Customer Information</span>

                <?php if ($loggedIn): ?>
                <div style="background:var(--blush);border-left:3px solid var(--dusty-rose);padding:10px 14px;margin-bottom:18px;font-size:0.8rem;color:var(--text-mid);">
                    Signed in as <strong><?= htmlspecialchars($_SESSION['user_name'] ?? '') ?></strong> — your details are pre-filled.
                </div>
                <?php endif; ?>

                <div class="form-group">
                    <label for="name">Full Name *</label>
                    <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" placeholder="e.g. Jane Doe">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" placeholder="jane@example.com">
                    </div>
                    <div class="form-group">
                        <label for="contact">Contact Number *</label>
                        <input type="text" id="contact" name="contact" value="<?= htmlspecialchars($contact) ?>" placeholder="+60 12-345 6789">
                    </div>
                </div>

                <div class="form-group">
                    <label for="address">Delivery Address *</label>
                    <textarea id="address" name="address" placeholder="Your full delivery address"><?= htmlspecialchars($address) ?></textarea>
                </div>

                <span class="form-section-label">Order Summary</span>

                <?php if (!empty($cart)): ?>
                <div style="border:1px solid var(--rose); margin-bottom:16px;">
                    <?php foreach ($cart as $product => $qty):
                        if (!isset($valid_products[$product])) continue;
                        $p = $valid_products[$product];
                    ?>
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:11px 14px;border-bottom:1px solid var(--rose);">
                        <span style="font-family:'Cormorant Garamond',serif;font-size:0.95rem;color:var(--text-dark);">
                            <?= htmlspecialchars($product) ?> <span style="color:var(--text-light);">×<?= $qty ?></span>
                        </span>
                        <span style="font-family:'Jost',sans-serif;font-size:0.78rem;color:var(--dusty-rose);">
                            RM <?= number_format($p['price'] * $qty, 2) ?>
                        </span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <div class="order-summary-bar">
                    <span class="order-summary-label">Order Total</span>
                    <span class="order-summary-amount">
                        RM <?= number_format(empty($cart) ? 0 : ($cartTotal >= 150 ? $cartTotal : $cartTotal + 8), 2) ?>
                        <?php if (!empty($cart) && $cartTotal < 150): ?>
                        <span style="font-size:0.6rem;display:block;text-align:right;color:var(--text-light);margin-top:2px;">incl. RM 8.00 shipping</span>
                        <?php endif; ?>
                    </span>
                </div>

                <button type="submit" class="submit-btn" <?= empty($cart) ? 'disabled' : '' ?>>
                    <?= empty($cart) ? 'Add Items to Checkout' : 'Complete My Order' ?>
                </button>

            </form>
            <?php endif; ?>

        </div><!-- /form-card -->
    </div>
</section>

<?php include 'footer.php'; ?>
