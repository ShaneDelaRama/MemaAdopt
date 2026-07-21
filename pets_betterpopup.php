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


        /*----- image + carousel -----*/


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


        /*----- close button -----*/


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


        /*----- title row -----*/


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


        /*----- traits -----*/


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


        /*----- description -----*/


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


        /*=========================
RESPONSIVE
==========================*/


        @media(max-width:900px) {


            .popup-box {


                grid-template-columns: 1fr;


            }


            .popup img {


                height: 320px;


            }


            .popup-name {


                font-size: 22px;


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
                traits: ["Whimsical", "Curious", "Peckish"],
                description: "Wide-eyed, wonderfully weird, and completely full of whimsy! Callipso is a sweet and silly girl looking for a family who appreciates her unique charm (and her love for strawberries). Ready to add some fruity fun to your life? Come meet Callipso!"
            },


            {
                name: "Toulouse",
                type: "Cat",
                gender: "Male",
                age: "7",
                image: "images/Toulouse.png",
                traits: ["Sleepy", "Chill", "Affectionate"],
                description: "Very sleepy."
            },


            {
                name: "Goobert",
                type: "Cat",
                gender: "Male",
                age: "3",
                image: "images/Goobert.png",
                traits: ["Balanced", "Relaxed"],
                description: "Good at balancing things and very relaxed."
            },


            {
                name: "Katya",
                type: "Cat",
                gender: "Female",
                age: "5",
                image: "images/Katya.png",
                traits: ["Sleepy", "Cuddly"],
                description: "Always sleepy."
            },


            {
                name: "Elperro",
                type: "Dog",
                gender: "Male",
                age: "10",
                image: "images/Elperro.png",
                traits: ["Outdoorsy", "Energetic"],
                description: "Very outdoorsy and energetic."
            },


            {
                name: "Courage",
                type: "Dog",
                gender: "Male",
                age: "11",
                image: "images/Courage.png",
                traits: ["Timid", "Loving"],
                description: "Easily frightened but full of heart."
            },


            {
                name: "Cibblers",
                type: "Hamster",
                gender: "Female",
                age: "1",
                image: "images/Cibblers.png",
                traits: ["Active", "Healthy Eater"],
                description: "Enjoys healthy greens and exercise."
            },


            {
                name: "Lina",
                type: "Bird",
                gender: "Female",
                age: "2",
                image: "images/Lina.png",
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


                <div class="name">
                    ${pet.name}, ${pet.age} • ${pet.gender}
                </div>


                <div class="desc">
                    ${pet.description}
                </div>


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
    </script>


</body>


</html>

