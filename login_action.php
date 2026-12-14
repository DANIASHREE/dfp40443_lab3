<?php
require_once __DIR__ . '/session_guard.php';
require_once __DIR__ . '/helpers.php';

use function Dfp40443\load_users;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$password = $_POST['password'] ?? '';

if (!$email || $password === '') {
    header('Location: login.php?error=invalid');
    exit;
}

try {
    $users = load_users();
} catch (\Throwable $e) {
    error_log($e->getMessage());
    header('Location: login.php?error=system');
    exit;
}

$user = $users[$email] ?? null;

if (!$user || !password_verify($password, $user['password_hash'])) {
    header('Location: login.php?error=invalid');
    exit;
}

// Regenerate session ID after successful login
session_regenerate_id(true);

// Save login information
$_SESSION['authenticated'] = true;
$_SESSION['name'] = $user['name'];
$_SESSION['last_activity'] = time();

// Go to dashboard
header('Location: dashboard.php');
exit;

