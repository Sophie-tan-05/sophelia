<?php
/**
 * File        : admin.php
 * Description : Administrator control panel. Displays a summary of all
 *               registered users and all orders placed in the system.
 *               Admins can delete users (except themselves) and delete orders.
 *               Access is restricted to users with the 'admin' role only.
 * Author      : Tan Wei Ting (23094709)
 * Subject     : WEB2202 WEB PROGRAMMING
 * Date        : February 2026
 */

// Start session to access admin user data
session_start();

// Load database connection and session helper functions
require_once 'db.php';
require_once 'session_check.php';

// This page requires admin role — redirect non-admins to their dashboard
requireAdmin();

// Check and enforce the 30-minute inactivity session timeout
checkSessionTimeout();

// Set the browser tab title
$pageTitle = "Admin Panel";

// Get database connection
$db = getDB();

// =====================================================
// SECTION: Handle Delete User (POST request)
// Processes the delete button click from the users table
// =====================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user'])) {
    $delId = (int)$_POST['user_id'];
    if ($delId !== (int)$_SESSION['user_id']) { // prevent self-delete
        $db->prepare("DELETE FROM users WHERE id = ?")->execute([$delId]);
    }
    header('Location: admin.php?deleted=1');
    exit;
}

// Handle delete order
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_order'])) {
    $delOrdId = (int)$_POST['order_id'];
    $db->prepare("DELETE FROM orders WHERE id = ?")->execute([$delOrdId]);
    header('Location: admin.php?order_deleted=1');
    exit;
}

// Fetch all users
$users = $db->query(
    "SELECT id, full_name, email, phone, role, reward_points, created_at FROM users ORDER BY created_at DESC"
)->fetchAll();

// Fetch all orders with item summary
$orders = $db->query(
    "SELECT o.id, o.customer_name, o.customer_email, o.total_amount, o.created_at,
            GROUP_CONCAT(oi.product_name ORDER BY oi.id SEPARATOR ', ') AS items,
            SUM(oi.quantity) AS total_qty
     FROM orders o
     LEFT JOIN order_items oi ON oi.order_id = o.id
     GROUP BY o.id
     ORDER BY o.created_at DESC"
)->fetchAll();
?>
<?php include 'header.php'; ?>

<style>
.admin-hero {
    background: linear-gradient(135deg, #fef1f5 0%, #fce8f0 50%, #f5cede 100%);
    padding: 40px 40px;
    border-bottom: 1px solid var(--rose);
    display: flex;
    align-items: center;
    gap: 16px;
}
.admin-hero-icon {
    width: 52px; height: 52px;
    background: var(--petal);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.admin-hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: 1.7rem;
    color: var(--text-dark);
    font-weight: 400;
    margin-bottom: 3px;
}
.admin-hero p {
    font-family: 'Cormorant Garamond', serif;
    font-size: 0.95rem;
    color: var(--text-mid);
}
.admin-wrap {
    max-width: 1200px;
    margin: 44px auto;
    padding: 0 40px;
    display: flex;
    flex-direction: column;
    gap: 40px;
}
.admin-section-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.2rem;
    color: var(--text-dark);
    font-weight: 400;
    padding: 16px 22px;
    border-bottom: 1px solid var(--rose);
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.admin-panel {
    background: var(--cream);
    border: 1px solid var(--rose);
}
.admin-table {
    width: 100%;
    border-collapse: collapse;
}
.admin-table th {
    font-size: 0.6rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--text-mid);
    padding: 11px 14px;
    border-bottom: 2px solid var(--rose);
    text-align: left;
    background: var(--blush);
}
.admin-table td {
    padding: 12px 14px;
    font-family: 'Cormorant Garamond', serif;
    font-size: 0.96rem;
    color: var(--text-dark);
    border-bottom: 1px solid var(--rose);
    vertical-align: middle;
}
.admin-table tr:last-child td { border-bottom: none; }
.admin-table tr:hover td { background: #fef6f9; }
.badge-role {
    display: inline-block;
    font-family: 'Jost', sans-serif;
    font-size: 0.58rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    padding: 3px 9px;
    border-radius: 20px;
}
.badge-admin { background: var(--petal); color: var(--deep-rose); }
.badge-user  { background: #f0fdf4; color: #166534; }
.action-btns { display: flex; gap: 6px; align-items: center; }
.btn-edit {
    display: inline-block;
    font-family: 'Jost', sans-serif;
    font-size: 0.6rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    padding: 6px 14px;
    border: 1px solid var(--dusty-rose);
    color: var(--deep-rose);
    text-decoration: none;
    background: transparent;
    cursor: pointer;
    transition: all 0.2s;
}
.btn-edit:hover { background: var(--petal); }
.btn-delete {
    display: inline-block;
    font-family: 'Jost', sans-serif;
    font-size: 0.6rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    padding: 6px 14px;
    border: 1px solid #f5c0c0;
    color: #b91c1c;
    background: transparent;
    cursor: pointer;
    transition: all 0.2s;
}
.btn-delete:hover { background: #fee2e2; }
.stat-bar {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    margin-bottom: 30px;
}
.stat-card {
    background: var(--cream);
    border: 1px solid var(--rose);
    padding: 22px 18px;
    text-align: center;
}
.stat-card .s-num {
    font-family: 'Playfair Display', serif;
    font-size: 2.2rem;
    color: var(--deep-rose);
    display: block;
    margin-bottom: 4px;
}
.stat-card .s-lbl {
    font-size: 0.62rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--text-mid);
}
.alert-success {
    background: #f0fdf4;
    border-left: 3px solid #4ade80;
    padding: 12px 16px;
    margin-bottom: 24px;
    font-size: 0.82rem;
    color: #166534;
}
.pts-badge {
    font-family: 'Jost', sans-serif;
    font-size: 0.78rem;
    color: var(--deep-rose);
}
@media (max-width: 900px) {
    .admin-wrap { padding: 0 20px; }
    .admin-hero { padding: 32px 20px; }
    .stat-bar { grid-template-columns: 1fr 1fr; }
    .admin-table { font-size: 0.85rem; }
    .admin-table th, .admin-table td { padding: 9px 10px; }
}
</style>

<!-- HERO -->
<div class="admin-hero">
    <div class="admin-hero-icon">
        <svg width="24" height="24" fill="none" stroke="#b8607a" stroke-width="1.5" viewBox="0 0 24 24">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
        </svg>
    </div>
    <div>
        <h1>Admin Panel</h1>
        <p>Manage users, orders, and store data — Sophielia Aura.</p>
    </div>
</div>

<div class="admin-wrap">

    <?php if (isset($_GET['deleted'])): ?>
    <div class="alert-success">User deleted successfully.</div>
    <?php endif; ?>
    <?php if (isset($_GET['order_deleted'])): ?>
    <div class="alert-success">Order deleted successfully.</div>
    <?php endif; ?>
    <?php if (isset($_GET['updated'])): ?>
    <div class="alert-success">User updated successfully.</div>
    <?php endif; ?>

    <!-- STATS -->
    <div class="stat-bar">
        <div class="stat-card">
            <span class="s-num"><?= count($users) ?></span>
            <span class="s-lbl">Total Users</span>
        </div>
        <div class="stat-card">
            <span class="s-num"><?= count($orders) ?></span>
            <span class="s-lbl">Total Orders</span>
        </div>
        <div class="stat-card">
            <span class="s-num">RM <?= number_format(array_sum(array_column($orders, 'total_amount')), 2) ?></span>
            <span class="s-lbl">Total Revenue</span>
        </div>
    </div>

    <!-- USERS TABLE -->
    <div class="admin-panel">
        <div class="admin-section-title">
            All Users
            <span style="font-family:'Jost',sans-serif;font-size:0.7rem;letter-spacing:0.12em;color:var(--text-mid);"><?= count($users) ?> accounts</span>
        </div>
        <div style="overflow-x:auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Points</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td style="color:var(--text-light);font-size:0.82rem;">#<?= $u['id'] ?></td>
                    <td><?= htmlspecialchars($u['full_name']) ?></td>
                    <td style="font-family:'Jost',sans-serif;font-size:0.8rem;"><?= htmlspecialchars($u['email']) ?></td>
                    <td><?= htmlspecialchars($u['phone'] ?? '—') ?></td>
                    <td><span class="badge-role badge-<?= $u['role'] ?>"><?= $u['role'] ?></span></td>
                    <td class="pts-badge"><?= number_format($u['reward_points']) ?> pts</td>
                    <td style="font-size:0.82rem;color:var(--text-light);"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                    <td>
                        <div class="action-btns">
                            <a href="admin_edit_user.php?id=<?= $u['id'] ?>" class="btn-edit">Edit</a>
                            <?php if ($u['id'] !== (int)$_SESSION['user_id']): ?>
                            <form method="POST" action="admin.php" onsubmit="return confirm('Delete this user? This cannot be undone.');" style="margin:0;">
                                <input type="hidden" name="delete_user" value="1">
                                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                <button type="submit" class="btn-delete">Delete</button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </div>

    <!-- ORDERS TABLE -->
    <div class="admin-panel">
        <div class="admin-section-title">
            All Orders
            <span style="font-family:'Jost',sans-serif;font-size:0.7rem;letter-spacing:0.12em;color:var(--text-mid);"><?= count($orders) ?> orders</span>
        </div>
        <div style="overflow-x:auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--text-light);font-family:'Cormorant Garamond',serif;">No orders yet.</td></tr>
                <?php else: ?>
                <?php foreach ($orders as $ord): ?>
                <tr>
                    <td style="color:var(--text-light);font-size:0.82rem;">#<?= str_pad($ord['id'], 5, '0', STR_PAD_LEFT) ?></td>
                    <td><?= htmlspecialchars($ord['customer_name']) ?></td>
                    <td style="font-family:'Jost',sans-serif;font-size:0.78rem;"><?= htmlspecialchars($ord['customer_email']) ?></td>
                    <td style="max-width:200px;font-size:0.88rem;color:var(--text-mid);"><?= htmlspecialchars($ord['items'] ?? '—') ?></td>
                    <td class="pts-badge">RM <?= number_format($ord['total_amount'], 2) ?></td>
                    <td style="font-size:0.82rem;color:var(--text-light);"><?= date('d M Y', strtotime($ord['created_at'])) ?></td>
                    <td>
                        <form method="POST" action="admin.php" onsubmit="return confirm('Delete this order permanently?');" style="margin:0;">
                            <input type="hidden" name="delete_order" value="1">
                            <input type="hidden" name="order_id" value="<?= $ord['id'] ?>">
                            <button type="submit" class="btn-delete">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
        </div>
    </div>

</div><!-- /admin-wrap -->

<?php include 'footer.php'; ?>
