<?php
/*
 * Mess profile registration.
 */

require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to(BASE_URL . 'modules/auth/register.php');
}

if (!verify_csrf_token()) {
    set_flash_message('danger', 'Your session expired. Please try again.');
    redirect_to(BASE_URL . 'modules/auth/register.php');
}

$mess_name = trim((string) ($_POST['mess_name'] ?? ''));
$username = trim((string) ($_POST['mess_username'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$address = trim((string) ($_POST['address'] ?? ''));
$password = (string) ($_POST['password'] ?? '');
$confirm = (string) ($_POST['confirm_password'] ?? '');

$_SESSION['old_input'] = [
    'mess_name' => $mess_name,
    'mess_username' => $username,
    'email' => $email,
    'address' => $address,
];

$errors = [];

if (strlen($mess_name) < 3) {
    $errors[] = 'Mess name must be at least 3 characters.';
}

if (!preg_match('/^[a-zA-Z0-9_]{4,30}$/', $username)) {
    $errors[] = 'Username must be 4-30 characters and contain only letters, numbers, and underscores.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}

if (strlen($address) < 5) {
    $errors[] = 'Address must be at least 5 characters.';
}

if (strlen($password) < 8) {
    $errors[] = 'Password must be at least 8 characters.';
}

if ($password !== $confirm) {
    $errors[] = 'Passwords do not match.';
}

if (!empty($errors)) {
    set_flash_message('danger', implode(' ', $errors));
    redirect_to(BASE_URL . 'modules/auth/register.php');
}

$check_user = $conn->prepare('SELECT id FROM mess_profiles WHERE mess_username = ? LIMIT 1');
$check_user->bind_param('s', $username);
$check_user->execute();

if ($check_user->get_result()->num_rows > 0) {
    set_flash_message('danger', 'This username is already taken. Try another.');
    redirect_to(BASE_URL . 'modules/auth/register.php');
}

$check_email = $conn->prepare('SELECT id FROM mess_profiles WHERE email = ? LIMIT 1');
$check_email->bind_param('s', $email);
$check_email->execute();

if ($check_email->get_result()->num_rows > 0) {
    set_flash_message('danger', 'This email is already registered.');
    redirect_to(BASE_URL . 'modules/auth/register.php');
}

$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare(
    'INSERT INTO mess_profiles (mess_name, mess_username, email, mess_address, mess_password)
     VALUES (?, ?, ?, ?, ?)'
);
$stmt->bind_param('sssss', $mess_name, $username, $email, $address, $hashed_password);
$stmt->execute();

unset($_SESSION['old_input']);
session_regenerate_id(true);

$_SESSION['mess_id'] = (int) $conn->insert_id;
$_SESSION['mess_name'] = $mess_name;
$_SESSION['mess_username'] = $username;
$_SESSION['mess_logged_in'] = true;

set_flash_message('success', 'Profile created. Now add your members.');
redirect_to(BASE_URL . 'modules/members/add_members.php');
