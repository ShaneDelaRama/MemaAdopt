<?php
require_once 'Auth_Check.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
        //hashing for security
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        //try inserting into logininfo
        $stmt = $db->prepare('INSERT INTO logininfo (username, password_hash) VALUES (:username, :password)');
        $stmt->bindValue(':username', $username, SQLITE3_TEXT);
        $stmt->bindValue(':password', $password_hash, SQLITE3_TEXT);

        if ($stmt->execute()) {
            //save profile dets
            $profile_stmt = $db->prepare('INSERT INTO member_profiles 
                (username, household_comp, allergies, owned_before, hours_alone, vet_care, pref_animal, pref_breed, pref_age, other_pref, motivation) 
                VALUES (:user, :hc, :al, :ob, :ha, :vc, :pa, :pb, :page, :op, :mot)');
            
            $profile_stmt->bindValue(':user', $username, SQLITE3_TEXT);
            $profile_stmt->bindValue(':hc', $_POST['household_comp'] ?? '', SQLITE3_TEXT);
            $profile_stmt->bindValue(':al', $_POST['allergies'] ?? '', SQLITE3_TEXT);
            $profile_stmt->bindValue(':ob', $_POST['owned_before'] ?? '', SQLITE3_TEXT);
            $profile_stmt->bindValue(':ha', $_POST['hours_alone'] ?? '', SQLITE3_TEXT);
            $profile_stmt->bindValue(':vc', $_POST['vet_care'] ?? '', SQLITE3_TEXT);
            $profile_stmt->bindValue(':pa', $_POST['pref_animal'] ?? '', SQLITE3_TEXT);
            $profile_stmt->bindValue(':pb', $_POST['pref_breed'] ?? '', SQLITE3_TEXT);
            $profile_stmt->bindValue(':page', $_POST['pref_age'] ?? '', SQLITE3_TEXT);
            $profile_stmt->bindValue(':op', $_POST['other_pref'] ?? '', SQLITE3_TEXT);
            $profile_stmt->bindValue(':mot', $_POST['motivation'] ?? '', SQLITE3_TEXT);
            $profile_stmt->execute();

            //auto login after registration
            $_SESSION['username'] = $username;
            header("Location: pets.php");
            exit();
        } else {
            $message = "<p class='error'>Username already taken.</p>";
        }
    } else {
        $message = "<p class='error'>Please fill in your username and password.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MEMADOPT - Register</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #eef1f6; margin: 0; display: flex; min-height: 100vh; }
        .container { display: flex; width: 100%; max-width: 1100px; margin: auto; background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .image-side { width: 50%; background: url('Peet Pics/Cat3.jpg') center/cover no-repeat; min-height: 500px; }
        .form-side { width: 50%; padding: 40px; box-sizing: border-box; overflow-y: auto; max-height: 90vh; }
        h1, h3 { color: #d37a4a; margin-top: 0; }
        .form-group { margin-bottom: 18px; }
        label { display: block; font-size: 13px; font-weight: 600; color: #555; margin-bottom: 5px; }
        input[type="text"], input[type="password"] { width: 100%; padding: 10px; border-radius: 20px; border: 1px solid #ddd; box-sizing: border-box; outline: none; }
        .radio-group { display: flex; gap: 20px; margin-top: 5px; }
        .radio-group label { display: flex; align-items: center; gap: 5px; font-weight: normal; cursor: pointer; }
        .submit-btn { background: #d37a4a; color: white; border: none; padding: 12px; border-radius: 25px; font-weight: bold; width: 100%; cursor: pointer; margin-top: 15px; font-size: 15px; }
        .error { color: #cc4e4e; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="image-side"></div>
        <div class="form-side">
            <h1>Register</h1>
            <p style="color: #666; font-size: 14px;">Answer form to be a member</p>
            <?= $message ?>
            <form action="Register.php" method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <hr style="border: 0; border-top: 1px solid #eee; margin: 25px 0;">
                
                <h3>Household Composition:</h3>
                <div class="form-group">
                    <div class="radio-group">
                        <label><input type="radio" name="household_comp" value="Lives Alone"> Lives Alone</label>
                        <label><input type="radio" name="household_comp" value="Lives with Others"> Lives with Others</label>
                    </div>
                </div>
                <div class="form-group">
                    <label>If you live with others, does anyone have any pet allergies?</label>
                    <div class="radio-group">
                        <label><input type="radio" name="allergies" value="Yes"> Yes</label>
                        <label><input type="radio" name="allergies" value="No"> No</label>
                    </div>
                </div>

                <h3>Pet Lifestyle & Experience</h3>
                <div class="form-group">
                    <label>Have you owned a pet before?</label>
                    <div class="radio-group">
                        <label><input type="radio" name="owned_before" value="Yes"> Yes</label>
                        <label><input type="radio" name="owned_before" value="No"> No</label>
                    </div>
                </div>
                <div class="form-group">
                    <label>How many hours a day will the pet be left alone?</label>
                    <input type="text" name="hours_alone">
                </div>
                <div class="form-group">
                    <label>Veterinary Care (Reference a previous/current vet)</label>
                    <input type="text" name="vet_care">
                </div>

                <h3>Adoption Preferences:</h3>
                <div style="display: flex; gap: 15px;">
                    <div class="form-group" style="flex: 1;">
                        <label>Preferred Animal</label>
                        <input type="text" name="pref_animal">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label>Preferred Breed</label>
                        <input type="text" name="pref_breed">
                    </div>
                </div>
                <div class="form-group">
                    <label>Preferred Age</label>
                    <input type="text" name="pref_age">
                </div>
                <div class="form-group">
                    <label>Other Preferences</label>
                    <input type="text" name="other_pref">
                </div>

                <h3>Additional Question:</h3>
                <div class="form-group">
                    <label>Motivation for adopting:</label>
                    <input type="text" name="motivation">
                </div>

                <button type="submit" class="submit-btn">SUBMIT FORM</button>
            </form>
        </div>
    </div>
</body>
</html>
