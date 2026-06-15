<?php
/**
 * File        : admin_edit_user.php
 * Description : Admin page for editing an existing user's account details.
 *               Allows the admin to update the user's name, email, phone,
 *               address, role, reward points, and optionally reset their
 *               password. Only accessible to admin users.
 * Author      : Tan Wei Ting (23094709)
 * Subject     : WEB2202 WEB PROGRAMMING
 * Date        : February 2026
 */

// Start session so we can verify the admin is logged in
session_start();

// Load database connection and session helper functions
require_once 'db.php';
require_once 'session_check.php';

// Restrict access to admin users only
requireAdmin();

// Enforce the 30-minute session timeout for inactivity
checkSessionTimeout();

// Get a database connection instance
$db = getDB();

// Get the user ID from the URL query string (e.g. admin_edit_user.php?id=5)
// Cast to integer to prevent SQL injection
$userId = (int)($_GET['id'] ?? 0);

if (!$userId) {
    header('Location: admin.php');
    exit;
}

// Fetch user
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: admin.php');
    exit;
}

$pageTitle = "Edit User — " . htmlspecialchars($user['full_name']);
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_user'])) {
    $name    = trim($_POST['full_name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $role    = $_POST['role'] ?? 'user';
    $points  = (int)($_POST['reward_points'] ?? 0);

    if ($name === '')  $errors['full_name'] = 'Full name is required.';
    if ($email === '') {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Invalid email address.';
    } else {
        // Check email uniqueness (excluding this user)
        $chk = $db->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $chk->execute([$email, $userId]);
        if ($chk->fetch()) $errors['email'] = 'This email is already in use.';
    }
    if (!in_array($role, ['user', 'admin'])) $role = 'user';
    if ($points < 0) $points = 0;

    // Optional password reset
    $newPass = trim($_POST['new_password'] ?? '');
    if ($newPass !== '' && strlen($newPass) < 8) {
        $errors['new_password'] = 'Password must be at least 8 characters.';
    }

    if (empty($errors)) {
        if ($newPass !== '') {
            $hash = password_hash($newPass, PASSWORD_DEFAULT);
            $db->prepare("UPDATE users SET full_name=?, email=?, phone=?, address=?, role=?, reward_points=?, password=? WHERE id=?")
               ->execute([$name, $email, $phone, $address, $role, $points, $hash, $userId]);
        } else {
            $db->prepare("UPDATE users SET full_name=?, email=?, phone=?, address=?, role=?, reward_points=? WHERE id=?")
               ->execute([$name, $email, $phone, $address, $role, $points, $userId]);
        }
        $success = true;
        // Refresh user data
        $stmt->execute([$userId]);
        $user = $stmt->fetch();
    }
}
?>
<?php include 'header.php'; ?>

<style>
.edit-hero {
    background: linear-gradient(135deg, #fef1f5 0%, #fce8f0 50%, #f5cede 100%);
    padding: 38px 40px;
    border-bottom: 1px solid var(--rose);
    display: flex;
    align-items: center;
    gap: 14px;
}
.edit-hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: 1.6rem;
    color: var(--text-dark);
    font-weight: 400;
    margin-bottom: 3px;
}
.edit-hero p {
    font-family: 'Cormorant Garamond', serif;
    font-size: 0.92rem;
    color: var(--text-mid);
}
.edit-wrap {
    max-width: 720px;
    margin: 44px auto;
    padding: 0 40px;
}
.edit-panel {
    background: var(--cream);
    border: 1px solid var(--rose);
}
.edit-panel-hd {
    padding: 17px 24px;
    border-bottom: 1px solid var(--rose);
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    color: var(--text-dark);
    font-weight: 400;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.edit-panel-body { padding: 28px 24px; }
.form-group { margin-bottom: 18px; }
.form-group label {
    display: block;
    font-size: 0.65rem;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: var(--text-mid);
    margin-bottom: 7px;
}
.form-group input,
.form-group select,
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
.form-group select { cursor: pointer; }
.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus { border-color: var(--dusty-rose); background: #fff; }
.form-group textarea { resize: vertical; min-height: 70px; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
.field-error { font-size: 0.72rem; color: var(--deep-rose); margin-top: 4px; }
.input-error { border-color: var(--dusty-rose) !important; }
.success-msg {
    background: #f0fdf4;
    border-left: 3px solid #4ade80;
    padding: 12px 16px;
    margin-bottom: 20px;
    font-size: 0.82rem;
    color: #166534;
}
.section-divider {
    font-size: 0.62rem;
    letter-spacing: 0.22em;
    text-transform: uppercase;
    color: var(--dusty-rose);
    margin: 22px 0 14px;
    display: block;
}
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
.back-link {
    font-family: 'Jost', sans-serif;
    font-size: 0.65rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--text-mid);
    text-decoration: none;
    transition: color 0.2s;
}
.back-link:hover { color: var(--deep-rose); }
@media (max-width: 700px) {
    .edit-wrap { padding: 0 20px; }
    .edit-hero { padding: 28px 20px; }
    .form-row { grid-template-columns: 1fr; }
}
</style>

<!-- HERO -->
<div class="edit-hero">
    <div>
        <h1>Edit User</h1>
        <p>Modifying account for <strong><?= htmlspecialchars($user['full_name']) ?></strong> &nbsp;·&nbsp; <?= htmlspecialchars($user['email']) ?></p>
    </div>
</div>

<div class="edit-wrap">

    <div class="edit-panel">
        <div class="edit-panel-hd">
            User Details
            <a href="admin.php" class="back-link">← Back to Admin</a>
        </div>
        <div class="edit-panel-body">

            <?php if ($success): ?>
            <div class="success-msg">User updated successfully!</div>
            <?php endif; ?>

            <form method="POST" action="admin_edit_user.php?id=<?= $userId ?>">
                <input type="hidden" name="update_user" value="1">

                <div class="form-row">
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="full_name"
                               value="<?= htmlspecialchars($user['full_name']) ?>"
                               class="<?= isset($errors['full_name']) ? 'input-error' : '' ?>">
                        <?php if (isset($errors['full_name'])): ?>
                        <div class="field-error"><?= $errors['full_name'] ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label>Email Address *</label>
                        <input type="email" name="email"
                               value="<?= htmlspecialchars($user['email']) ?>"
                               class="<?= isset($errors['email']) ? 'input-error' : '' ?>">
                        <?php if (isset($errors['email'])): ?>
                        <div class="field-error"><?= $errors['email'] ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" name="phone"
                               value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Role</label>
                        <select name="role">
                            <option value="user"  <?= $user['role'] === 'user'  ? 'selected' : '' ?>>User</option>
                            <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Delivery Address</label>
                    <textarea name="address"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label>Reward Points</label>
                    <input type="number" name="reward_points" min="0"
                           value="<?= (int)$user['reward_points'] ?>">
                </div>

                <span class="section-divider">Reset Password (leave blank to keep unchanged)</span>

                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="new_password" placeholder="Min 8 characters"
                           class="<?= isset($errors['new_password']) ? 'input-error' : '' ?>">
                    <?php if (isset($errors['new_password'])): ?>
                    <div class="field-error"><?= $errors['new_password'] ?></div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="save-btn">Save Changes</button>
            </form>

        </div>
    </div>

</div>

<?php include 'footer.php'; ?>
