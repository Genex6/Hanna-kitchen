<?php
// Database configuration (if needed later)
define('DB_HOST', 'localhost');
define('DB_NAME', 'hannas_kitchen');
define('DB_USER', 'root');
define('DB_PASS', '');

// WhatsApp configuration
define('WHATSAPP_NUMBER', '1234567890'); // Replace with actual number

// Site configuration
define('SITE_NAME', 'Hanna\'s Kitchen');
define('SITE_URL', 'http://localhost/hannas-kitchen');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>