<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Lax');
ini_set('session.use_strict_mode', 1);
session_start();

// Base path
define('BASE_PATH', __DIR__ . '/../');

// Load .env file
function env($key, $default = null) {
    static $vars = null;
    if ($vars === null) {
        $vars = [];
        $envFile = BASE_PATH . '.env';
        if (file_exists($envFile)) {
            $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (str_starts_with(trim($line), '#')) continue;
                $parts = explode('=', $line, 2);
                if (count($parts) === 2) {
                    $vars[trim($parts[0])] = trim($parts[1]);
                }
            }
        }
    }
    return $vars[$key] ?? $default;
}

// Environment
define('APP_ENV', env('APP_ENV', 'production'));

// Base Configuration
define('BASE_URL', env('BASE_URL', 'http://localhost/perizinan-kominfo/'));

// Upload Configuration
define('UPLOAD_DIR', BASE_PATH . 'uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx']);

// Security Configuration
define('ENCRYPTION_KEY', env('ENCRYPTION_KEY', ''));
define('HASH_ALGO', 'sha256');

// Application Configuration
define('APP_NAME', 'Sistem Pemeriksaan Kelengkapan Dokumen Perizinan');
define('APP_SHORT_NAME', 'SPKDP Kominfo');
define('APP_VERSION', '2.0.0');
define('INSTITUTION', 'Dinas Kominfo Kota Tomohon');

// Timezone
date_default_timezone_set('Asia/Makassar');

// Error Reporting - berdasarkan environment
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
}

// Create upload directory if not exists
if (!file_exists(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

// Autoload helper functions
require_once BASE_PATH . 'helpers/functions.php';
require_once BASE_PATH . 'config/database.php';
