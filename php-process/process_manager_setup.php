<?php
/*
 * Manager profile activation.
 */

require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'init.php';

require_mess_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to(BASE_URL . 'modules/auth/manager/setup_manager.php');
}

if (!verify_csrf_token()) {
    set_flash_message('danger', 'Your session expired. Please try again.');
    redirect_to(BASE_URL . 'modules/auth/manager/setup_manager.php');
}

$mess_id = (int) $_SESSION['mess_id'];
$member_id = (int) ($_POST['member_id'] ?? 0);
$email = trim((string) ($_POST['email'] ?? ''));
$primary_phone = trim((string) ($_POST['primary_phone'] ?? ''));
$alt_phone = trim((string) ($_POST['alt_phone'] ?? ''));
$password = (string) ($_POST['password'] ?? '');
$confirm = (string) ($_POST['confirm_password'] ?? '');
$errors = [];

$member_check = $conn->prepare("SELECT id FROM members WHERE id = ? AND mess_id = ? AND role = 'manager' LIMIT 1");
$member_check->bind_param('ii', $member_id, $mess_id);
$member_check->execute();

if ($member_check->get_result()->num_rows !== 1) {
    $errors[] = 'Invalid manager member selected.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Invalid email format.';
}

if (!preg_match('/^[0-9+\-\s]{7,20}$/', $primary_phone)) {
    $errors[] = 'Primary phone number is invalid.';
}

if ($alt_phone !== '' && !preg_match('/^[0-9+\-\s]{7,20}$/', $alt_phone)) {
    $errors[] = 'Emergency phone number is invalid.';
}

if (strlen($password) < 8) {
    $errors[] = 'Password must be at least 8 characters.';
}

if ($password !== $confirm) {
    $errors[] = 'Passwords do not match.';
}

$check = $conn->prepare('SELECT id FROM managers WHERE email = ? LIMIT 1');
$check->bind_param('s', $email);
$check->execute();
if ($check->get_result()->num_rows > 0) {
    $errors[] = 'This email is already registered as a manager.';
}

$check = $conn->prepare('SELECT id FROM managers WHERE primary_phone = ? LIMIT 1');
$check->bind_param('s', $primary_phone);
$check->execute();
if ($check->get_result()->num_rows > 0) {
    $errors[] = 'This phone number is already registered as a manager.';
}

if (!empty($errors)) {
    set_flash_message('danger', implode(' ', $errors));
    redirect_to(BASE_URL . 'modules/auth/manager/setup_manager.php');
}

$conn->begin_transaction();

try {
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare(
        'INSERT INTO managers (mess_id, member_id, email, primary_phone, password, alt_phone)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->bind_param('iissss', $mess_id, $member_id, $email, $primary_phone, $hashed_password, $alt_phone);
    $stmt->execute();

    $update_member = $conn->prepare('UPDATE members SET email = ?, phone_no = ? WHERE id = ? AND mess_id = ?');
    $update_member->bind_param('ssii', $email, $primary_phone, $member_id, $mess_id);
    $update_member->execute();

    $conn->commit();
    set_flash_message('success', 'Manager account created successfully.');
    redirect_to(BASE_URL . 'modules/dashboard/index.php');
} catch (Throwable $e) {
    $conn->rollback();
    error_log('Manager setup failed: ' . $e->getMessage());
    set_flash_message('danger', 'Manager account could not be created. Please try again.');
    redirect_to(BASE_URL . 'modules/auth/manager/setup_manager.php');
}
