<?php
/**
 * CaptSri - Database Configuration
 * Maritime Advisory & Arbitration Services
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Change to your DB user
define('DB_PASS', '');           // Change to your DB password
define('DB_NAME', 'captsri_db');
define('DB_PORT', 3306);

// Site Configuration
define('SITE_NAME', 'Capt Sri');
define('SITE_TAGLINE', 'Your Arbitration Edge');
if (!defined('SITE_URL')) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
        || (($_SERVER['SERVER_PORT'] ?? 80) == 443);
    $scheme  = $isHttps ? 'https' : 'http';
    $host    = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $docRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
    $appRoot = realpath(__DIR__ . '/..');
    $basePath = '';
    if ($docRoot && $appRoot) {
        $docNorm = str_replace('\\', '/', $docRoot);
        $appNorm = str_replace('\\', '/', $appRoot);
        if (strpos($appNorm, $docNorm) === 0) {
            $basePath = rtrim(substr($appNorm, strlen($docNorm)), '/');
        }
    }
    define('SITE_URL', $scheme . '://' . $host . $basePath);
}
define('SITE_EMAIL', 'info@captsri.com');

// Security
define('SECRET_KEY', 'CaptSri_S3cr3t_K3y_2024!@#$');
define('SESSION_LIFETIME', 3600); // 1 hour

// Upload config
define('UPLOAD_DIR', __DIR__ . '/../uploads/blog/');
define('UPLOAD_URL', SITE_URL . '/uploads/blog/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB

function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die(json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]));
        }
    }
    return $pdo;
}
