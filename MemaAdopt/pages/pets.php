<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MEMADOPT</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* ================= RESET & BASE STYLES ================= */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: #f2f2f2;
            overflow-x: hidden;
        }

        /* =========================================================
           HOMEPAGE SECTION (hero + gallery)
        ========================================================= */

        .site-wrap {
            width: 100%;
            background: white;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .15);
        }

        /* ----- HEADER ----- */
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
            cursor: pointer;
        }

        nav a:hover {
            color: #D8783C;
        }

        nav a.active {
            font-weight: bold;
        }

        /* ----- HERO SECTION ----- */
        .hero {
            position: relative;
            height: 640px;
            background: #EDF6F7;
            overflow: visible;
            padding-top: 10px;
        }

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

        .hill2 {
            position: absolute;
            width: clamp(900px, 28vw, 420px);
            height: clamp(250px, 45vw, 600px);
            background: #829E42;
            border-radius: 50%;
            left: clamp(-40px, -3vw, -20px);
            bottom: clamp(-370px, -8vw, -40px);
        }

        .hill3 {
            position: absolute;
            width: clamp(900px, 28vw, 420px);
            height: clamp(250px, 45vw, 650px);
            background: #7897A4;
            border-radius: 50%;
            right: clamp(-40px, -3vw, -20px);
            bottom: clamp(-370px, -8vw, -40px);
        }

        .pets-hero {
            position: absolute;
            bottom: -110px;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: flex-end;
            z-index: 100;
        }

        .pets-hero img {
            width: 2000px;
            height: auto;
        }

        .hero h1 {
            text-align: center;
            font-size: clamp(24px, 4.5vw, 68px);
            font-weight: 300;
            color: #D8783C;
            margin-top: 0;
            padding-top: 20px;
        }

        .hero h1 span {
            color: #7C963B;
        }

        /* ----- CONTENT SECTION (success stories + cta) ----- */
        .content {
            position: relative;
            min-height: 550px;
            height: auto;
            display: flex;
            z-index: 1;
            margin-top: -40px;
            background: white;
            justify-content: space-between;
            padding: 30px 45px;
        }

        .left {
            width: 55%;
        }

        .left h2 {
            color: #D8783C;
            font-size: clamp(24px, 3vw, 40px);
            margin-top: 60px;
            margin-bottom: 50px;
        }

        .left h2 span {
            color: #80993D;
        }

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

        .right {
            width: 35%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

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
            cursor: pointer;
        }

        .btn:hover {
            transform: translateY(-4px);
        }

        /* =========================================================
           PETS SECTION (browse + adopt)
        ========================================================= */

        .pets-page {
            width: 98vw;
            min-height: 97vh;

            margin: 40px auto 1.5vh;

            background-color: #f6d992;
            background-image: url("assets/images/textures/texture_pawprints.png"); /*fix?? ayaw gumana ugh.*/
            background-repeat: no-repeat;
            background-size: 3000px;
            background-position: center;

            border-radius: 40px;
            overflow: hidden;
            position: relative;
        }

        .pets-page::before {
            content: "";
            position: absolute;
            top: -70px;
            left: 0;
            width: 100%;
            height: 140px;
            background: radial-gradient(circle at 50% 100%, transparent 90px, #ffffff 91px);
            background-size: 170px 140px;
            background-repeat: repeat-x;
        }

        .pets-page::after {
            content: "";
            position: absolute;
            bottom: -70px;
            left: 0;
            width: 100%;
            height: 140px;
            background: radial-gradient(circle at 50% 0%, transparent 90px, #ffffff 91px);
            background-size: 170px 140px;
            background-repeat: repeat-x;
        }

        .pets-wrap {
            width: 92%;
            max-width: 1500px;
            margin: auto;
            padding-top: 55px;
            position: relative;
            z-index: 2;
        }

        .pets-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 40px;
        }

        .pets-title {
            font-size: 40px;
            font-weight: 700;
            color: #222;
        }

        .controls {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .search {
            width: 270px;
            height: 50px;
            border: none;
            outline: none;
            padding-left: 20px;
            border-radius: 50px;
            font-size: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .1);
        }

        .filter {
            height: 50px;
            padding: 0 20px;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            cursor: pointer;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .1);
        }

        /* ----- GRID / CARD ----- */
        .grid {
            display: grid;
            grid-template-columns: repeat(4, 350px);
            justify-content: center;
            gap: 30px;
            padding-bottom: 90px;
        }

        .card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            cursor: pointer;
            transition: .3s;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .15);
        }

        .card:hover {
            transform: translateY(-10px);
        }

        .card img {
            width: 100%;
            height: 320px;
            object-fit: cover;
            display: block;
        }

        .info {
            padding: 15px;
        }

        .name {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .desc {
            color: #555;
            line-height: 1.5;
            font-size: 15px;
        }

        /* =========================================================
           POPUP
        ========================================================= */

        .popup {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            background: rgba(0, 0, 0, .65);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 999;
            padding: 30px;
        }

        .popup.active {
            display: flex;
        }

        .popup-box {
            width: 100%;
            max-width: 950px;
            background: #fdecc0;
            border-radius: 30px;
            padding: 30px;
            display: grid;
            grid-template-columns: 330px 1fr;
            gap: 35px;
            position: relative;
            animation: popup .4s;
        }

        @keyframes popup {
            from {
                transform: scale(.8);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .popup-photo {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 14px;
        }

        .popup img {
            width: 100%;
            height: 420px;
            object-fit: cover;
            border-radius: 20px;
        }

        .dots {
            display: flex;
            gap: 8px;
        }

        .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: rgba(0, 0, 0, .25);
            cursor: pointer;
            transition: .2s;
        }

        .dot.active {
            background: #4a4a4a;
            transform: scale(1.2);
        }

        .close {
            position: absolute;
            top: -18px;
            right: -18px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #bdbdbd;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: bold;
            color: #fff;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0, 0, 0, .2);
            transition: .2s;
        }

        .close:hover {
            background: #9e9e9e;
        }

        .popup-title-row {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
        }

        .gender-icon {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .gender-icon.Female {
            background: #f7c9d6;
            color: #d0537a;
        }

        .gender-icon.Male {
            background: #bfe3f2;
            color: #2e86ab;
        }

        .popup-name {
            font-size: 28px;
            font-weight: 700;
            color: #222;
        }

        .traits {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .trait {
            padding: 8px 18px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: .3px;
        }

        .trait:nth-child(4n+1) { background: #8a9a5b; }
        .trait:nth-child(4n+2) { background: #a9cdd6; color: #2e5f6b; }
        .trait:nth-child(4n+3) { background: #f2a6c1; color: #7a2c46; }
        .trait:nth-child(4n+4) { background: #e0b969; color: #6b4a17; }

        .text {
            color: #2b2b2b;
            font-size: 17px;
            line-height: 1.7;
        }

        .adopt {
            margin-top: 30px;
            width: 100%;
            height: 65px;
            border: none;
            border-radius: 50px;
            background: #d97b3d;
            color: white;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: .5px;
            cursor: pointer;
            transition: .3s;
            box-shadow: 0 10px 20px rgba(217, 123, 61, .35);
        }

        .adopt:hover {
            background: #c5652a;
            transform: translateY(-2px);
        }

        /* =========================================================
           FOOTER (shared, sits at the very bottom of the page)
        ========================================================= */

        .footer {
            position: relative;
            height: 100px;
            overflow: hidden;
            background: radial-gradient(circle at 50% 100%, #F3D79B 200px, transparent 201px) repeat-x;
            background-size: 350px 200px;
        }

        .paw-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 50%;
            height: 50%;
            background-image: url("assets/images/textures/texture_pawprints.png");
            background-repeat: repeat;
            background-size: 50px;
            opacity: 0.15;
        }

        /* =========================================================
           RESPONSIVE - TABLET (max 900px)
        ========================================================= */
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

            .popup-box {
                grid-template-columns: 1fr;
            }

            .popup img {
                height: 320px;
            }

            .popup-name {
                font-size: 22px;
            }

            .pets-title {
                font-size: 30px;
            }
        }

        /* =========================================================
           RESPONSIVE - MOBILE (max 600px)
        ========================================================= */
        @media (max-width: 600px) {

            .site-wrap {
                margin: 15px;
                border-radius: 15px;
            }

            .pets-hero {
                flex-wrap: wrap;
                gap: 10px;
                justify-content: center;
                position: relative;
                bottom: auto;
                padding: 20px;
            }

            .hero {
                padding-bottom: 20px;
            }

            .hill1,
            .hill2,
            .hill3 {
                display: none;
            }

            nav ul {
                gap: 15px;
            }

            nav a {
                font-size: 13px;
                letter-spacing: 1px;
            }

            .btn {
                font-size: 18px;
                padding: 18px 35px;
            }

            .content {
                padding: 20px;
            }

            .pets-page {
                width: 94vw;
                margin-top: 20px;
            }
        }
    </style>
</head>

<body>

    <div id="top"></div>

    <!-- ================= HOMEPAGE ================= -->
    <div class="site-wrap">

        <!-- ----- HEADER ----- -->
        <header>

            <div class="logo">
                <img src="assets/images/logo/Memadopt logo_Official.png">
                <ul>
                    <li>
                        <a href="#top">
                            <h2>MEMADOPT</h2>
                        </a>
                    </li>
                </ul>
            </div>

            <nav>
                <ul>
                    <li><a href="#top" class="active">HOME</a></li>
                    <li><a href="#pets">PETS</a></li>
                    <li><a href="login.php">REGISTER</a></li>
                    <li><a href="#">CONTACT US</a></li>
                </ul>
            </nav>

        </header>

        <!-- ----- HERO ----- -->
        <section class="hero">

            <h1>Helping pets find a <span>new home</span></h1>

            <div class="hill2"></div>
            <div class="hill3"></div>
            <div class="hill1"></div>

            <div class="pets-hero">
                <img src="assets/images/pet_peeking_homepage.png" alt="Peeking Pets">
            </div>

        </section>

        <!-- ----- SUCCESS STORIES + CTA ----- -->
        <div class="content">

            <div class="left">
                <h2>Furries that found their <span>homes</span></h2>
                <div class="gallery">
                    <img src="images/pet1.jpg">
                    <img src="images/pet2.jpg">
                    <img src="images/pet3.jpg">
                </div>
            </div>

            <div class="right">
                <a href="#pets" class="btn">Sign up to Adopt</a>
            </div>

        </div>

    </div>

    <!-- ================= PETS BROWSE SECTION ================= -->
    <section id="pets" class="pets-page">

        <div class="pets-wrap">

            <div class="pets-header">

                <h1 class="pets-title">Find your Furry Friend</h1>

                <div class="controls">

                    <input
                        type="text"
                        id="search"
                        class="search"
                        placeholder="Search pet...">

                    <select class="filter" id="filter">
                        <option value="all">All Pets</option>
                        <option value="Cat">Cats</option>
                        <option value="Dog">Dogs</option>
                        <option value="Hamster">Hamsters</option>
                        <option value="Bird">Birds</option>
                    </select>

                </div>

            </div>

            <div class="grid" id="grid">
                <!-- PETS WILL BE GENERATED HERE -->
            </div>

        </div>

    </section>

    <!-- ================= SHARED FOOTER ================= -->
    <div class="footer">
        <img src="assets/images/textures/texture_pawprints.png" class="paw paw1">
        <img src="assets/images/textures/texture_pawprints.png" class="paw paw2">
        <img src="assets/images/textures/texture_pawprints.png" class="paw paw3">
        <img src="assets/images/textures/texture_pawprints.png" class="paw paw4">
    </div>

    <!-- ================= PET DETAIL POPUP ================= -->
    <div class="popup" id="popup">

        <div class="popup-box">

            <div class="popup-photo">
                <img id="popImg">
                <div class="dots" id="popDots"></div>
            </div>

            <div>

                <div class="close" id="close">✕</div>

                <div class="popup-title-row">
                    <div class="gender-icon" id="popGenderIcon"></div>
                    <h1 class="popup-name" id="popName"></h1>
                </div>

                <div class="traits" id="popTraits"></div>

                <div class="text" id="popDesc"></div>

                <button class="adopt">ADOPT ME!</button>

            </div>

        </div>

    </div>

    <script>
        //========================
        // PET DATA
        //========================

        const pets = [

            {
                name: "Callipso",
                type: "Cat",
                gender: "Female",
                age: "6",
                image: "assets/images/pet_pics/Callipso.png",
                traits: ["Whimsical", "Curious", "Peckish"],
                description: "Wide-eyed, wonderfully weird, and completely full of whimsy! Callipso is a sweet and silly girl looking for a family who appreciates her unique charm (and her love for strawberries). Ready to add some fruity fun to your life? Come meet Callipso!"
            },

            {
                name: "Toulouse",
                type: "Cat",
                gender: "Male",
                age: "7",
                image: "assets/images/pet_pics/Toulouse.png",
                traits: ["Sleepy", "Chill", "Affectionate"],
                description: "Very sleepy."
            },

            {
                name: "Goobert",
                type: "Cat",
                gender: "Male",
                age: "3",
                image: "assets/images/pet_pics/Goobert.png",
                traits: ["Balanced", "Relaxed"],
                description: "Good at balancing things and very relaxed."
            },

            {
                name: "Katya",
                type: "Cat",
                gender: "Female",
                age: "5",
                image: "assets/images/pet_pics/Katya.png",
                traits: ["Sleepy", "Cuddly"],
                description: "Always sleepy."
            },

            {
                name: "Elperro",
                type: "Dog",
                gender: "Male",
                age: "10",
                image: "assets/images/pet_pics/Elperro.png",
                traits: ["Outdoorsy", "Energetic"],
                description: "Very outdoorsy and energetic."
            },

            {
                name: "Courage",
                type: "Dog",
                gender: "Male",
                age: "11",
                image: "assets/images/pet_pics/Courage.png",
                traits: ["Timid", "Loving"],
                description: "Easily frightened but full of heart."
            },

            {
                name: "Cibblers",
                type: "Hamster",
                gender: "Female",
                age: "1",
                image: "assets/images/pet_pics/Cibblers.png",
                traits: ["Active", "Healthy Eater"],
                description: "Enjoys healthy greens and exercise."
            },

            {
                name: "Lina",
                type: "Bird",
                gender: "Female",
                age: "2",
                image: "assets/images/pet_pics/Lina.png",
                traits: ["Musical", "Attention-loving"],
                description: "Likes to sing and loves attention."
            }

        ];

        //========================
        // ELEMENTS
        //========================

        const grid = document.getElementById("grid");
        const popup = document.getElementById("popup");
        const popImg = document.getElementById("popImg");
        const popName = document.getElementById("popName");
        const popGenderIcon = document.getElementById("popGenderIcon");
        const popTraits = document.getElementById("popTraits");
        const popDots = document.getElementById("popDots");
        const popDesc = document.getElementById("popDesc");
        const search = document.getElementById("search");
        const filter = document.getElementById("filter");

        //========================
        // DISPLAY PETS
        //========================

        function display(list) {

            grid.innerHTML = "";

            list.forEach((pet) => {

                const card = document.createElement("div");
                card.className = "card";

                card.innerHTML = `
                    <img src="${pet.image}" alt="${pet.name}">
                    <div class="info">
                        <div class="name">${pet.name}, ${pet.age} • ${pet.gender}</div>
                        <div class="desc">${pet.description}</div>
                    </div>
                `;

                card.addEventListener("click", () => {
                    openPopup(pet);
                });

                grid.appendChild(card);

            });

        }

        display(pets);

        //========================
        // OPEN POPUP
        //========================

        function openPopup(pet) {

            popImg.src = pet.image;
            popName.textContent = `${pet.name}, ${pet.age}`;

            popGenderIcon.textContent = pet.gender === "Female" ? "♀" : "♂";
            popGenderIcon.className = `gender-icon ${pet.gender}`;

            popDesc.textContent = pet.description;

            popTraits.innerHTML = "";

            pet.traits.forEach((trait) => {
                const span = document.createElement("span");
                span.className = "trait";
                span.textContent = trait;
                popTraits.appendChild(span);
            });

            popDots.innerHTML = "";

            const dotCount = 4;

            for (let i = 0; i < dotCount; i++) {
                const dot = document.createElement("div");
                dot.className = "dot" + (i === 0 ? " active" : "");
                popDots.appendChild(dot);
            }

            popup.classList.add("active");

        }

        //========================
        // CLOSE
        //========================

        document.getElementById("close").onclick = () => {
            popup.classList.remove("active");
        };

        popup.onclick = (e) => {
            if (e.target === popup) {
                popup.classList.remove("active");
            }
        };

        //========================
        // SEARCH
        //========================

        search.addEventListener("keyup", filterPets);
        filter.addEventListener("change", filterPets);

        function filterPets() {

            let keyword = search.value.toLowerCase();
            let type = filter.value;

            let filtered = pets.filter(p => {
                let matchName = p.name.toLowerCase().includes(keyword);
                let matchType = (type === "all" || p.type === type);
                return matchName && matchType;
            });

            display(filtered);

        }

        //========================
        // NAV ACTIVE STATE ON SCROLL
        //========================

        const navLinks = document.querySelectorAll("nav a");
        const petsSection = document.getElementById("pets");

        window.addEventListener("scroll", () => {

            const scrollPos = window.scrollY + 100;
            const petsTop = petsSection.offsetTop;

            navLinks.forEach(link => link.classList.remove("active"));

            if (scrollPos >= petsTop) {
                navLinks[1].classList.add("active");
            } else {
                navLinks[0].classList.add("active");
            }

        });
    </script>

</body>

</html>