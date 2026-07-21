<?php
$success = false;
$error = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");


    if ($name === "" || $email === "" || $subject === "" || $message === "") {
        $error = "Please fill out all fields.";
    } else {
        // pa fill ty,  or dont it doesnt have to work lol
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MEMADOPT | Contact Us</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }


        body {
            background: #f2f2f2;
            color: #333;
        }


        .container {
            width: 100%;
            min-height: 100vh;
            background: white;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .15);
        }


        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 60px;
        }


        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }


        .logo img {
            width: 40px;
        }


        .logo a {
            text-decoration: none;
            color: #D8783C;
            font-weight: 700;
        }


        nav ul {
            display: flex;
            list-style: none;
            gap: 45px;
        }


        nav a {
            text-decoration: none;
            color: #444;
            font-size: 15px;
            letter-spacing: 3px;
        }


        nav a:hover,
        nav a.active {
            color: #D8783C;
            font-weight: bold;
        }


        .hero {
            position: relative;
            background: #EDF6F7;
            min-height: 320px;
            overflow: hidden;
            padding-top: 20px;
        }


        .hero h1 {
            text-align: center;
            font-size: clamp(28px, 4vw, 64px);
            font-weight: 300;
            color: #D8783C;
            padding: 20px 20px 0;
            position: relative;
            z-index: 2;
        }


        .hero h1 span {
            color: #7C963B;
        }


        .hill1, .hill2, .hill3 {
            position: absolute;
            border-radius: 50%;
        }


        .hill1 {
            width: clamp(460px, 30vw, 700px);
            height: clamp(280px, 20vw, 460px);
            background: #D98045;
            left: 50%;
            transform: translateX(-50%);
            bottom: -180px;
        }


        .hill2 {
            width: clamp(320px, 24vw, 520px);
            height: clamp(240px, 18vw, 420px);
            background: #829E42;
            left: -100px;
            bottom: -140px;
        }


        .hill3 {
            width: clamp(320px, 24vw, 520px);
            height: clamp(240px, 18vw, 420px);
            background: #7897A4;
            right: -100px;
            bottom: -140px;
        }


        .contact-wrap {
            position: relative;
            z-index: 3;
            max-width: 1100px;
            margin: -40px auto 0;
            padding: 0 45px 40px;
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            gap: 30px;
        }


        .card {
            background: white;
            border-radius: 28px;
            box-shadow: 0 10px 30px rgba(0,0,0,.08);
            padding: 35px;
        }


        .card h2 {
            color: #D8783C;
            font-size: 34px;
            margin-bottom: 10px;
        }


        .card p {
            line-height: 1.7;
            color: #555;
        }


        .info-box {
            margin-top: 22px;
            padding: 18px;
            background: #f8f7f3;
            border-radius: 18px;
            border-left: 6px solid #7C963B;
        }


        .info-box strong {
            color: #D8783C;
        }


        form {
            display: grid;
            gap: 15px;
        }


        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }


        label {
            font-size: 14px;
            font-weight: 600;
            color: #666;
            margin-bottom: 6px;
            display: block;
        }


        input, textarea {
            width: 100%;
            border: 1px solid #ddd;
            border-radius: 16px;
            padding: 14px 16px;
            font-size: 15px;
            outline: none;
            background: #fff;
        }


        input:focus, textarea:focus {
            border-color: #D8783C;
            box-shadow: 0 0 0 3px rgba(216, 120, 60, 0.12);
        }


        textarea {
            min-height: 160px;
            resize: vertical;
        }


        .btn {
            background: #D98045;
            color: white;
            border: none;
            padding: 16px 28px;
            border-radius: 999px;
            font-size: 17px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 5px 0 #9c5d2f;
            transition: .25s;
            width: fit-content;
        }


        .btn:hover {
            transform: translateY(-3px);
        }


        .alert {
            padding: 14px 16px;
            border-radius: 14px;
            margin-bottom: 18px;
            font-weight: 600;
        }


        .success {
            background: #e8f5e9;
            color: #2e7d32;
        }


        .error {
            background: #fdecec;
            color: #c62828;
        }


        .footer {
            position: relative;
            height: 100px;
            overflow: hidden;
            background:
                radial-gradient(circle at 50% 100%, #F3D79B 200px, transparent 201px) repeat-x;
            background-size: 350px 200px;
        }


        .paw-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 50%;
            height: 50%;
            background-image: url("../assets/images/textures/texture_pawprints.png");
            background-repeat: repeat;
            background-size: 50px;
            opacity: 0.15;
        }


        @media (max-width: 900px) {
            header {
                flex-direction: column;
                gap: 20px;
                padding: 20px;
            }


            nav ul {
                gap: 20px;
                flex-wrap: wrap;
                justify-content: center;
            }


            .contact-wrap {
                grid-template-columns: 1fr;
                padding: 0 20px 30px;
            }
        }


        @media (max-width: 600px) {
            .container {
                margin: 15px;
                border-radius: 15px;
            }


            nav ul {
                gap: 15px;
            }


            nav a {
                font-size: 13px;
                letter-spacing: 1px;
            }


            .hero {
                min-height: 260px;
            }


            .row {
                grid-template-columns: 1fr;
            }


            .card {
                padding: 22px;
            }


            .card h2 {
                font-size: 28px;
            }


            .btn {
                width: 100%;
                justify-content: center;
                text-align: center;
            }
        }
    </style>
</head>
<body>
<div class="container">


    <header>
        <div class="logo">
            <img src="images/Memadopt logo_Official.png"" alt="MemAdopt Logo">
            <a href="homepage.php"><h2>MEMADOPT</h2></a>
        </div>


        <nav>
            <ul>
                <li><a href="../pages/homepage.php">HOME</a></li>
                <li><a href="../pages/pets.php">PETS</a></li>
                <li><a href="../authentication/register.php">REGISTER</a></li>
                <li><a href="../pages/contact.php" class="active">CONTACT US</a></li>
            </ul>
        </nav>
    </header>


    <section class="hero">
        <h1>Contact <span>MemAdopt</span></h1>
        <div class="hill2"></div>
        <div class="hill3"></div>
        <div class="hill1"></div>
    </section>


    <div class="contact-wrap">
        <div class="card">
            <h2>Send us a message</h2>
            <p>
                Have questions about adoption, pet listings, or how MemAdopt works?
                Send us a message and we will get back to you.
            </p>


            <div class="info-box">
                <p><strong>Email:</strong> support@memadopt.com</p>
                <p><strong>Phone:</strong> +63 900 000 0000</p>
                <p><strong>Location:</strong> Philippines</p>
            </div>
        </div>


        <div class="card">
            <?php if ($success): ?>
                <div class="alert success">Thank you! Your message has been sent.</div>
            <?php endif; ?>


            <?php if ($error !== ""): ?>
                <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>


            <form method="POST" action="">
                <div class="row">
                    <div>
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" placeholder="Your name">
                    </div>
                    <div>
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="you@example.com">
                    </div>
                </div>


                <div>
                    <label for="subject">Subject</label>
                    <input type="text" id="subject" name="subject" placeholder="What is this about?">
                </div>


                <div>
                    <label for="message">Message</label>
                    <textarea id="message" name="message" placeholder="Write your message here..."></textarea>
                </div>


                <button type="submit" class="btn">Send Message</button>
            </form>
        </div>
    </div>


    <div class="footer">
        <div class="paw-pattern"></div>
    </div>


</div>
</body>
</html>

