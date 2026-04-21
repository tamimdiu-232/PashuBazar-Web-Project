<?php
// pages/logout.php — Destroys session and redirects to home
require_once '../includes/config.php';
$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
}
session_destroy();
redirect(SITE_URL . '/pages/login.php?msg=logged_out');
?>
