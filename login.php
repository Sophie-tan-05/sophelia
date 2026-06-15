<?php
/**
 * File        : login.php
 * Description : User login page. Handles both regular user and admin login.
 *               Validates credentials against the database, creates a session
 *               on success, and redirects based on user role.
 *               Also displays a message if the session has expired.
 * Author      : Tan Wei Ting (23094709)
 * Subject     : WEB2202 WEB PROGRAMMING
 * Date        : February 2026
 */

// Start the session so we can store user data after login
session_start();

// Include database connection and session helper functions
require_once 'db.php';
require_once 'session_check.php';

// If the user is already logged in, redirect them away from the login page
if (isLoggedIn()) {
    // Admin users go to the admin panel, regular users go to the dashboard
    header('Location: ' . (isAdmin() ? 'admin.php' : 'dashboard.php'));
    exit;
}

// Set the browser tab title for this page
$pageTitle = "Login";

// Initialize variables for form data and error message
$email   = '';
$error   = '';

// Check if the user was redirected here because their session timed out
$timeout = isset($_GET['timeout']);

// Store the page the user originally wanted to visit (for redirect after login)
$next = $_GET['next'] ?? '';

// =====================================================
// SECTION: Login Form Processing (POST request)
// =====================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get the submitted email and password, removing extra whitespace
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    // Basic validation: both fields must be filled in
    if ($email === '' || $password === '') {
        $error = 'Please enter your email and password.';
    } else {
        // Look up the user in the database by email address
        $stmt = getDB()->prepare("SELECT id, full_name, password, role FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // Check if the user exists AND the password matches the stored hash
        if ($user && password_verify($password, $user['password'])) {

            // Store the user's information in the session
            $_SESSION['user_id']       = $user['id'];
            $_SESSION['user_name']     = $user['full_name'];
            $_SESSION['user_email']    = $email;
            $_SESSION['user_role']     = $user['role'];

            // Record the current time as the start of session activity tracking
            $_SESSION['last_activity'] = time();

            // Redirect: go to the originally requested page, or the default destination
            $dest = $next ? urldecode($next) : ($user['role'] === 'admin' ? 'admin.php' : 'dashboard.php');
            header("Location: $dest");
            exit;
        } else {
            // Password or email was wrong — show a generic error message
            $error = 'Incorrect email or password. Please try again.';
        }
    }
}
?>
<?php include 'header.php'; ?>

<style>
.auth-section {
    min-height: 82vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 60px 20px;
    background: linear-gradient(135deg, #fef1f5 0%, #fce8f0 60%, #f5cede 100%);
}
.auth-card {
    background: var(--cream);
    border: 1px solid var(--rose);
    padding: 48px 44px 52px;
    width: 100%;
    max-width: 440px;
}
.auth-logo {
    text-align: center;
    font-family: 'Playfair Display', serif;
    font-size: 1.6rem;
    font-style: italic;
    color: var(--deep-rose);
    margin-bottom: 6px;
}
.auth-subtitle {
    text-align: center;
    font-family: 'Cormorant Garamond', serif;
    font-size: 1rem;
    color: var(--text-light);
    margin-bottom: 32px;
}
.auth-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.3rem;
    color: var(--text-dark);
    font-weight: 400;
    margin-bottom: 26px;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--rose);
}
.form-group { margin-bottom: 18px; }
.form-group label {
    display: block;
    font-size: 0.68rem;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: var(--text-mid);
    margin-bottom: 7px;
}
.form-group input {
    width: 100%;
    padding: 13px 14px;
    border: 1px solid var(--rose);
    background: var(--main);
    font-family: 'Cormorant Garamond', serif;
    font-size: 1rem;
    color: var(--text-dark);
    outline: none;
    transition: border-color 0.2s;
    border-radius: 0;
    -webkit-appearance: none;
}
.form-group input:focus { border-color: var(--dusty-rose); background: #fff; }
.error-box {
    background: #ffe8ef;
    border-left: 3px solid var(--dusty-rose);
    padding: 12px 16px;
    margin-bottom: 20px;
    font-size: 0.82rem;
    color: var(--deep-rose);
    letter-spacing: 0.02em;
}
.timeout-box {
    background: #fff8e8;
    border-left: 3px solid #f59e0b;
    padding: 12px 16px;
    margin-bottom: 20px;
    font-size: 0.82rem;
    color: #92400e;
}
.submit-btn {
    width: 100%;
    background: var(--deep-rose);
    color: #fff;
    border: none;
    padding: 16px;
    font-family: 'Jost', sans-serif;
    font-size: 0.75rem;
    letter-spacing: 0.22em;
    text-transform: uppercase;
    cursor: pointer;
    margin-top: 8px;
    transition: background 0.3s;
}
.submit-btn:hover { background: var(--dusty-rose); }
.auth-footer {
    text-align: center;
    margin-top: 20px;
    font-family: 'Cormorant Garamond', serif;
    font-size: 0.98rem;
    color: var(--text-mid);
}
.auth-footer a { color: var(--deep-rose); text-decoration: none; border-bottom: 1px solid var(--rose); }
.admin-hint {
    margin-top: 18px;
    padding: 12px 14px;
    background: var(--blush);
    border: 1px solid var(--rose);
    font-size: 0.72rem;
    color: var(--text-mid);
    text-align: center;
    letter-spacing: 0.04em;
}
@media (max-width: 480px) {
    .auth-card { padding: 32px 22px 36px; }
}
</style>

<section class="auth-section">
    <div class="auth-card">
        <div class="auth-logo">Sophielia</div>
        <div class="auth-subtitle">Sign in to your account</div>
        <div class="auth-title">Welcome Back</div>

        <?php if ($timeout): ?>
        <div class="timeout-box">Your session expired after 30 minutes of inactivity. Please sign in again.</div>
        <?php endif; ?>

        <?php if ($error): ?>
        <div class="error-box"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php<?= $next ? '?next='.urlencode($next) : '' ?>">

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email"
                       value="<?= htmlspecialchars($email) ?>"
                       placeholder="jane@example.com" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       placeholder="Your password" required>
            </div>

            <button type="submit" class="submit-btn">Sign In</button>
        </form>

        <div class="auth-footer">
            New here? <a href="register.php">Create an account</a>
        </div>

        <div class="admin-hint">
            Admin: admin@sophielia.com &nbsp;/&nbsp; Admin@123
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
