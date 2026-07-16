<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MEMADOPT</title>

    <!-- ================= GOOGLE FONTS ================= -->
    <link href="[fonts.googleapis.com](https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap)" rel="stylesheet">

    <style>
        /* ================= RESET & BASE STYLES ================= */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        /* ================= BODY ================= */
        body {
            background: #f2f2f2;
        }

        /* ================= MAIN CONTAINER ================= */
        .container {
            width: 100%;
            height: 100%;

            background: white;

            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .15);
        }

        /* ================= HEADER ================= */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 60px;
        }

        /* ----- LOGO ----- */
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

        /* ----- NAVIGATION ----- */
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

        /* ================= HERO SECTION ================= */
        .hero {
            position: relative;
            height: 640px;
            background: #EDF6F7;
            overflow: visible;
            padding-top: 10px;
        }

        /* ----- DECORATIVE HILLS ----- */

        /* Main orange hill (center) */
        .hill1 {
            position: absolute;
            width: clamp(1500px, 28vw, 420px);
            height: clamp(250px, 45vw, 750px);
            background: #D98045;
            border-radius: 50%;
            left: 50%;
            transform: translateX(-50%);
            bottom: clamp(-400px, -10vw, -70px);
        }

        /* Green hill (left side) */
        .hill2 {
            position: absolute;
            width: clamp(900px, 28vw, 420px);
            height: clamp(250px, 45vw, 600px);
            background: #829E42;
            border-radius: 50%;
            left: clamp(-40px, -3vw, -20px);
            bottom: clamp(-370px, -8vw, -40px);
        }

        /* Blue/gray hill (right side) */
        .hill3 {
            position: absolute;
            width: clamp(900px, 28vw, 420px);
            height: clamp(250px, 45vw, 650px);
            background: #7897A4;
            border-radius: 50%;
            right: clamp(-40px, -3vw, -20px);
            bottom: clamp(-370px, -8vw, -40px);
        }

        /* ----- PET IMAGES ROW ----- */
        .pets {
            position: absolute;
            bottom: -110px;
            /* Move the pets down */
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: flex-end;
            z-index: 100;
            /* Add this */
        }

        .pets img {
            width: 2000px;
            height: auto;
        }

        /* ----- HERO TITLE ----- */
        .hero h1 {
            text-align: center;
            font-size: clamp(24px, 4.5vw, 68px);
            font-weight: 300;
            color: #D8783C;
            margin-top: 0;
            padding-top: 20px;
            /* Adjust this value */
        }

        .hero h1 span {
            color: #7C963B;
        }

        /* ================= CONTENT SECTION ================= */
        .content {
            position: relative;
            min-height: 550px;
            height: auto;
            display: flex;
            z-index: 1;
            margin-top: -40px;
            /* Pull the white section upward */
            background: white;
            justify-content: space-between;
            padding: 30px 45px;
        }

        /* ----- LEFT COLUMN (Gallery) ----- */
        .left {
            width: 55%;
        }

        .left h2 {
            color: #D8783C;
            font-size: clamp(24px, 3vw, 40px);
            margin-top: 60px;
            /* Increase or decrease */
            margin-bottom: 50px;
        }

        .left h2 span {
            color: #80993D;
        }

        /* ----- IMAGE GALLERY ----- */
        .gallery {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
        }

        .gallery img {
            width: clamp(100px, 12vw, 160px);
            height: clamp(100px, 12vw, 160px);
            border-radius: 20px;
            object-fit: cover;
        }

        /* ----- RIGHT COLUMN (CTA Button) ----- */
        .right {
            width: 35%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* ----- CALL-TO-ACTION BUTTON ----- */
        .btn {
            background: #D98045;
            color: white;
            text-decoration: none;
            font-size: clamp(20px, 3vw, 38px);
            padding: 25px 55px;
            border-radius: 70px;
            font-weight: 700;
            box-shadow: 0 5px 0 #9c5d2f;
            transition: .3s;
            text-align: center;
        }

        .btn:hover {
            transform: translateY(-4px);
        }

        /* ================= FOOTER ================= */
        .footer {
            position: relative;
            height: 100px;
            overflow: hidden;
            /* Yellow scallops */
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
            background-image: url("texture_pawprints.png");
            background-repeat: repeat;
            background-size: 50px;
            /* Adjust size */
            opacity: 0.15;
        }

        /* ================= RESPONSIVE - TABLET (max 900px) ================= */
        @media (max-width: 900px) {

            /* ----- Header stacks vertically ----- */
            header {
                flex-direction: column;
                gap: 20px;
                padding: 20px;
            }

            /* ----- Nav wraps and centers ----- */
            nav ul {
                gap: 20px;
                flex-wrap: wrap;
                justify-content: center;
            }

            /* ----- Content stacks vertically ----- */
            .content {
                flex-direction: column;
                gap: 30px;
                align-items: center;
            }

            .left,
            .right {
                width: 100%;
                text-align: center;
            }

            .gallery {
                justify-content: center;
            }

            .btn {
                padding: 20px 40px;
            }
        }

        /* ================= RESPONSIVE - MOBILE (max 600px) ================= */
        @media (max-width: 600px) {

            /* ----- Container adjustments ----- */
            .container {
                margin: 15px;
                border-radius: 15px;
            }

            /* ----- Pets wrap into grid ----- */
            .pets {
                flex-wrap: wrap;
                gap: 10px;
                justify-content: center;
                position: relative;
                bottom: auto;
                padding: 20px;
            }

            /* ----- Hero simplified ----- */
            .hero {
                padding-bottom: 20px;
            }

            /* ----- Hills hidden on mobile ----- */
            .hill1,
            .hill2,
            .hill3 {
                display: none;
            }

            /* ----- Nav condensed ----- */
            nav ul {
                gap: 15px;
            }

            nav a {
                font-size: 13px;
                letter-spacing: 1px;
            }

            /* ----- Button scaled down ----- */
            .btn {
                font-size: 18px;
                padding: 18px 35px;
            }

            .content {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <!-- ================= MAIN CONTAINER ================= -->
    <div class="container">

        <!-- ================= HEADER ================= -->
        <header>

            <!-- ----- Logo ----- -->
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

            <!-- ----- Navigation Menu ----- -->
            <nav>
                <ul>
                    <li><a href="Homepage.php" class="active">HOME</a></li>
                    <li><a href="pets.php">PETS</a></li>
                    <li><a href="login.php">REGISTER</a></li>
                    <li><a href="#">CONTACT US</a></li>
                </ul>
            </nav>

        </header>

        <!-- ================= HERO SECTION ================= -->
        <section class="hero">

            <!-- ----- Hero Title ----- -->
            <h1>Helping pets find a <span>new home</span></h1>

            <!-- ----- Decorative Hills ----- -->
            <div class="hill2"></div> <!-- Green hill (left) -->
            <div class="hill3"></div> <!-- Blue hill (right) -->
            <div class="hill1"></div> <!-- Orange hill (center) -->

            <!-- ----- Pet Images ----- -->
            <div class="pets">
                <img src="PET PEEKING_HOMEPAGE.png" alt="Peeking Pets">
            </div>

        </section>

        <!-- ================= CONTENT SECTION ================= -->
        <div class="content">

            <!-- ----- Left Column: Success Stories Gallery ----- -->
            <div class="left">
                <h2>Furries that found their <span>homes</span></h2>
                <div class="gallery">
                    <img src="images/pet1.jpg"> <!-- Adopted pet 1 -->
                    <img src="images/pet2.jpg"> <!-- Adopted pet 2 -->
                    <img src="images/pet3.jpg"> <!-- Adopted pet 3 -->
                </div>
            </div>

            <!-- ----- Right Column: Call-to-Action ----- -->
            <div class="right">
                <a href="login.php" class="btn">Sign up to Adopt</a>
            </div>

        </div>

        <!-- ================= FOOTER ================= -->
        <div class="footer">
            <img src="texture_pawprints.png" class="paw paw1">
            <img src="texture_pawprints.png" class="paw paw2">
            <img src="texture_pawprints.png" class="paw paw3">
            <img src="texture_pawprints.png" class="paw paw4">
        </div>

    </div>

</body>

</html>