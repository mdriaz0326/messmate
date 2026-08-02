<?php
/*
 * Manager login processing.
 */

require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'init.php';

require_mess_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to(BASE_URL . 'modules/auth/manager/login.php');
}

if (!verify_csrf_token()) {
    set_flash_message('danger', 'Your session expired. Please try again.');
    redirect_to(BASE_URL . 'modules/auth/manager/login.php');
}

$email = trim((string) ($_POST['email'] ?? ''));
$password = (string) ($_POST['password'] ?? '');
$mess_id = (int) $_SESSION['mess_id'];

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
    set_flash_message('danger', 'Invalid manager login details.');
    redirect_to(BASE_URL . 'modules/auth/manager/login.php');
}

$sql = "SELECT mgr.*, m.name AS manager_name, m.role
        FROM managers mgr
        JOIN members m ON mgr.member_id = m.id
        WHERE mgr.email = ? AND mgr.mess_id = ? AND mgr.status = 'active'
        LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param('si', $email, $mess_id);
$stmt->execute();
$manager_data = $stmt->get_result()->fetch_assoc();

if (!$manager_data || !password_verify($password, $manager_data['password'])) {
    set_flash_message('danger', 'Invalid manager login details.');
    redirect_to(BASE_URL . 'modules/auth/manager/login.php');
}

session_regenerate_id(true);

$_SESSION['manager_id'] = (int) $manager_data['id'];
$_SESSION['manager_member_id'] = (int) $manager_data['member_id'];
$_SESSION['manager_name'] = $manager_data['manager_name'];
$_SESSION['manager_email'] = $manager_data['email'];
$_SESSION['manager_role'] = $manager_data['role'];
$_SESSION['manager_logged_in'] = true;

set_flash_message('success', 'Manager login successful. Welcome ' . $manager_data['manager_name'] . '.');
redirect_to(BASE_URL . 'modules/dashboard/index.php');
