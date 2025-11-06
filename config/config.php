<?php
function loadEnv($filePath) {
    if (!file_exists($filePath) || !is_readable($filePath)) {
        return [];
    }
    
    $realPath = realpath($filePath);
    $rootDir = realpath(__DIR__ . '/..');
    
    if ($realPath === false || strpos($realPath, $rootDir) !== 0) {
        return [];
    }
    
    $env = [];
    $lines = @file($realPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    
    if ($lines === false) {
        return [];
    }
    
    foreach ($lines as $line) {
        $line = trim($line);
        if (empty($line) || strpos($line, '#') === 0) {
            continue;
        }
        
        if (strpos($line, '=') === false) {
            continue;
        }
        
        list($key, $value) = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);
        
        if (empty($key) || !preg_match('/^[A-Z_][A-Z0-9_]*$/', $key)) {
            continue;
        }
        
        $value = trim($value, '"\'');
        $value = preg_replace('/[^\x20-\x7E]/', '', $value);
        
        if (!empty($key)) {
            $env[$key] = $value;
        }
    }
    
    return $env;
}

$envFile = __DIR__ . '/../.env';
$env = loadEnv($envFile);

$appEnv = $env['APP_ENV'] ?? 'production';
$appDebug = isset($env['APP_DEBUG']) && $env['APP_DEBUG'] === 'true';
$is_production = $appEnv === 'production';

if ($is_production || !$appDebug) {
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);
    error_reporting(0);
} else {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
}

define('SITE_NAME', 'Frequency Healing');
define('SITE_VERSION', '1.0.0');

$appUrl = $env['APP_URL'] ?? '';
if (empty($appUrl)) {
    if ($is_production) {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'https://';
        $host = $_SERVER['HTTP_HOST'] ?? 'yourdomain.com';
        $host = preg_replace('/[^a-zA-Z0-9.\-:]/', '', $host);
        $path = dirname($_SERVER['SCRIPT_NAME']);
        $path = preg_replace('/[^a-zA-Z0-9\/\-_]/', '', $path);
        define('BASE_URL', $protocol . $host . ($path !== '/' ? $path : ''));
    } else {
        define('BASE_URL', 'http://localhost/frekans_web');
    }
} else {
    define('BASE_URL', rtrim($appUrl, '/'));
}

$defaultLang = $env['DEFAULT_LANGUAGE'] ?? 'en';
define('DEFAULT_LANGUAGE', $defaultLang);

$dbDirName = $env['DB_DIR'] ?? 'database';
define('DB_DIR', $dbDirName);

$dbPath = $env['DB_PATH'] ?? 'database/frequencies.db';
define('DB_PATH', $dbPath);

$langDirName = $env['LANGUAGE_DIR'] ?? 'languages';
$langDir = realpath(__DIR__ . '/../' . $langDirName);
define('LANGUAGE_DIR', $langDir ? $langDir . DIRECTORY_SEPARATOR : __DIR__ . '/../' . $langDirName . '/');

$audioDirName = $env['AUDIO_DIR'] ?? 'assets/audio';
$audioDir = realpath(__DIR__ . '/../' . $audioDirName);
define('AUDIO_DIR', $audioDir ? $audioDir . DIRECTORY_SEPARATOR : __DIR__ . '/../' . $audioDirName . '/');

$audioMaxDuration = isset($env['AUDIO_MAX_DURATION']) ? (int)$env['AUDIO_MAX_DURATION'] : 180;
define('AUDIO_MAX_DURATION', $audioMaxDuration);

$sessionLifetime = isset($env['SESSION_LIFETIME']) ? (int)$env['SESSION_LIFETIME'] : 3600;
define('SESSION_LIFETIME', $sessionLifetime);

$cookieLifetime = isset($env['COOKIE_LIFETIME']) ? (int)$env['COOKIE_LIFETIME'] : 31536000;
define('COOKIE_LIFETIME', $cookieLifetime);

require_once __DIR__ . '/database.php';
?>



