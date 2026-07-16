<!DOCTYPE html>
<html lang="en">

<head>

    <!-- ================= META ================= -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- ================= TITLE ================= -->
    <title>MEMADOPT - Login</title>

    <!-- ================= GOOGLE FONT ================= -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- ================= FONT AWESOME ================= -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        /*==================================================
                GENERAL SETTINGS
==================================================*/

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            padding: 20px;

            background: #f5f5f5;

            display: flex;
            justify-content: center;
            align-items: center;

            min-height: 100vh;
        }


        /*==================================================
            MAIN CONTAINER
==================================================*/

        .container {

            width: 95%;
            max-width: 1500px;

            min-height: 95vh;

            background: #edf4f7;

            border-radius: 15px;

            display: flex;

            gap: 35px;

            padding: 20px;

            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);

        }


        /*==================================================
            LEFT SECTION
==================================================*/

        .left {

            flex: 1.2;

            display: flex;
            flex-direction: column;

        }

        /*==================================================
            LOGO
==================================================*/

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo img {
            width: 40px;
        }

        .logo ul {
            display: flex;
            list-style: none;
            gap: 45px;
        }

        .logo a {
            text-decoration: none;
            color: #D8783C;
            font-weight: 700;
        }

        .logo a:hover {
            color: #a14f1c;
        }




        /*==================================================
            NAVIGATION BAR
==================================================*/

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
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

        nav a:hover {
            color: #D8783C;
        }

        nav a.active {
            font-weight: bold;
        }


        /*==================================================
            LEFT IMAGE
==================================================*/

        .dog-image {

            flex: 1;

        }

        .dog-image img {

            width: 100%;
            height: 100%;

            object-fit: cover;

            border-radius: 30px;

        }


        /*==================================================
            RIGHT SECTION
==================================================*/

        .right {

            flex: 1;

            display: flex;
            flex-direction: column;
            justify-content: center;

            padding: 20px;

        }

        /*==================================================
            LOGIN TITLE
==================================================*/

        .right h1 {

            color: #d97d43;

            font-size: clamp(2.5rem, 4vw, 4rem);

            margin-bottom: 5px;

        }


        /*==================================================
            REGISTER TEXT
==================================================*/

        .signup {
            margin-bottom: 35px;
        }

        .signup a {
            font-weight: bold;
            color: black;
            text-decoration: none;
        }


        /*==================================================
            INPUT BOXES
==================================================*/

        .input-group {
            margin-bottom: 20px;
        }

        .input-group input {

            width: 100%;
            height: 55px;

            border: none;
            outline: none;

            border-radius: 30px;

            padding-left: 25px;

            background: white;

        }


        /*==================================================
            REMEMBER ME
==================================================*/

        .remember {

            display: flex;
            align-items: center;

            gap: 10px;

            margin-bottom: 30px;

        }


        /*==================================================
            SIGN IN BUTTON
==================================================*/

        button {

            width: 100%;

            height: 58px;

            border: none;

            border-radius: 40px;

            background: #d97d43;

            color: white;

            font-size: 22px;

            font-weight: bold;

            cursor: pointer;

            transition: .3s;

        }

        button:hover {

            background: #c96f36;

        }


        /*==================================================
            FORGOT PASSWORD
==================================================*/

        .forgot {

            text-align: center;
            margin: 15px 0 35px;

        }

        .forgot a {

            text-decoration: none;
            color: gray;

        }


        /*==================================================
            DIVIDER
==================================================*/

        .or {

            display: flex;
            align-items: center;
            gap: 15px;

            margin-bottom: 20px;

        }

        .or::before,
        .or::after {

            content: '';

            flex: 1;

            height: 2px;

            background: #bdbdbd;

        }


        /*==================================================
            SOCIAL BUTTONS
==================================================*/

        .social {

            display: flex;

            justify-content: center;

            gap: 15px;

        }

        .social a {

            width: 45px;
            height: 45px;

            border-radius: 50%;

            border: 2px solid #ddd;

            display: flex;
            justify-content: center;
            align-items: center;

            color: #555;
            text-decoration: none;

            background: white;

        }


        /*==================================================
            RESPONSIVE
==================================================*/

        @media (max-width:1000px) {

            .container {

                flex-direction: column;

                min-height: auto;

            }

            .left,
            .right {

                width: 100%;

            }

            .header {

                flex-direction: column;

                gap: 20px;

                text-align: center;

            }

            nav ul {

                justify-content: center;

                flex-wrap: wrap;

            }

            .dog-image img {

                height: 350px;

            }

            button {

                width: 100%;

            }

        }
    </style>

</head>

<body>

    <!-- ==========================================
            MAIN CONTAINER
========================================== -->

    <div class="container">

        <!-- ======================================
                LEFT SIDE
    ======================================= -->

        <div class="left">

            <!-- ========= HEADER ========= -->

            <div class="header">

                <!-- LOGO -->

               <div class="logo">
                <img src="Memadopt logo_Official.png">
                <ul>
                    <li>
                        <a href="Homepage.php">
                            <h2>MEMADOPT</h2>
                        </a>
                    </li>
                </ul>
            </div>

                <!-- NAVIGATION -->

                <nav>

                    <ul>

                        <li><a href="Homepage.php">HOME</a></li>

                        <li><a href="pets.php">PETS</a></li>

                        <li><a href="login.php" class="active">REGISTER</a></li>

                        <li><a href="#">CONTACT US</a></li>

                    </ul>

                </nav>

            </div>

            <!-- DOG IMAGE -->

            <div class="dog-image">
                <img src="Logindogs.png" alt="Dogs">
            </div>

        </div>


        <!-- ======================================
                RIGHT SIDE
    ======================================= -->

        <div class="right">

            <!-- LOGIN TITLE -->

            <h1>LOG IN</h1>

            <!-- REGISTER LINK -->

            <p class="signup">

                Not a member yet?

                <a href="register.php">Register now</a>

            </p>

            <!-- LOGIN FORM -->

            <form action="" method="POST">

                <!-- EMAIL -->

                <div class="input-group">

                    <input
                        type="text"
                        name="username"
                        placeholder="Email or Username">

                </div>

                <!-- PASSWORD -->

                <div class="input-group">

                    <input
                        type="password"
                        name="password"
                        placeholder="Password">

                </div>

                <!-- REMEMBER -->

                <div class="remember">

                    <input type="checkbox">

                    <label>Keep me Logged in</label>

                </div>

                <!-- BUTTON -->

                <button type="submit">

                    SIGN IN

                </button>

            </form>

            <!-- FORGOT PASSWORD -->

            <div class="forgot">

                <a href="#">Forgot password?</a>

            </div>

            <!-- DIVIDER -->

            <div class="or">

                <span>Or Sign in with</span>

            </div>

            <!-- SOCIAL MEDIA -->

            <div class="social">

                <a href="#"><i class="fab fa-google"></i></a>

                <a href="#"><i class="fab fa-apple"></i></a>

                <a href="#"><i class="fab fa-facebook-f"></i></a>

                <a href="#"><i class="fa-brands fa-x-twitter"></i></a>

            </div>

        </div>

    </div>

</body>

</html>