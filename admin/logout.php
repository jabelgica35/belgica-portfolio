<?php
session_start();
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();

// Start a fresh session only to carry the flash message
session_start();
$_SESSION['flash'] = ['type' => 'success', 'message' => 'You have been logged out.'];
header('Location: login.php');
exit;
