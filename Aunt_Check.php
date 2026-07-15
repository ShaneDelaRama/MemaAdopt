<?php
require_once 'DB_Setup.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

//iiff not logged in via session, but has a remember-me cookie
if (!isset($_SESSION['username']) && isset($_COOKIE['remember_me_token'])) {
    $token = $_COOKIE['remember_me_token'];

    $stmt = $db->prepare('SELECT username FROM logininfo WHERE remember_token = :token');
    $stmt->bindValue(':token', $token, SQLITE3_TEXT);
    $result = $stmt->execute();
    $user = $result->fetchArray(SQLITE3_ASSOC);

    if ($user) {
        $_SESSION['username'] = $user['username'];
    } else {
        //token was invalid/expired, clear the cookie
        setcookie('remember_me_token', '', time() - 3600, "/");
    }
}
?>