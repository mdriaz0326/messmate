<?php
/*
 * Universal initialization file.
 */

require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'config.php';

error_reporting(E_ALL);
ini_set('display_errors', APP_ENV === 'development' ? '1' : '0');
ini_set('display_startup_errors', APP_ENV === 'development' ? '1' : '0');
ini_set('log_errors', '1');

if (!headers_sent()) {
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
}

if (session_status() === PHP_SESSION_NONE) {
    $secure_cookie = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $secure_cookie,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

require_once CONFIG_PATH . 'db.php';

if (!function_exists('h')) {
    function h($value) {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('redirect_to')) {
    function redirect_to($url) {
        header('Location: ' . $url);
        exit();
    }
}

if (!function_exists('set_flash_message')) {
    function set_flash_message($type, $text) {
        $allowed_types = ['success', 'danger', 'info', 'warning'];
        $type = strtolower((string) $type);

        $_SESSION['flash_message'] = [
            'type' => in_array($type, $allowed_types, true) ? $type : 'info',
            'text' => (string) $text,
        ];
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field() {
        return '<input type="hidden" name="csrf_token" value="' . h(csrf_token()) . '">';
    }
}

if (!function_exists('verify_csrf_token')) {
    function verify_csrf_token() {
        $token = $_POST['csrf_token'] ?? '';
        return is_string($token) && isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
}

if (!function_exists('require_mess_login')) {
    function require_mess_login() {
        if (empty($_SESSION['mess_logged_in']) || $_SESSION['mess_logged_in'] !== true) {
            set_flash_message('danger', 'Please login to continue.');
            redirect_to(BASE_URL . 'modules/auth/login.php');
        }
    }
}
