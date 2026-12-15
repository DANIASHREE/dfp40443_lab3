
<?php

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/session_guard.php';

// Redirect if already logged in
if (($_SESSION['authenticated'] ?? false) === true) {
    header('Location: dashboard.php');
    exit;
}

$messages = [
    'invalid' => 'Invalid email or password.',
    'login' => 'Please log in first.',
    'timeout' => 'Your session has expired. Please log in again.',
    'system' => 'System error. Please try again.'
];

$error = $_GET['error'] ?? '';

$title = 'Login';

require_once __DIR__ . '/header.php';
?>

<div class="card shadow-sm">
    <div class="card-body p-4">

        <h2 class="text-center mb-4">
            User Login
        </h2>

        <?php
        if (isset($messages[$error])) {
            echo alert($messages[$error], 'danger');
        }
        ?>

        <form method="POST" action="login_action.php">

            <div class="mb-3">

                <label for="email" class="form-label">
                    Email Address
                </label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-control"
                    placeholder="Enter your email"
                    required
                >

            </div>

            <div class="mb-3">

                <label for="password" class="form-label">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control"
                    placeholder="Enter your password"
                    required
                >

            </div>

            <button type="submit"
                class="btn btn-primary w-100">
                Login
            </button>

        </form>

    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
