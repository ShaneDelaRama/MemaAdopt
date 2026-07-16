<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MEMADOPT</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            width: 100%;
            min-height: 100vh;
            background: #ececec;
            overflow-x: hidden;
        }

        /*===============================
MAIN BACKGROUND
================================*/
        .main {

            width: 98vw;
            min-height: 97vh;

            margin: 1.5vh auto;

            background-color: #f6d992;

            background-image: url("images/texture_pawprints.png");

            background-repeat: no-repeat;

            background-size: 3000px;

            background-position: center;

            border-radius: 40px;

            overflow: hidden;

            position: relative;

        }

        /*===============================
SCALLOPS TOP
================================*/

        .main::before {

            content: "";

            position: absolute;

            top: -70px;
            left: 0;

            width: 100%;
            height: 140px;

            background:
                radial-gradient(circle at 50% 100%, transparent 90px, #ffffff 91px);

            background-size: 170px 140px;

            background-repeat: repeat-x;

        }

        /*===============================
SCALLOPS BOTTOM
================================*/

        .main::after {

            content: "";

            position: absolute;

            bottom: -70px;
            left: 0;

            width: 100%;
            height: 140px;

            background:
                radial-gradient(circle at 50% 0%, transparent 90px, #ffffff 91px);

            background-size: 170px 140px;

            background-repeat: repeat-x;

        }



        /*============================
CONTAINER
============================*/

        .container {

            width: 92%;
            max-width: 1500px;

            margin: auto;

            padding-top: 55px;


            position: relative;

            z-index: 2;

        }

        /*============================
HEADER
============================*/

        .header {

            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;

            margin-bottom: 40px;

        }

        .title {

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

        /*============================
BACK BUTTON
============================*/

        .back-btn {

            display: flex;
            align-items: center;
            justify-content: center;

            text-decoration: none;

            width: 180px;
            height: 50px;

            background: #ff9f43;
            color: #fff;

            font-weight: 700;

            border-radius: 50px;

            box-shadow: 0 8px 20px rgba(0, 0, 0, .15);

            transition: .3s;

        }

        .back-btn:hover {

            background: #ff7f11;

            transform: translateY(-3px);

        }

        /*=========================
GRID
==========================*/
        .grid {

            display: grid;

            grid-template-columns: repeat(4, 350px);

            justify-content: center;

            gap: 30px;

            padding-bottom: 90px;

        }

        /*=========================
CARD
==========================*/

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

        /*============================
POPUP
============================*/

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
            max-width: 1100px;

            background: #fff3d8;

            border-radius: 35px;

            padding: 35px;

            display: grid;

            grid-template-columns: 380px 1fr;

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

        .popup-title {

            display: flex;

            flex-direction: column;

            align-items: flex-start;

            gap: 12px;

        }

        .popup img {

            width: 100%;
            height: 520px;

            object-fit: cover;

            border-radius: 20px;

        }

        .close {

            position: absolute;

            top: 25px;
            right: 25px;

            font-size: 40px;

            cursor: pointer;

            font-weight: bold;

            color: #d07b3d;

        }

        .ribbon {

            background: #ff7b2d;

            color: #fff;

            font-size: 52px;

            font-weight: 800;

            padding: 10px 35px;

            display: inline-block;

            clip-path: polygon(0 0, 100% 0, 100% 75%, 88% 100%, 0 100%);

        }

        .gender {

            font-size: 36px;

            padding: 8px 28px;

        }

        .gender {

            font-size: 36px;

        }

        .text {

            background: #d88249;

            color: white;

            padding: 30px;

            border-radius: 30px;

            font-size: 25px;

            line-height: 1.6;

            margin-top: 25px;

        }

        .adopt {

            margin-top: 30px;

            width: 100%;

            height: 70px;

            border: none;

            border-radius: 50px;

            background: #ff8d38;

            color: white;

            font-size: 30px;

            font-weight: bold;

            cursor: pointer;

            transition: .3s;

        }

        .adopt:hover {

            background: #ff6e14;

        }

        .header {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 40px;

            flex-wrap: wrap;

            gap: 20px;

        }

        .controls {

            display: flex;

            align-items: center;

            gap: 15px;

        }

        /*=========================
RESPONSIVE
==========================*/

        @media(max-width:900px) {

            .popup-box {

                grid-template-columns: 1fr;

            }

            .popup img {

                height: 380px;

            }

            .ribbon {

                font-size: 34px;

            }

            .text {

                font-size: 18px;

            }

            .title {

                font-size: 30px;

            }

        }
    </style>

</head>

<body>

    <div class="main">

        <div class="container">

            <div class="header">


                <a href="Homepage.php" class="back-btn">
                    Back to Home
                </a>

                <h1 class="title">Find your Furry Friend</h1>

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

    </div>

    <div class="popup" id="popup">

        <div class="popup-box">

            <div>

                <img id="popImg">

            </div>

            <div>

                <div class="close" id="close">✕</div>

                <div class="popup-title">

                    <h1 class="ribbon" id="popName"></h1>

                    <h2 class="ribbon gender" id="popGender"></h2>

                </div>

                <div class="text" id="popDesc"></div>

                <button class="adopt">

                    ADOPT ME!

                </button>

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
                image: "images/Callipso.png",
                description: "Loves strawberries, wide-eyed and full of whimsy."
            },

            {
                name: "Toulouse",
                type: "Cat",
                gender: "Male",
                age: "7",
                image: "images/Toulouse.png",
                description: "Very sleepy."
            },

            {
                name: "Goobert",
                type: "Cat",
                gender: "Male",
                age: "3",
                image: "images/Goobert.png",
                description: "Good at balancing things and very relaxed."
            },

            {
                name: "Katya",
                type: "Cat",
                gender: "Female",
                age: "5",
                image: "images/Katya.png",
                description: "Always sleepy."
            },

            {
                name: "Elperro",
                type: "Dog",
                gender: "Male",
                age: "10",
                image: "images/Elperro.png",
                description: "Very outdoorsy and energetic."
            },

            {
                name: "Courage",
                type: "Dog",
                gender: "Male",
                age: "11",
                image: "images/Courage.png",
                description: "Easily frightened but full of heart."
            },

            {
                name: "Cibblers",
                type: "Hamster",
                gender: "Female",
                age: "1",
                image: "images/Cibblers.png",
                description: "Enjoys healthy greens and exercise."
            },

            {
                name: "Lina",
                type: "Bird",
                gender: "Female",
                age: "2",
                image: "images/Lina.png",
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

        const popGender = document.getElementById("popGender");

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

                <div class="name">
                    ${pet.name}, ${pet.age} • ${pet.gender}
                </div>

                <div class="desc">
                    ${pet.description}
                </div>

            </div>

        `;

                card.addEventListener("click", () => {

                    popImg.src = pet.image;
                    popName.textContent = `${pet.name}, ${pet.age}`;
                    popGender.textContent = pet.gender;
                    popDesc.textContent = pet.description;

                    popup.classList.add("active");

                });

                grid.appendChild(card);

            });

        }

        display(pets);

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
    </script>

</body>

</html>