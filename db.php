<?php
/**
 * File        : db.php
 * Description : Database connection file. Uses PHP PDO (PHP Data Objects) to
 *               connect to the MySQL database. A singleton pattern is used so
 *               that only one database connection is created per page request.
 * Author      : Tan Wei Ting (23094709)
 * Subject     : WEB2202 WEB PROGRAMMING
 * Date        : February 2026
 */

// =====================================================
// SECTION: Database Configuration Constants
// These values are used to connect to the MySQL server.
// =====================================================

// The IP address of the MySQL server (127.0.0.1 = local machine)
define('DB_HOST', '127.0.0.1');

// The name of the database we created for this project
define('DB_NAME', 'sophielia_shop');

// Database username (default XAMPP username is 'root')
define('DB_USER', 'root');

// Database password (empty by default in XAMPP)
define('DB_PASS', '');

// =====================================================
// SECTION: Database Connection Function
// =====================================================

// Returns a PDO database connection (creates it once and reuses it)
function getDB() {
    static $pdo = null;

    if ($pdo === null) {
        try {
            $pdo = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER, DB_PASS,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        } catch (PDOException $e) {
            die('<p style="font-family:sans-serif;color:#b8607a;padding:30px;">
                 <strong>Database Error:</strong> ' . htmlspecialchars($e->getMessage()) . '<br><br>
                 Please <a href="setup.php">run setup.php</a> first to initialise the database.
                 </p>');
        }
    }

    return $pdo;
}
