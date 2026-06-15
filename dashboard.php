<?php
/**
 * File        : dashboard.php
 * Description : The user account dashboard. Displays the user's reward points,
 *               order history, and allows them to update their profile details
 *               and change their password. Only accessible to logged-in users.
 * Author      : Tan Wei Ting (23094709)
 * Subject     : WEB2202 WEB PROGRAMMING
 * Date        : February 2026
 */

// Start the session to access the logged-in user's data
session_start();

// Load database and session helper functions
require_once 'db.php';
require_once 'session_check.php';

// Redirect to login page if the user is not logged in
requireLogin();

// Check if the session has been inactive for too long and log out if so
checkSessionTimeout();

// Set browser tab title
$pageTitle = "My Account";

// Get the database connection
$db = getDB();

// Get the ID of the currently logged-in user from the session
$userId = $_SESSION['user_id'];

// Fetch the current user's details from the database
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

// Handle the profile update form submission
$profileSuccess = false;
$profileErrors  = [];

// Only process if the form was submitted with the update_profile button
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {

    // Get the submitted form values and remove leading/trailing whitespace
    $name    = trim($_POST['full_name'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    // Validate that required fields are not empty
    if ($name === '')    $profileErrors['full_name'] = 'Full name is required.';
    if ($phone === '')   $profileErrors['phone']     = 'Contact number is required.';
    if ($address === '') $profileErrors['address']   = 'Address is required.';

    // Password change is optional — only validate if a new password was entered
    $newPass = $_POST['new_password'] ?? '';
    $curPass = $_POST['current_password'] ?? '';
    if ($newPass !== '') {
        if (!password_verify($curPass, $user['password'])) {
            $profileErrors['current_password'] = 'Current password is incorrect.';
        } elseif (strlen($newPass) < 8) {
            $profileErrors['new_password'] = 'New password must be at least 8 characters.';
        }
    }

    if (empty($profileErrors)) {
        if ($newPass !== '') {
            $hash = password_hash($newPass, PASSWORD_DEFAULT);
            $db->prepare("UPDATE users SET full_name=?, phone=?, address=?, password=? WHERE id=?")
               ->execute([$name, $phone, $address, $hash, $userId]);
        } else {
            $db->prepare("UPDATE users SET full_name=?, phone=?, address=? WHERE id=?")
               ->execute([$name, $phone, $address, $userId]);
        }
        $_SESSION['user_name'] = $name;
        $profileSuccess = true;
        // Refresh user data
        $stmt->execute([$userId]);
        $user = $stmt->fetch();
    }
}

// Fetch order history
$orders = $db->prepare(
    "SELECT o.*,
            GROUP_CONCAT(oi.product_name ORDER BY oi.id SEPARATOR ', ') AS items,
            SUM(oi.quantity) AS total_qty
     FROM orders o
     LEFT JOIN order_items oi ON oi.order_id = o.id
     WHERE o.user_id = ?
     GROUP BY o.id
     ORDER BY o.created_at DESC"
);
$orders->execute([$userId]);
$orderList = $orders->fetchAll();

// Reward points value (100 pts = RM 5)
$rewardValue = number_format($user['reward_points'] / 100 * 5, 2);
?>
<?php include 'header.php'; ?>

<style>
.dash-hero {
    background: linear-gradient(135deg, #fef1f5 0%, #fce8f0 50%, #f5cede 100%);
    padding: 48px 40px;
    border-bottom: 1px solid var(--rose);
    display: flex;
    align-items: center;
    gap: 20px;
}
.dash-hero-avatar {
    width: 64px; height: 64px;
    background: var(--petal);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.dash-hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: 1.8rem;
    color: var(--text-dark);
    font-weight: 400;
    margin-bottom: 4px;
}
.dash-hero p {
    font-family: 'Cormorant Garamond', serif;
    font-size: 0.95rem;
    color: var(--text-mid);
}
.dash-layout {
    max-width: 1100px;
    margin: 50px auto;
    padding: 0 40px;
    display: grid;
    grid-template-columns: 260px 1fr;
    gap: 36px;
    align-items: start;
}
/* SIDEBAR */
.dash-sidebar { display: flex; flex-direction: column; gap: 14px; }
.points-card {
    background: var(--deep-rose);
    color: #fff;
    padding: 24px 20px;
    text-align: center;
}
.points-card .pts-label {
    font-size: 0.62rem;
    letter-spacing: 0.22em;
    text-transform: uppercase;
    opacity: .8;
    margin-bottom: 8px;
}
.points-card .pts-value {
    font-family: 'Playfair Display', serif;
    font-size: 2.4rem;
    display: block;
    margin-bottom: 4px;
}
.points-card .pts-note {
    font-family: 'Cormorant Garamond', serif;
    font-size: 0.88rem;
    opacity: .75;
}
.sidebar-stat {
    background: var(--cream);
    border: 1px solid var(--rose);
    padding: 16px 18px;
    text-align: center;
}
.sidebar-stat .st-num {
    font-family: 'Playfair Display', serif;
    font-size: 1.8rem;
    color: var(--deep-rose);
    display: block;
}
.sidebar-stat .st-lbl {
    font-size: 0.65rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--text-mid);
}
.sidebar-nav { display: flex; flex-direction: column; gap: 2px; }
.sidebar-nav a {
    display: block;
    padding: 11px 16px;
    font-size: 0.72rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--text-mid);
    text-decoration: none;
    border: 1px solid transparent;
    transition: all 0.2s;
}
.sidebar-nav a:hover,
.sidebar-nav a.active {
    background: var(--blush);
    border-color: var(--rose);
    color: var(--deep-rose);
}
/* MAIN CONTENT */
.dash-main { display: flex; flex-direction: column; gap: 30px; }
.dash-panel {
    background: var(--cream);
    border: 1px solid var(--rose);
}
.dash-panel-hd {
    padding: 18px 24px;
    border-bottom: 1px solid var(--rose);
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    color: var(--text-dark);
    font-weight: 400;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.dash-panel-body { padding: 24px; }
/* FORM */
.form-group { margin-bottom: 16px; }
.form-group label {
    display: block;
    font-size: 0.66rem;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: var(--text-mid);
    margin-bottom: 7px;
}
.form-group input,
.form-group textarea {
    width: 100%;
    padding: 11px 13px;
    border: 1px solid var(--rose);
    background: var(--main);
    font-family: 'Cormorant Garamond', serif;
    font-size: 0.98rem;
    color: var(--text-dark);
    outline: none;
    transition: border-color 0.2s;
    border-radius: 0;
    -webkit-appearance: none;
}
.form-group input:focus,
.form-group textarea:focus { border-color: var(--dusty-rose); background: #fff; }
.form-group textarea { resize: vertical; min-height: 70px; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
.field-error { font-size: 0.72rem; color: var(--deep-rose); margin-top: 4px; }
.input-error { border-color: var(--dusty-rose) !important; }
.save-btn {
    background: var(--deep-rose);
    color: #fff;
    border: none;
    padding: 13px 32px;
    font-family: 'Jost', sans-serif;
    font-size: 0.72rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    cursor: pointer;
    transition: background 0.3s;
}
.save-btn:hover { background: var(--dusty-rose); }
.success-msg {
    background: #f0fdf4;
    border-left: 3px solid #4ade80;
    padding: 12px 16px;
    margin-bottom: 18px;
    font-size: 0.82rem;
    color: #166534;
}
/* ORDERS TABLE */
.orders-table {
    width: 100%;
    border-collapse: collapse;
}
.orders-table th {
    font-size: 0.62rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--text-mid);
    padding: 10px 12px;
    border-bottom: 2px solid var(--rose);
    text-align: left;
}
.orders-table td {
    padding: 12px 12px;
    font-family: 'Cormorant Garamond', serif;
    font-size: 0.97rem;
    color: var(--text-dark);
    border-bottom: 1px solid var(--rose);
    vertical-align: top;
}
.orders-table tr:last-child td { border-bottom: none; }
.badge-total {
    font-family: 'Jost', sans-serif;
    font-size: 0.8rem;
    color: var(--deep-rose);
}
.empty-msg {
    text-align: center;
    padding: 40px 20px;
    font-family: 'Cormorant Garamond', serif;
    font-size: 1rem;
    color: var(--text-light);
}
.empty-msg a { color: var(--deep-rose); text-decoration: none; }
.section-divider {
    font-size: 0.62rem;
    letter-spacing: 0.22em;
    text-transform: uppercase;
    color: var(--dusty-rose);
    margin: 20px 0 12px;
    display: block;
}
@media (max-width: 900px) {
    .dash-layout { grid-template-columns: 1fr; padding: 0 20px; }
    .dash-hero { padding: 36px 20px; }
    .form-row { grid-template-columns: 1fr; }
}
</style>

<!-- HERO -->
<div class="dash-hero">
    <div class="dash-hero-avatar">
        <svg width="28" height="28" fill="none" stroke="#b8607a" stroke-width="1.5" viewBox="0 0 24 24">
            <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/>
        </svg>
    </div>
    <div>
        <h1>Hello, <?= htmlspecialchars($user['full_name']) ?>!</h1>
        <p>Welcome to your personal Sophielia dashboard.</p>
    </div>
</div>

<div class="dash-layout">

    <!-- SIDEBAR -->
    <aside class="dash-sidebar">
        <div class="points-card">
            <div class="pts-label">Reward Points</div>
            <span class="pts-value"><?= number_format($user['reward_points']) ?></span>
            <div class="pts-note">Worth RM <?= $rewardValue ?> &nbsp;·&nbsp; 100 pts = RM 5</div>
        </div>
        <div class="sidebar-stat">
            <span class="st-num"><?= count($orderList) ?></span>
            <span class="st-lbl">Total Orders</span>
        </div>
        <nav class="sidebar-nav">
            <a href="#orders"  class="active">Order History</a>
            <a href="#profile">Edit Profile</a>
            <a href="#password">Change Password</a>
            <a href="shop.php">Continue Shopping</a>
            <a href="logout.php">Sign Out</a>
        </nav>
    </aside>

    <!-- MAIN -->
    <div class="dash-main">

        <!-- ORDER HISTORY -->
        <div class="dash-panel" id="orders">
            <div class="dash-panel-hd">
                Order History
                <a href="shop.php" class="btn-outline" style="text-decoration:none; padding:8px 18px; font-size:0.65rem;">Shop More</a>
            </div>
            <div class="dash-panel-body" style="padding:0;">
                <?php if (empty($orderList)): ?>
                <div class="empty-msg">
                    No orders yet. <a href="shop.php">Start shopping</a> to earn reward points!
                </div>
                <?php else: ?>
                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Date</th>
                            <th>Items</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orderList as $ord): ?>
                        <tr>
                            <td>#<?= str_pad($ord['id'], 5, '0', STR_PAD_LEFT) ?></td>
                            <td><?= date('d M Y', strtotime($ord['created_at'])) ?></td>
                            <td style="max-width:220px;"><?= htmlspecialchars($ord['items'] ?? '—') ?></td>
                            <td class="badge-total">RM <?= number_format($ord['total_amount'], 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>

        <!-- PROFILE EDIT -->
        <div class="dash-panel" id="profile">
            <div class="dash-panel-hd">Edit Profile</div>
            <div class="dash-panel-body">
                <?php if ($profileSuccess): ?>
                <div class="success-msg">Profile updated successfully!</div>
                <?php endif; ?>
                <form method="POST" action="dashboard.php#profile">
                    <input type="hidden" name="update_profile" value="1">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="p_name">Full Name *</label>
                            <input type="text" id="p_name" name="full_name"
                                   value="<?= htmlspecialchars($user['full_name']) ?>"
                                   class="<?= isset($profileErrors['full_name']) ? 'input-error' : '' ?>">
                            <?php if (isset($profileErrors['full_name'])): ?>
                            <div class="field-error"><?= $profileErrors['full_name'] ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="form-group">
                            <label for="p_phone">Contact Number *</label>
                            <input type="tel" id="p_phone" name="phone"
                                   value="<?= htmlspecialchars($user['phone'] ?? '') ?>"
                                   class="<?= isset($profileErrors['phone']) ? 'input-error' : '' ?>">
                            <?php if (isset($profileErrors['phone'])): ?>
                            <div class="field-error"><?= $profileErrors['phone'] ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled
                               style="background:var(--blush); color:var(--text-light); cursor:not-allowed;">
                    </div>
                    <div class="form-group">
                        <label for="p_addr">Delivery Address *</label>
                        <textarea id="p_addr" name="address"
                                  class="<?= isset($profileErrors['address']) ? 'input-error' : '' ?>"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                        <?php if (isset($profileErrors['address'])): ?>
                        <div class="field-error"><?= $profileErrors['address'] ?></div>
                        <?php endif; ?>
                    </div>

                    <span class="section-divider" id="password">Change Password (leave blank to keep current)</span>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Current Password</label>
                            <input type="password" name="current_password" placeholder="Current password"
                                   class="<?= isset($profileErrors['current_password']) ? 'input-error' : '' ?>">
                            <?php if (isset($profileErrors['current_password'])): ?>
                            <div class="field-error"><?= $profileErrors['current_password'] ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="form-group">
                            <label>New Password</label>
                            <input type="password" name="new_password" placeholder="Min 8 characters"
                                   class="<?= isset($profileErrors['new_password']) ? 'input-error' : '' ?>">
                            <?php if (isset($profileErrors['new_password'])): ?>
                            <div class="field-error"><?= $profileErrors['new_password'] ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <button type="submit" class="save-btn">Save Changes</button>
                </form>
            </div>
        </div>

    </div><!-- /dash-main -->
</div><!-- /dash-layout -->

<?php include 'footer.php'; ?>
