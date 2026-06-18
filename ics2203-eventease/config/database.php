<?php
/**
 * Database connection configuration for EventEase.
 * Enhanced with active debugging diagnostics.
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'eventease'); // Ensure this matches your phpMyAdmin database name!
define('DB_USER', 'root');      // Default XAMPP username
define('DB_PASS', '');          // Default XAMPP password is empty
define('DB_CHARSET', 'utf8mb4');

function getDBConnection(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // If it's an API request call, return a clean JSON payload
            if (str_contains($_SERVER['REQUEST_URI'] ?? '', '/api/')) {
                http_response_code(500);
                die(json_encode(['success' => false, 'message' => 'Database connection failed.']));
            }
            
            // Detailed diagnostic output for frontend debugging
            die('<h1>💻 Database Connection Diagnostics</h1>' .
                '<p><strong>Error Message:</strong> ' . htmlspecialchars($e->getMessage()) . '</p>' .
                '<hr>' .
                '<h3>🛠️ How to fix this right now:</h3>' .
                '<ol>' .
                '<li>Open <strong>XAMPP Control Panel</strong> and verify that the <strong>MySQL</strong> module is running (turned green).</li>' .
                '<li>Go to <a href="http://localhost/phpmyadmin/" target="_blank">localhost/phpmyadmin/</a> in your browser.</li>' .
                '<li>Click <strong>New</strong> on the left panel, type <code>' . DB_NAME . '</code> as the database name, and click <strong>Create</strong>.</li>' .
                '<li>Import your <code>database/schema.sql</code> file into that new database.</li>' .
                '</ol>');
        }
    }

    return $pdo;
}