<?php
/*
 * Store mess members.
 */

require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'init.php';

require_mess_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['members']) || !is_array($_POST['members'])) {
    redirect_to(BASE_URL . 'modules/members/add_members.php');
}

if (!verify_csrf_token()) {
    set_flash_message('danger', 'Your session expired. Please try again.');
    redirect_to(BASE_URL . 'modules/members/add_members.php');
}

$mess_id = (int) $_SESSION['mess_id'];
$members_data = $_POST['members'];
$allowed_roles = ['member', 'manager', 'co-manager'];
$errors = [];
$manager_count = 0;
$clean_members = [];

foreach ($members_data as $index => $member) {
    if (!is_array($member)) {
        $errors[] = 'Invalid member data submitted.';
        continue;
    }

    $name = trim((string) ($member['name'] ?? ''));
    $role = trim((string) ($member['role'] ?? ''));
    $phone = trim((string) ($member['phone'] ?? ''));

    if (strlen($name) < 3 || strlen($name) > 100) {
        $errors[] = 'Each member name must be between 3 and 100 characters.';
    }

    if (!in_array($role, $allowed_roles, true)) {
        $errors[] = 'Invalid member role selected.';
    }

    if ($phone !== '' && !preg_match('/^[0-9+\-\s]{7,20}$/', $phone)) {
        $errors[] = 'Phone numbers may contain only digits, spaces, plus, or hyphen.';
    }

    if ($role === 'manager') {
        $manager_count++;
    }

    $clean_members[] = [
        'name' => $name,
        'role' => $role,
        'phone' => $phone,
    ];
}

if ($manager_count !== 1) {
    $errors[] = 'You must assign exactly one Manager.';
}

if (!empty($errors)) {
    set_flash_message('danger', implode(' ', array_unique($errors)));
    redirect_to(BASE_URL . 'modules/members/add_members.php');
}

$conn->begin_transaction();

try {
    $stmt = $conn->prepare(
        'INSERT INTO members (mess_id, name, role, phone_no, edit_token)
         VALUES (?, ?, ?, ?, ?)'
    );

    foreach ($clean_members as $member) {
        $token = bin2hex(random_bytes(16));
        $stmt->bind_param('issss', $mess_id, $member['name'], $member['role'], $member['phone'], $token);
        $stmt->execute();
    }

    $conn->commit();
    set_flash_message('success', 'Members added. Now set a password for your Manager.');
    redirect_to(BASE_URL . 'modules/auth/manager/setup_manager.php');
} catch (Throwable $e) {
    $conn->rollback();
    error_log('Member insert failed: ' . $e->getMessage());
    set_flash_message('danger', 'Members could not be saved. Please try again.');
    redirect_to(BASE_URL . 'modules/members/add_members.php');
}
