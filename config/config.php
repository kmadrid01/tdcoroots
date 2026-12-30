<?php
/**
 * Tdcoroots - Global Configuration
 */

// ---- Error reporting (disable display_errors in production) ----
error_reporting(E_ALL);
ini_set('display_errors', 0);

// ---- Environment ----
$requestHost = $_SERVER['HTTP_HOST'] ?? 'localhost';
$normalizedHost = strtolower(preg_replace('/:\d+$/', '', $requestHost));
$isProductionHost = in_array($normalizedHost, ['tdcoroots.com', 'www.tdcoroots.com'], true);

// ---- Database ----
// When DB_* env vars are set (Vercel + TiDB, CI, etc.) they take precedence.
if (getenv('DB_HOST')) {
    define('DB_HOST', getenv('DB_HOST'));
    define('DB_PORT', (int)(getenv('DB_PORT') ?: 4000));
    define('DB_NAME', getenv('DB_NAME') ?: 'tdcoroots');
    define('DB_USER', getenv('DB_USER') ?: '');
    define('DB_PASS', getenv('DB_PASS') ?: '');
    define('DB_SSL', true); // TiDB Serverless requires TLS
} elseif ($isProductionHost) {
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'thunoxmr_tdcoroots');
    define('DB_USER', 'thunoxmr_tdcoroots_admin');
    define('DB_PASS', 'Juniorpeter100%');
    define('DB_SSL', false);
} else {
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'tdcoroots');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_SSL', false);
}

// ---- Session ----
// Serverless platforms (Vercel) share no filesystem between invocations,
// so sessions are stored in the database when env-driven DB creds are used.
if (getenv('DB_HOST')) {
    require_once __DIR__ . '/session.php';
}
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ---- Site ----
define('SITE_NAME', 'Tdcoroots');
define('SITE_TAGLINE', 'Premium Natural Wellness');
$docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? rtrim(str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'])), '/') : '';
$baseDir = rtrim(str_replace('\\', '/', realpath(__DIR__ . '/..')), '/');
$sitePath = ($docRoot && $baseDir && str_starts_with($baseDir, $docRoot)) ? substr($baseDir, strlen($docRoot)) : '';
// SITE_URL must be the public-facing origin. On Vercel, VERCEL_URL is the
// ephemeral per-deployment domain (often protected), so only use it as a
// fallback — an explicit SITE_URL env var or the matched production host wins.
$envSiteUrl = getenv('SITE_URL') ?: '';
if ($isProductionHost) {
    define('SITE_URL', 'https://' . $normalizedHost);
} elseif ($envSiteUrl) {
    define('SITE_URL', rtrim($envSiteUrl, '/'));
} elseif (getenv('VERCEL_URL')) {
    define('SITE_URL', 'https://' . getenv('VERCEL_URL'));
} else {
    define('SITE_URL', (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://') . $requestHost . $sitePath);
}

// Default contact settings (will be overridden by database if available)
$siteEmail = 'tdcoroots@gmail.com';
$siteWhatsapp = '15189510159';
$siteWhatsappDisplay = '+1 (518) 951-0159';
$siteTelegramUsername = 'tdcoroots';
$siteTelegramUrl = 'https://t.me/tdcoroots';
$siteFacebookUrl = '';
$siteInstagramUrl = '';

// Try to load settings from database
try {
    require_once __DIR__ . '/database.php';
    $db = getDB();
    $stmt = $db->query("SELECT setting_key, setting_value FROM site_settings");
    while ($row = $stmt->fetch()) {
        switch ($row['setting_key']) {
            case 'site_email':
                $siteEmail = $row['setting_value'];
                break;
            case 'site_whatsapp':
                $siteWhatsapp = $row['setting_value'];
                break;
            case 'site_whatsapp_display':
                $siteWhatsappDisplay = $row['setting_value'];
                break;
            case 'site_telegram_username':
                $siteTelegramUsername = $row['setting_value'];
                break;
            case 'site_telegram_url':
                $siteTelegramUrl = $row['setting_value'];
                break;
            case 'site_facebook_url':
                $siteFacebookUrl = $row['setting_value'];
                break;
            case 'site_instagram_url':
                $siteInstagramUrl = $row['setting_value'];
                break;
        }
    }
} catch (Exception $e) {
    // Database not available yet, use defaults
}

define('SITE_EMAIL', $siteEmail);
define('SITE_WHATSAPP', $siteWhatsapp);
define('SITE_WHATSAPP_DISPLAY', $siteWhatsappDisplay);
define('SITE_TELEGRAM_USERNAME', $siteTelegramUsername);
define('SITE_TELEGRAM_URL', $siteTelegramUrl);
define('SITE_FACEBOOK_URL', $siteFacebookUrl);
define('SITE_INSTAGRAM_URL', $siteInstagramUrl);
define('DELIVERY_FEE', 30.00);
define('CURRENCY_SYMBOL', '$');

// ---- Uploads ----
define('UPLOAD_DIR', __DIR__ . '/../uploads/products/');
define('UPLOAD_URL', SITE_URL . '/uploads/products/');

// ---- Security ----
define('ADMIN_SESSION_KEY', 'tdcoroots_admin');

// ---- Timezone ----
date_default_timezone_set('UTC');
