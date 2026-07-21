<?php
require_once 'DB_Setup.php';
session_start();

if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];

    // Clear the remember me token in the database
    $stmt = $db->prepare('UPDATE logininfo SET remember_token = NULL WHERE username = :username');
    $stmt->bindValue(':username', $username, SQLITE3_TEXT);
    $stmt->execute();
}

// Unset & destroy session variables
$_SESSION = array();
session_destroy();

// Expire the browser remember-me cookie
if (isset($_COOKIE['remember_me_token'])) {
    setcookie('remember_me_token', '', time() - 3600, "/");
}

// Redirect back to your custom login template
header("Location: loginMain.php");
exit();
?>