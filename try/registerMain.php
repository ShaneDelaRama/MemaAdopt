<?php
require_once 'Auth_Check.php'; // Connects to SQLite database ($db) and starts session

$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Collect and trim core credentials
    $email = trim($_POST['email'] ?? '');
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $declaration = isset($_POST['declaration']);

    // Collect profile questions (matching your DB columns in DB_Setup.php)
    $household_comp = $_POST['household_comp'] ?? '';
    $allergies = $_POST['allergies'] ?? '';
    $owned_before = $_POST['owned_before'] ?? '';
    $hours_alone = $_POST['hours_alone'] ?? '';
    $vet_care = trim($_POST['vet_clinic'] ?? '') . ' - ' . trim($_POST['vet_name'] ?? '');
    $pref_animal = $_POST['pref_animal'] ?? '';
    $pref_breed = trim($_POST['pref_breed'] ?? '');
    $pref_age = $_POST['pref_age'] ?? '';
    $other_pref = "Gender: " . ($_POST['pref_gender'] ?? 'None') . ", Size: " . ($_POST['pref_size'] ?? 'None') . ", Energy: " . ($_POST['pref_energy'] ?? 'None');
    $motivation = trim($_POST['motivation'] ?? '');

    // 2. Validate essential fields
    if (empty($first_name) || empty($last_name)) {
        $error_message = "Please fill in your full name.";
    } elseif (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Please enter a valid email address.";
    } elseif (empty($contact)) {
        $error_message = "Contact number is required.";
    } elseif (!$declaration) {
        $error_message = "You must agree to the declaration checklist.";
    } else {
        // Generate a temporary default password for them to login with (since password is required)
        $password_plain = "adopt123"; 
        $password_hash = password_hash($password_plain, PASSWORD_DEFAULT);

        // Begin a Transaction to ensure both tables are written safely
        $db->exec('BEGIN TRANSACTION;');

        try {
            // Check if username/email already exists
            $check = $db->prepare('SELECT username FROM logininfo WHERE username = :username');
            $check->bindValue(':username', $email, SQLITE3_TEXT);
            $existing_user = $check->execute()->fetchArray(SQLITE3_ASSOC);

            if ($existing_user) {
                throw new Exception("This email address is already registered.");
            }

            // A. Save credentials to logininfo
            $stmt1 = $db->prepare('INSERT INTO logininfo (username, password_hash) VALUES (:username, :password_hash)');
            $stmt1->bindValue(':username', $email, SQLITE3_TEXT);
            $stmt1->bindValue(':password_hash', $password_hash, SQLITE3_TEXT);
            $stmt1->execute();

            // B. Save application details to member_profiles
            $stmt2 = $db->prepare('INSERT INTO member_profiles (username, household_comp, allergies, owned_before, hours_alone, vet_care, pref_animal, pref_breed, pref_age, other_pref, motivation) VALUES (:username, :household_comp, :allergies, :owned_before, :hours_alone, :vet_care, :pref_animal, :pref_breed, :pref_age, :other_pref, :motivation)');
            $stmt2->bindValue(':username', $email, SQLITE3_TEXT);
            $stmt2->bindValue(':household_comp', $household_comp, SQLITE3_TEXT);
            $stmt2->bindValue(':allergies', $allergies, SQLITE3_TEXT);
            $stmt2->bindValue(':owned_before', $owned_before, SQLITE3_TEXT);
            $stmt2->bindValue(':hours_alone', $hours_alone, SQLITE3_TEXT);
            $stmt2->bindValue(':vet_care', $vet_care, SQLITE3_TEXT);
            $stmt2->bindValue(':pref_animal', $pref_animal, SQLITE3_TEXT);
            $stmt2->bindValue(':pref_breed', $pref_breed, SQLITE3_TEXT);
            $stmt2->bindValue(':pref_age', $pref_age, SQLITE3_TEXT);
            $stmt2->bindValue(':other_pref', $other_pref, SQLITE3_TEXT);
            $stmt2->bindValue(':motivation', $motivation, SQLITE3_TEXT);
            $stmt2->execute();

            $db->exec('COMMIT;');

            // Redirect to login page with a success flag
            header("Location: loginMain.php?registration=success");
            exit();

        } catch (Exception $e) {
            $db->exec('ROLLBACK;');
            $error_message = $e->getMessage();
        }
    }
}
?>
<!---------->
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>MEMADOPT | Register</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#edf3f5;
}

.container{
    width:96%;
    height:96vh;
    margin:15px auto;
    background:#e8f0f3;
    border-radius:20px;
    overflow:hidden;
}

/*================ NAVBAR ================*/

header{

    height:80px;

    display:flex;

    justify-content:space-between;

    align-items:center;

    padding:0 40px;

}

.logo{

    display:flex;

    align-items:center;

    gap:10px;

}

.logo img{

    width:55px;

}

.logo h2{

    color:#DD8244;

    font-size:30px;

}

nav{

    display:flex;

    gap:45px;

}

nav a{

    text-decoration:none;

    color:#222;

    letter-spacing:3px;

    font-size:13px;

    transition:.3s;

}

nav a:hover{

    color:#DD8244;

}

.active{

    font-weight:bold;

}

/*================ CONTENT ================*/

.main{

    height:calc(100% - 80px);

    display:flex;

    gap:25px;

    padding:0 25px 25px;

}

/*================ LEFT IMAGE ================*/

.left{

    width:50%;

}

.left img{

    width:100%;

    height:100%;

    object-fit:cover;

    border-radius:30px;

}

/*================ RIGHT FORM ================*/

.right{

    width:50%;

    background:#f8fbfc;

    border-radius:30px;

    padding:35px;

    overflow-y:auto;

}

.right::-webkit-scrollbar{

    width:7px;

}

.right::-webkit-scrollbar-thumb{

    background:#c8c8c8;

    border-radius:20px;

}

.title{

    color:#DD8244;

    font-size:52px;

    font-weight:700;

}

.subtitle{

    color:#444;

    margin-bottom:30px;

}

.section{

    margin-bottom:35px;

}

.section h3{

    color:#DD8244;

    margin-bottom:15px;

}

.row{

    display:flex;

    gap:15px;

    margin-bottom:15px;

}

.input{

    flex:1;

}

.input label{

    display:block;

    font-size:13px;

    margin-bottom:5px;

}

.input input,

.input select{

    width:100%;

    height:48px;

    border:none;

    outline:none;

    border-radius:30px;

    padding:15px;

    background:white;

    box-shadow:0 2px 6px rgba(0,0,0,.08);

}

textarea{

    width:100%;

    height:120px;

    border:none;

    outline:none;

    resize:none;

    border-radius:25px;

    padding:15px;

    background:white;

    box-shadow:0 2px 6px rgba(0,0,0,.08);

}

/*================ UPLOAD BOX ================*/

.upload-box{

    margin-top:15px;

    border:2px dashed #DD8244;

    border-radius:25px;

    padding:30px;

    text-align:center;

    background:white;

}

.upload-box h4{

    color:#DD8244;

    margin-bottom:10px;

}

.upload-box p{

    font-size:14px;

    color:#666;

    line-height:25px;

}

.next-btn{

    width:260px;

    height:60px;

    display:block;

    margin:35px auto;

    border:none;

    border-radius:40px;

    background:#DD8244;

    color:white;

    font-size:22px;

    font-weight:600;

    cursor:pointer;

    transition:.3s;

}

.next-btn:hover{

    background:#c86d31;

    transform:scale(1.03);

}

@media(max-width:1000px){

.main{

flex-direction:column;

height:auto;

}

.left,

.right{

width:100%;

}

.left img{

height:450px;

}

}

</style>

</head>

<body>

<div class="container">

<header>

<div class="logo">

<img src="images/Memadopt logo_Official.png">

<h2>MEMADOPT</h2>

</div>

<nav>

<a href="Homepage.php">HOME</a>

<a href="pets.php">PETS</a>

<a href="#" class="active">REGISTER</a>

<a href="#">CONTACT US</a>

</nav>

</header>

<div class="main">

<div class="left">

<img src="images/register.png">

</div>

<div class="right">

<div class="title">Register</div>

<div class="subtitle">

Answer the form to be a member.

</div>
<!-- ADD THIS BLOCK TO DISPLAY THE PHP ERROR -->
    <?php if (!empty($error_message)): ?>
        <div style="background-color: #fce4e4; border: 1px solid #fcc2c2; color: #cc0000; padding: 15px; border-radius: 10px; margin-bottom: 25px; font-weight: 500;">
            ⚠️ <?php echo $error_message; ?>
        </div>
    <?php endif; ?>
<!----Opening Tag---->
<form action="registerMain.php" method="POST" enctype="multipart/form-data">

 <!----closing.right---->

<!-- ================= Applicant Information ================= -->

<div class="section">

<h3>Applicant Information</h3>

<div class="row">

<div class="input">
<label>First Name</label>
<input type="text" name="first_name" placeholder="Enter First Name" required>
</div>

<div class="input">
<label>Middle Name</label>
<input type="text" name="middle_name" placeholder="Enter Middle Name">
</div>

</div>

<div class="row">

<div class="input">
<label>Last Name</label>
<input type="text" name="last_name" placeholder="Enter Last Name" required>
</div>

<div class="input">
<label>Birth Date</label>
<input type="date" name="birth_date" required>
</div>

</div>

<div class="row">

<div class="input">
<label>Contact Number</label>
<input type="text" name="contact" placeholder="09XXXXXXXXX" required>
</div>

<div class="input">
<label>Email Address</label>
<input type="email" name="email" placeholder="example@email.com" required>
</div>

</div>

</div>

<!-- ================= Government ID ================= -->

<div class="section">

<h3>Identity Verification</h3>

<div class="upload-box">

<h4>📷 Upload Government ID</h4>

<p>

Accepted IDs

<br><br>

• National ID

<br>

• Driver's License

<br>

• Birth Certificate

<br>

• Passport

<br>

• Other Government ID

</p>

<br>

<input type="file">

</div>

</div>

<!-- ================= Household & Living Situation ================= -->

<div class="section">

<h3>Household & Living Situation</h3>

<div class="row">

<div class="input">
<label>Housing Type</label>

<select>
<option>Select Housing Type</option>
<option>House</option>
<option>Apartment</option>
<option>Condominium</option>
<option>Dormitory</option>
<option>Other</option>
</select>

</div>

<div class="input">
<label>Ownership</label>

<select>
<option>Select</option>
<option>Owned</option>
<option>Rented</option>
</select>

</div>

</div>

<div class="row">

<div class="input">
<label>If Renting, Are Pets Allowed?</label>

<select>
<option>Select</option>
<option>Yes</option>
<option>No</option>
</select>

</div>

<div class="input">
<label>Household Composition</label>

<select>
<option>Select</option>
<option>Lives Alone</option>
<option>Lives with Family</option>
<option>Lives with Roommates</option>
</select>

</div>

</div>

<div class="row">

<div class="input">
<label>Does anyone have pet allergies?</label>

<select>
<option>Select</option>
<option>Yes</option>
<option>No</option>
</select>

</div>

<div class="input">
<label>Number of Household Members</label>
<input type="number" placeholder="0">
</div>

</div>

</div>

<!-- ================= Pet Lifestyle & Experience ================= -->

<div class="section">

<h3>Pet Lifestyle & Experience</h3>

<div class="row">

<div class="input">

<label>Have you owned pets before?</label>

<select>

<option>Select</option>

<option>Yes</option>

<option>No</option>

</select>

</div>

<div class="input">

<label>Current Pets</label>

<input type="text" placeholder="Dog, Cat, etc.">

</div>

</div>

<div class="row">

<div class="input">

<label>How many hours will the pet be left alone?</label>

<input type="text" placeholder="Example: 4 Hours">

</div>

<div class="input">

<label>Where will the pet stay?</label>

<input type="text" placeholder="Indoor / Outdoor">

</div>

</div>

<div class="row">

<div class="input">

<label>Who will primarily take care of the pet?</label>

<input type="text" placeholder="Owner / Family Member">

</div>

</div>

</div>

<!-- ================= Veterinary Information ================= -->

<div class="section">

<h3>Veterinary Information</h3>

<div class="row">

<div class="input">

<label>Preferred Veterinary Clinic</label>

<input type="text" placeholder="Clinic Name">

</div>

<div class="input">

<label>Veterinarian</label>

<input type="text" placeholder="Doctor's Name">

</div>

</div>

</div>

<!-- ================= Adoption Preferences ================= -->

<div class="section">

<h3>Adoption Preferences</h3>

<div class="row">

<div class="input">

<label>Preferred Animal</label>

<select>

<option>Select</option>

<option>Dog</option>

<option>Cat</option>

<option>Hamster</option>

<option>Bird</option>

<option>Fox</option>

</select>

</div>

<div class="input">

<label>Preferred Breed</label>

<input type="text" placeholder="Golden Retriever">

</div>

</div>

<div class="row">

<div class="input">

<label>Preferred Age</label>

<select>

<option>Select</option>

<option>Baby</option>

<option>Young</option>

<option>Adult</option>

<option>Senior</option>

</select>

</div>

<div class="input">

<label>Preferred Gender</label>

<select>

<option>Select</option>

<option>Male</option>

<option>Female</option>

<option>No Preference</option>

</select>

</div>

</div>

<div class="row">

<div class="input">

<label>Preferred Size</label>

<select>

<option>Select</option>

<option>Small</option>

<option>Medium</option>

<option>Large</option>

</select>

</div>

<div class="input">

<label>Energy Level</label>

<select>

<option>Select</option>

<option>Low</option>

<option>Moderate</option>

<option>High</option>

</select>

</div>

</div>

</div>

<!-- ================= Emergency Contact ================= -->

<div class="section">

<h3>Emergency Contact</h3>

<div class="row">

<div class="input">

<label>Contact Person</label>

<input type="text" placeholder="Full Name">

</div>

<div class="input">

<label>Relationship</label>

<input type="text" placeholder="Mother, Brother, etc.">

</div>

</div>

<div class="row">

<div class="input">

<label>Contact Number</label>

<input type="text" placeholder="09XXXXXXXXX">

</div>

</div>

</div>

<!-- ================= Additional Questions ================= -->

<div class="section">

<h3>Additional Questions</h3>

<div class="input">

<label>Why do you want to adopt a pet?</label>

<textarea placeholder="Tell us why you'd like to adopt a pet..."></textarea>

</div>

<br>

<div class="input">

<label>How will you care for your pet?</label>

<textarea placeholder="Describe your daily care routine..."></textarea>

</div>

<br>

<div class="input">

<label>Anything else you'd like us to know?</label>

<textarea placeholder="Additional information..."></textarea>

</div>

</div>

<!-- ================= Agreement ================= -->

<div class="section">

<h3>Declaration</h3>

<label style="display:flex;align-items:flex-start;gap:10px;font-size:14px;line-height:24px;">

<input type="checkbox" name="declaration" style="margin-top:5px;" required>

<span>

I certify that the information provided above is true and complete. I understand that submitting this application does not automatically guarantee approval for pet adoption.

</span>

</label>

</div>

<button type="submit" class="next-btn">SUBMIT FORM 

</button>

</form>

</div>

</div>

</div>

</body>

</html>