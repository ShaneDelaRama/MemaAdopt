<?php
require_once 'DB_Setup.php';
session_start();

if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];

    //clear the remember me token in the database (Cookiues)
    $stmt = $db->prepare('UPDATE logininfo SET remember_token = NULL WHERE username = :username');
    $stmt->bindValue(':username', $username, SQLITE3_TEXT);
    $stmt->execute();
}

//unset & destroy session vars
$_SESSION = array();
session_destroy();

//safely expire the browser cookie
if (isset($_COOKIE['remember_me_token'])) {
    setcookie('remember_me_token', '', time() - 3600, "/");
}

header("Location: Login.php");
exit();
?>