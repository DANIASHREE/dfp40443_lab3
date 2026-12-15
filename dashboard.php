
<?php

require_once __DIR__ . '/session_guard.php';
require_once __DIR__ . '/helpers.php';

// Protect dashboard
require_login();

// Read previous visit cookie
$last_visit = $_COOKIE['last_visit'] ?? '';

// Save current visit
setcookie('last_visit', date('d/m/Y H:i'), [
    'expires' => time() + (60 * 60 * 24 * 30),
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);

$title = 'Dashboard';

require_once __DIR__ . '/header.php';
?>

<div class="card shadow-sm">

    <div class="card-body p-4">

        <h2 class="mb-3">
            Dashboard
        </h2>

        <div class="alert alert-success">
            Welcome,
            <strong><?= e($_SESSION['name']) ?></strong>!
        </div>

        <p>
            Last Visit:
            <?= $last_visit !== ''
                ? e($last_visit)
                : 'First Visit' ?>
        </p>

        <p>
            Session Timeout: 900 seconds
        </p>

        <a href="logout.php"
           class="btn btn-danger w-100">
            Logout
        </a>

    </div>

</div>

<?php require_once __DIR__ . '/footer.php'; ?>
