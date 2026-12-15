
<?php

/**
 * Escape text safely for HTML output.
 */
function e(?string $text): string
{
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Display Bootstrap alert message.
 */
function alert(string $message, string $type = 'danger'): string
{
    $allowedTypes = ['success', 'danger', 'warning', 'info'];

    if (!in_array($type, $allowedTypes, true)) {
        $type = 'danger';
    }

    return '<div class="alert alert-' . $type .
        ' alert-dismissible fade show" role="alert">' .
        e($message) .
        '<button type="button" class="btn-close" ' .
        'data-bs-dismiss="alert" aria-label="Close"></button>' .
        '</div>';
}

/**
 * Load users from users.php.
 */
function load_users(): array
{
    $file = __DIR__ . '/users.php';

    if (!file_exists($file)) {
        throw new RuntimeException('Users file not found.');
    }

    $users = require $file;

    if (!is_array($users)) {
        throw new RuntimeException('Invalid users data.');
    }

    return $users;
}
