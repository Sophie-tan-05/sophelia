<?php
/**
 * File        : logout.php
 * Description : Handles user logout. Clears all session data and destroys
 *               the session, then redirects the user to the login page.
 *               This page has no HTML output — it only performs a redirect.
 * Author      : Tan Wei Ting (23094709)
 * Subject     : WEB2202 WEB PROGRAMMING
 * Date        : February 2026
 */

// Resume the existing session so we can access and destroy it
session_start();

// Remove all variables stored in the session
session_unset();

// Completely destroy the session on the server
session_destroy();

// Redirect the user back to the login page after logging out
header('Location: login.php');
exit;
