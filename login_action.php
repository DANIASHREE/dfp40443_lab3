
<?php

require_once __DIR__ . '/session_guard.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$email = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';

$users = load_users();

$user = $users[$email] ?? null;

if ($user === null) {
    header('Location: login.php?error=invalid');
    exit;
}

if (!password_verify($password, $user['password_hash'])) {
    header('Location: login.php?error=invalid');
    exit;
}

session_regenerate_id(true);

$_SESSION['authenticated'] = true;
$_SESSION['name'] = $user['name'];
$_SESSION['last_activity'] = time();

header('Location: dashboard.php');
exit;
