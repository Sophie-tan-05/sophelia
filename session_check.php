<?php
/**
 * File        : session_check.php
 * Description : Contains helper functions for session management and access
 *               control. This file is included by pages that require the user
 *               to be logged in or to have administrator privileges.
 *               Also handles automatic session timeout after 30 minutes.
 * Author      : Tan Wei Ting (23094709)
 * Subject     : WEB2202 WEB PROGRAMMING
 * Date        : February 2026
 */

// Session timeout in seconds (30 minutes)
define('SESSION_TIMEOUT', 1800);

// Check if the session has been inactive for too long — if so, log the user out
function checkSessionTimeout() {
    if (!isset($_SESSION['user_id'])) return;

    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > SESSION_TIMEOUT) {
        $next = urlencode($_SERVER['REQUEST_URI'] ?? '');
        session_unset();
        session_destroy();
        session_start();
        header("Location: login.php?timeout=1&next=$next");
        exit;
    }

    // Update the last activity time
    $_SESSION['last_activity'] = time();
}

// Returns true if a user is currently logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Returns true if the logged-in user has the admin role
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// Redirect to login page if no user is logged in
function requireLogin() {
    if (!isLoggedIn()) {
        $next = urlencode($_SERVER['REQUEST_URI'] ?? '');
        header("Location: login.php?next=$next");
        exit;
    }
}

// Redirect to dashboard if the user is not an admin
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: dashboard.php');
        exit;
    }
}
