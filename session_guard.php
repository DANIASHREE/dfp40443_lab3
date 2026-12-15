
<?php

const TIMEOUT = 900; // 15 minutes

date_default_timezone_set('Asia/Kuala_Lumpur');

// Session cookie settings
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS'])
]);

session_start();

// End session
function end_session(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 3600,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}

// Check login and timeout
function require_login(): void
{
    if (($_SESSION['authenticated'] ?? false) !== true) {
        header('Location: login.php?error=login');
        exit;
    }

    $lastActivity = $_SESSION['last_activity'] ?? 0;

    if (time() - $lastActivity > TIMEOUT) {
        end_session();

        header('Location: login.php?error=timeout');
        exit;
    }

    $_SESSION['last_activity'] = time();
}
