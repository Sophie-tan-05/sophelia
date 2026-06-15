<?php
/**
 * File        : register.php
 * Description : New user registration page. Displays a registration form and
 *               handles form submission with full server-side validation.
 *               On success, stores the new user in the database with a
 *               securely hashed password using PHP's password_hash() function.
 * Author      : Tan Wei Ting (23094709)
 * Subject     : WEB2202 WEB PROGRAMMING
 * Date        : February 2026
 */

// Start session so we can check if the user is already logged in
session_start();

// Load database connection and session helper functions
require_once 'db.php';
require_once 'session_check.php';
require_once 'mailer.php';
require_once 'notif.php';

// If the user is already logged in, no need to register again — redirect them
if (isLoggedIn()) { header('Location: dashboard.php'); exit; }

// Set the browser tab title
$pageTitle = "Register";

// Initialize form field values (used to re-fill the form if validation fails)
$fields = ['full_name' => '', 'email' => '', 'phone' => '', 'address' => ''];

// Array to hold any validation error messages
$errors = [];

// Flag that becomes true when registration is successful
$success = false;

// =====================================================
// SECTION: Form Submission and Validation (POST)
// =====================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // --- Validate: Full Name ---
    $fields['full_name'] = trim($_POST['full_name'] ?? '');
    if ($fields['full_name'] === '') {
        $errors['full_name'] = 'Full name is required.';
    } elseif (strlen($fields['full_name']) < 2) {
        $errors['full_name'] = 'Name must be at least 2 characters.';
    }

    // --- Validate: Email Address ---
    $fields['email'] = trim($_POST['email'] ?? '');
    if ($fields['email'] === '') {
        $errors['email'] = 'Email address is required.';
    } elseif (!filter_var($fields['email'], FILTER_VALIDATE_EMAIL)) {
        // Use PHP's built-in filter to check email format
        $errors['email'] = 'Please enter a valid email address.';
    } else {
        // Check the database to make sure this email is not already registered
        $stmt = getDB()->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$fields['email']]);
        if ($stmt->fetch()) $errors['email'] = 'This email is already registered.';
    }

    // --- Validate: Phone Number ---
    $fields['phone'] = trim($_POST['phone'] ?? '');
    if ($fields['phone'] === '') {
        $errors['phone'] = 'Contact number is required.';
    }

    // --- Validate: Delivery Address ---
    $fields['address'] = trim($_POST['address'] ?? '');
    if ($fields['address'] === '') $errors['address'] = 'Delivery address is required.';

    // --- Validate: Password and Confirm Password ---
    $password  = $_POST['password']  ?? '';
    $password2 = $_POST['password2'] ?? '';

    if (strlen($password) < 8) {
        $errors['password'] = 'Password must be at least 8 characters.';
    } elseif ($password !== $password2) {
        $errors['password2'] = 'Passwords do not match.';
    }

    // =====================================================
    // SECTION: Insert New User into Database
    // Only runs if all validation checks passed (no errors)
    // =====================================================

    if (empty($errors)) {
        // Hash the password securely before storing it in the database
        // password_hash() uses bcrypt by default (PASSWORD_DEFAULT)
        $hash = password_hash($password, PASSWORD_DEFAULT);

        // Insert the new user record into the users table
        $stmt = getDB()->prepare(
            "INSERT INTO users (full_name, email, password, phone, address) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([$fields['full_name'], $fields['email'], $hash, $fields['phone'], $fields['address']]);

        // Get the new user's ID for notifications
        $newUserId = getDB()->lastInsertId();

        // Send a welcome email to the new user
        sendWelcomeEmail($fields['email'], $fields['full_name']);

        // Create a welcome notification in the database
        addNotification(
            (int) $newUserId,
            'welcome',
            'Welcome to Sophielia Aura, ' . $fields['full_name'] . '! Your account has been created. Start shopping and earn reward points on every order.'
        );

        // Set success flag to show the confirmation message instead of the form
        $success = true;
    }
}
?>
<?php include 'header.php'; ?>

<style>
.auth-section {
    min-height: 80vh;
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
    max-width: 520px;
}
.auth-logo {
    text-align: center;
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem;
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
.form-group input,
.form-group textarea {
    width: 100%;
    padding: 12px 14px;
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
.form-group input:focus,
.form-group textarea:focus { border-color: var(--dusty-rose); background: #fff; }
.form-group textarea { resize: vertical; min-height: 70px; }
.field-error {
    font-size: 0.72rem;
    color: var(--deep-rose);
    margin-top: 5px;
    letter-spacing: 0.03em;
}
.input-error { border-color: var(--dusty-rose) !important; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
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
    margin-top: 10px;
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
.success-box {
    text-align: center;
    padding: 10px 0;
}
.success-icon {
    width: 60px; height: 60px;
    background: var(--petal);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 20px;
}
.success-box h2 {
    font-family: 'Playfair Display', serif;
    font-size: 1.4rem;
    color: var(--text-dark);
    font-weight: 400;
    margin-bottom: 10px;
}
.success-box p {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1rem;
    color: var(--text-mid);
    margin-bottom: 24px;
}
.password-hint {
    font-size: 0.68rem;
    color: var(--text-light);
    margin-top: 4px;
    letter-spacing: 0.03em;
}
@media (max-width: 580px) {
    .auth-card { padding: 32px 22px 36px; }
    .form-row { grid-template-columns: 1fr; }
}
</style>

<section class="auth-section">
    <div class="auth-card">
        <div class="auth-logo">Sophielia</div>
        <div class="auth-subtitle">Create your account</div>

        <?php if ($success): ?>
        <div class="success-box">
            <div class="success-icon">
                <svg width="26" height="26" fill="none" stroke="#b8607a" stroke-width="2" viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg>
            </div>
            <h2>Welcome to Sophielia!</h2>
            <p>Your account has been created. You can now log in and start shopping.</p>
            <a href="login.php" class="btn-primary" style="text-decoration:none;">Sign In Now</a>
        </div>
        <?php else: ?>

        <div class="auth-title">Create Your Account</div>

        <form method="POST" action="register.php" novalidate>

            <div class="form-row">
                <div class="form-group">
                    <label for="full_name">Full Name *</label>
                    <input type="text" id="full_name" name="full_name"
                           value="<?= htmlspecialchars($fields['full_name']) ?>"
                           placeholder="Sophie Aura"
                           class="<?= isset($errors['full_name']) ? 'input-error' : '' ?>">
                    <?php if (isset($errors['full_name'])): ?>
                    <div class="field-error"><?= $errors['full_name'] ?></div>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label for="phone">Contact Number *</label>
                    <input type="tel" id="phone" name="phone"
                           value="<?= htmlspecialchars($fields['phone']) ?>"
                           placeholder="+60 12-345 6789"
                           class="<?= isset($errors['phone']) ? 'input-error' : '' ?>">
                    <?php if (isset($errors['phone'])): ?>
                    <div class="field-error"><?= $errors['phone'] ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email"
                       value="<?= htmlspecialchars($fields['email']) ?>"
                       placeholder="sophie@example.com"
                       class="<?= isset($errors['email']) ? 'input-error' : '' ?>">
                <?php if (isset($errors['email'])): ?>
                <div class="field-error"><?= $errors['email'] ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="address">Delivery Address *</label>
                <textarea id="address" name="address"
                          placeholder="Your full delivery address"
                          class="<?= isset($errors['address']) ? 'input-error' : '' ?>"><?= htmlspecialchars($fields['address']) ?></textarea>
                <?php if (isset($errors['address'])): ?>
                <div class="field-error"><?= $errors['address'] ?></div>
                <?php endif; ?>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="password">Password *</label>
                    <input type="password" id="password" name="password"
                           placeholder="Min 8 chars"
                           class="<?= isset($errors['password']) ? 'input-error' : '' ?>">
                    <?php if (isset($errors['password'])): ?>
                    <div class="field-error"><?= $errors['password'] ?></div>
                    <?php else: ?>
                    <div class="password-hint">Minimum 8 characters</div>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label for="password2">Confirm Password *</label>
                    <input type="password" id="password2" name="password2"
                           placeholder="Repeat password"
                           class="<?= isset($errors['password2']) ? 'input-error' : '' ?>">
                    <?php if (isset($errors['password2'])): ?>
                    <div class="field-error"><?= $errors['password2'] ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <button type="submit" class="submit-btn">Create My Account</button>
        </form>

        <div class="auth-footer">
            Already have an account? <a href="login.php">Sign in</a>
        </div>

        <?php endif; ?>
    </div>
</section>

<?php include 'footer.php'; ?>
