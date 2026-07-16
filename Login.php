<?php
require_once 'Auth_Check.php';

$message = "";

if (isset($_SESSION['username'])) {
    header("Location: pets.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember_me']);

    $stmt = $db->prepare('SELECT password_hash FROM logininfo WHERE username = :username');
    $stmt->bindValue(':username', $username, SQLITE3_TEXT);
    $result = $stmt->execute();
    $user = $result->fetchArray(SQLITE3_ASSOC);

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['username'] = $username;

        if ($remember) {
            $token = bin2hex(random_bytes(32));
            $upd = $db->prepare('UPDATE logininfo SET remember_token = :token WHERE username = :username');
            $upd->bindValue(':token', $token, SQLITE3_TEXT);
            $upd->bindValue(':username', $username, SQLITE3_TEXT);
            $upd->execute();

            setcookie('remember_me_token', $token, time() + (86400 * 30), "/");
        }

        header("Location: pets.php");
        exit();
    } else {
        $message = "<p class='error'>Invalid username or password.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MEMADOPT - Login</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #eef1f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { width: 100%; max-width: 400px; background: white; padding: 40px; border-radius: 15px; box-shadow: 0 8px 20px rgba(0,0,0,0.05); box-sizing: border-box; }
        h1 { color: #d37a4a; text-align: center; margin-bottom: 25px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-size: 13px; font-weight: 600; color: #555; margin-bottom: 5px; }
        input[type="text"], input[type="password"] { width: 100%; padding: 12px; border-radius: 20px; border: 1px solid #ddd; box-sizing: border-box; outline: none; }
        .remember-me { display: flex; align-items: center; gap: 8px; font-size: 13px; margin: 15px 0; color: #666; }
        .btn { background: #d37a4a; color: white; border: none; width: 100%; padding: 12px; border-radius: 25px; font-weight: bold; cursor: pointer; font-size: 15px; }
        .error { color: #cc4e4e; font-size: 14px; text-align: center; }
        .links { text-align: center; margin-top: 20px; font-size: 13px; }
        .links a { color: #d37a4a; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="login-card">
        <h1>Login</h1>
        <?= $message ?>
        <form action="Login.php" method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <div class="remember-me">
                <input type="checkbox" name="remember_me" id="rem">
                <label for="rem" style="display:inline; font-weight:normal; cursor:pointer;">Remember me on this device</label>
            </div>
            <button type="submit" class="btn">LOG IN</button>
        </form>
        <div class="links">
            Don't have an account? <a href="Register.php">Register</a>
        </div>
    </div>
</body>
</html>
