<?php
/**
 * File        : header.php
 * Description : Shared header file included at the top of every page.
 *               Contains the HTML <head> section, announcement bar, and
 *               the main navigation bar. The navigation is auth-aware:
 *               it shows different links depending on whether the user is
 *               logged in, and whether they are an admin or regular user.
 * Author      : Tan Wei Ting (23094709)
 * Subject     : WEB2202 WEB PROGRAMMING
 * Date        : February 2026
 */

// Start the session only if one has not already been started
// (avoids the "session already started" warning)
if (session_status() === PHP_SESSION_NONE) session_start();

// Count the total number of items in the cart (sum of all quantities)
$cartCount = array_sum($_SESSION['cart'] ?? []);

// Check if the current visitor is logged in
$_isLoggedIn = isset($_SESSION['user_id']);

// Check if the logged-in user has the admin role
$_isAdmin    = isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';

// Get the logged-in user's display name (used in the nav bar)
$_userName   = $_SESSION['user_name'] ?? '';

// Load notification helper and get unread count for logged-in users
$_unreadNotif = 0;
if ($_isLoggedIn) {
    require_once __DIR__ . '/notif.php';
    $_unreadNotif = getUnreadCount((int) $_SESSION['user_id']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sophielia Aura — <?php echo $pageTitle ?? 'Fashion Boutique'; ?></title>
    <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__.'/style.css') ?>">
</head>
<body>

<div class="announcement-bar">Free Shipping on orders over RM 150 &nbsp;·&nbsp; New Aura Collection Now Available</div>

<nav>
    <div class="nav-inner">
        <button class="mob-menu-btn" id="mobMenuBtn" aria-label="Open menu">
            <span></span><span></span><span></span>
        </button>
        <ul class="nav-links">
            <li><a href="index.php" <?php echo (basename($_SERVER['PHP_SELF'])=='index.php') ? 'class="active"' : ''; ?>>Home</a></li>
            <li><a href="shop.php" <?php echo (basename($_SERVER['PHP_SELF'])=='shop.php') ? 'class="active"' : ''; ?>>Shop</a></li>
            <li><a href="about.php" <?php echo (basename($_SERVER['PHP_SELF'])=='about.php') ? 'class="active"' : ''; ?>>About</a></li>
            <li><a href="contact.php" <?php echo (basename($_SERVER['PHP_SELF'])=='contact.php') ? 'class="active"' : ''; ?>>Contact</a></li>
            <li><a href="ambassador.php" <?php echo (basename($_SERVER['PHP_SELF'])=='ambassador.php') ? 'class="active"' : ''; ?>>Ambassador</a></li>
        </ul>
        <a href="index.php" class="nav-logo">Sophielia</a>
        <div class="nav-icons">
            <?php if ($_isLoggedIn): ?>
                <?php if ($_isAdmin): ?>
                <a href="admin.php" class="nav-auth-link <?php echo (basename($_SERVER['PHP_SELF'])=='admin.php') ? 'active' : ''; ?>" title="Admin Panel">Panel</a>
                <?php endif; ?>
                <a href="dashboard.php" class="nav-auth-link <?php echo (basename($_SERVER['PHP_SELF'])=='dashboard.php') ? 'active' : ''; ?>" title="My Account">
                    <?= htmlspecialchars($_userName) ?>
                </a>
                <a href="notifications.php" class="notif-nav-link <?php echo (basename($_SERVER['PHP_SELF'])=='notifications.php') ? 'active' : ''; ?>" title="Notifications" style="position:relative;display:inline-flex;align-items:center;">
                    <img src="assets/bell.png" width="20" height="20" alt="Notifications" style="vertical-align:middle;">
                    <?php if ($_unreadNotif > 0): ?>
                    <span style="position:absolute;top:-6px;right:-8px;background:var(--deep-rose);color:#fff;font-size:0.58rem;font-family:'Jost',sans-serif;font-weight:500;min-width:16px;height:16px;border-radius:8px;display:flex;align-items:center;justify-content:center;padding:0 3px;letter-spacing:0;">
                        <?= $_unreadNotif > 9 ? '9+' : $_unreadNotif ?>
                    </span>
                    <?php endif; ?>
                </a>
                <a href="logout.php" class="nav-auth-link" title="Sign Out">Logout</a>
            <?php else: ?>
                <a href="login.php" class="nav-auth-link <?php echo (basename($_SERVER['PHP_SELF'])=='login.php') ? 'active' : ''; ?>">Login</a>
                <a href="register.php" class="nav-auth-link <?php echo (basename($_SERVER['PHP_SELF'])=='register.php') ? 'active' : ''; ?>">Register</a>
            <?php endif; ?>
            <a href="cart.php" class="cart-nav-link <?php echo (basename($_SERVER['PHP_SELF'])=='cart.php') ? 'active' : ''; ?>" title="Cart">
                <img src="assets/cart.svg" width="20" height="20" alt="Cart">
                <?php if ($cartCount > 0): ?><span class="cart-badge"><?= $cartCount ?></span><?php endif; ?>
            </a>
        </div>
    </div>
</nav>

<!-- MOBILE DRAWER -->
<div class="mob-overlay" id="mobOverlay"></div>
<div class="mob-drawer" id="mobDrawer">
    <div class="mob-drawer-head">
        <a href="index.php" class="mob-drawer-logo">Sophielia</a>
        <button class="mob-drawer-close" id="mobDrawerClose" aria-label="Close menu">&#10005;</button>
    </div>
    <ul class="mob-drawer-links">
        <li><a href="index.php" <?php echo (basename($_SERVER['PHP_SELF'])=='index.php') ? 'class="active"' : ''; ?>>Home</a></li>
        <li><a href="shop.php" <?php echo (basename($_SERVER['PHP_SELF'])=='shop.php') ? 'class="active"' : ''; ?>>Shop</a></li>
        <li><a href="about.php" <?php echo (basename($_SERVER['PHP_SELF'])=='about.php') ? 'class="active"' : ''; ?>>About</a></li>
        <li><a href="contact.php" <?php echo (basename($_SERVER['PHP_SELF'])=='contact.php') ? 'class="active"' : ''; ?>>Contact</a></li>
        <li><a href="ambassador.php" <?php echo (basename($_SERVER['PHP_SELF'])=='ambassador.php') ? 'class="active"' : ''; ?>>Ambassador</a></li>
    </ul>
    <div class="mob-drawer-auth">
        <?php if ($_isLoggedIn): ?>
            <?php if ($_isAdmin): ?>
            <a href="admin.php">&#9998;&nbsp; Admin Panel</a>
            <?php endif; ?>
            <a href="dashboard.php">&#128100;&nbsp; <?= htmlspecialchars($_userName) ?></a>
            <a href="notifications.php">&#128276;&nbsp; Notifications<?php if ($_unreadNotif > 0): ?> <span style="background:var(--deep-rose);color:#fff;font-size:0.62rem;padding:1px 6px;border-radius:8px;margin-left:4px;"><?= $_unreadNotif ?></span><?php endif; ?></a>
            <a href="logout.php">&#8594;&nbsp; Logout</a>
        <?php else: ?>
            <a href="login.php">&#128100;&nbsp; Login</a>
            <a href="register.php">&#43;&nbsp; Register</a>
        <?php endif; ?>
        <a href="cart.php">&#128722;&nbsp; Cart<?php if ($cartCount > 0): ?> (<?= $cartCount ?>)<?php endif; ?></a>
    </div>
</div>
<script>
(function(){
    var btn     = document.getElementById('mobMenuBtn');
    var drawer  = document.getElementById('mobDrawer');
    var overlay = document.getElementById('mobOverlay');
    var close   = document.getElementById('mobDrawerClose');
    function openDrawer()  {
        drawer.classList.add('open');
        overlay.classList.add('open');
        btn.classList.add('open');
        document.body.style.overflow = 'hidden';
    }
    function closeDrawer() {
        drawer.classList.remove('open');
        overlay.classList.remove('open');
        btn.classList.remove('open');
        document.body.style.overflow = '';
    }
    btn.addEventListener('click', openDrawer);
    close.addEventListener('click', closeDrawer);
    overlay.addEventListener('click', closeDrawer);
})();
</script>

