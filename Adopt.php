<?php
require_once 'Auth_Check.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['pet_id'])) {
    if (!isset($_SESSION['username'])) {
        die("Unauthorized access.");
    }

    $username = $_SESSION['username'];
    $pet_id = (int)$_POST['pet_id'];

    //update pet if not yet adopted
    $stmt = $db->prepare('UPDATE pets SET is_adopted = 1, adopted_by = :username WHERE id = :id AND is_adopted = 0');
    $stmt->bindValue(':username', $username, SQLITE3_TEXT);
    $stmt->bindValue(':id', $pet_id, SQLITE3_INTEGER);
    $stmt->execute();

    //redirect back to main dashboard
    header("Location: **main dashboard.php temp");
    exit();
} else {
    header("Location: **main dashboard.php temp");
    exit();
}
?>