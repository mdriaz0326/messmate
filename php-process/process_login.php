<?php
/*
 * Mess profile authentication.
 */

require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to(BASE_URL . 'modules/auth/login.php');
}

if (!verify_csrf_token()) {
    set_flash_message('danger', 'Your session expired. Please try again.');
    redirect_to(BASE_URL . 'modules/auth/login.php');
}

$login_identity = trim((string) ($_POST['login_identity'] ?? ''));
$password = (string) ($_POST['password'] ?? '');

if ($login_identity === '' || $password === '') {
    set_flash_message('danger', 'Please enter your username/email and password.');
    redirect_to(BASE_URL . 'modules/auth/login.php');
}

$stmt = $conn->prepare(
    'SELECT id, mess_name, mess_username, email, mess_password
     FROM mess_profiles
     WHERE mess_username = ? OR email = ?
     LIMIT 1'
);
$stmt->bind_param('ss', $login_identity, $login_identity);
$stmt->execute();
$mess = $stmt->get_result()->fetch_assoc();

if (!$mess || !password_verify($password, $mess['mess_password'])) {
    set_flash_message('danger', 'Invalid login details. Please try again.');
    redirect_to(BASE_URL . 'modules/auth/login.php');
}

session_regenerate_id(true);

$_SESSION['mess_id'] = (int) $mess['id'];
$_SESSION['mess_name'] = $mess['mess_name'];
$_SESSION['mess_username'] = $mess['mess_username'];
$_SESSION['mess_logged_in'] = true;

set_flash_message('success', 'Welcome back to ' . $mess['mess_name'] . '!');
redirect_to(BASE_URL . 'modules/dashboard/index.php');
