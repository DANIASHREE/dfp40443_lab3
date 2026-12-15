
<?php

require_once __DIR__ . '/session_guard.php';

// Destroy session
end_session();

// Return to login page
header('Location: login.php');
exit;
