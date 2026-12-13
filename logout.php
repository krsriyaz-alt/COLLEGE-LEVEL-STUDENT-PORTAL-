<?php
// portal-build: 2026-12-03-a

// Ends the login on the server, so pressing Logout really logs you out (and a refresh does not log you back in).
session_start();
$_SESSION = array();
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();
echo 'Success';
?>
