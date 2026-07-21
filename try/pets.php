<?php
require_once 'Auth_Check.php';

// Force login check
if (!isset($_SESSION['username'])) {
    header("Location: loginMain.php");
    exit();
}

// Fetch all available pets from database
$results = $db->query("SELECT * FROM pets WHERE is_adopted = 0");

$db_pets = [];
while ($row = $results->fetchArray(SQLITE3_ASSOC)) {
    $db_pets[] = [
        'id'          => $row['id'],
        'name'        => $row['name'],
        'type'        => $row['pet_type'],
        'image'       => $row['image_path'],
        'gender'      => $row['gender'] ?? 'Unknown',
        'age'         => $row['age'] ?? 'N/A',
        'traits'      => isset($row['traits']) ? explode(',', $row['traits']) : ['Friendly', 'Adoptable'],
        'description' => $row['description'] ?? 'Looking for a loving home!'
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Your Pet</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: #f6d992; min-height: 100vh; padding: 40px 20px; }

        .pets-wrap { width: 92%; max-width: 1500px; margin: auto; }
        .pets-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 40px; }
        
        /* HEADER TITLE CONTAINER FOR HOME BUTTON & TITLE */
        .title-container { display: flex; align-items: center; gap: 20px; }
        .pets-title { font-size: 40px; font-weight: 700; color: #222; }

        /* HOME BUTTON STYLING */
        .btn-home {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 24px;
            height: 50px;
            background-color: #d97b3d;
            color: #ffffff;
            text-decoration: none;
            font-size: 16px;
            font-weight: 600;
            border-radius: 50px;
            box-shadow: 0 10px 25px rgba(0,0,0,.1);
            transition: background-color .3s, transform .2s;
        }
        .btn-home:hover {
            background-color: #c5652a;
            transform: translateY(-2px);
        }

        .controls { display: flex; align-items: center; gap: 15px; }
        .search { width: 270px; height: 50px; border: none; outline: none; padding-left: 20px; border-radius: 50px; font-size: 16px; box-shadow: 0 10px 25px rgba(0,0,0,.1); }
        .filter { height: 50px; padding: 0 20px; border: none; border-radius: 50px; font-size: 16px; cursor: pointer; box-shadow: 0 10px 25px rgba(0,0,0,.1); }

        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px; }
        .card { background: white; border-radius: 15px; overflow: hidden; cursor: pointer; transition: .3s; box-shadow: 0 8px 20px rgba(0,0,0,.15); }
        .card:hover { transform: translateY(-8px); }
        .card img { width: 100%; height: 280px; object-fit: cover; display: block; }
        .info { padding: 15px; }
        .name { font-size: 20px; font-weight: 700; margin-bottom: 5px; }
        .desc { color: #555; font-size: 14px; }

        /* ================= POPUP STYLES ================= */
        .popup { position: fixed; top: 0; left: 0; width: 100%; height: 100vh; background: rgba(0,0,0,.65); display: none; justify-content: center; align-items: center; z-index: 999; padding: 20px; }
        .popup.active { display: flex; }
        .popup-box { width: 100%; max-width: 900px; background: #fdecc0; border-radius: 30px; padding: 30px; display: grid; grid-template-columns: 320px 1fr; gap: 30px; position: relative; animation: popup .3s ease-out; }
        @keyframes popup { from { transform: scale(.8); opacity: 0; } to { transform: scale(1); opacity: 1; } }

        .popup-photo img { width: 100%; height: 380px; object-fit: cover; border-radius: 20px; }
        .close { position: absolute; top: -15px; right: -15px; width: 40px; height: 40px; border-radius: 50%; background: #bdbdbd; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: bold; color: #fff; cursor: pointer; }
        
        .popup-title-row { display: flex; align-items: center; gap: 12px; margin-bottom: 15px; }
        .gender-icon { width: 34px; height: 34px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 18px; font-weight: bold; }
        .gender-icon.Female { background: #f7c9d6; color: #d0537a; }
        .gender-icon.Male { background: #bfe3f2; color: #2e86ab; }
        .popup-name { font-size: 28px; font-weight: 700; color: #222; }

        .traits { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 20px; }
        .trait { padding: 6px 16px; border-radius: 50px; font-size: 12px; font-weight: 600; color: #fff; text-transform: uppercase; background: #8a9a5b; }

        .text { color: #2b2b2b; font-size: 15px; line-height: 1.6; }
        .adopt { margin-top: 25px; width: 100%; height: 55px; border: none; border-radius: 50px; background: #d97b3d; color: white; font-size: 20px; font-weight: 700; cursor: pointer; transition: .3s; }
        .adopt:hover { background: #c5652a; transform: translateY(-2px); }

        @media (max-width: 768px) {
            .popup-box { grid-template-columns: 1fr; }
            .popup-photo img { height: 250px; }
            .title-container { flex-direction: column; align-items: flex-start; gap: 10px; }
        }
    </style>
</head>
<body>

    <div class="pets-wrap">
        <div class="pets-header">
            <!-- TITLE & HOME BUTTON COMBINED -->
            <div class="title-container">
                <a href="homepage.php" class="btn-home">← HOME</a>
                <h1 class="pets-title">Find your Furry Friend</h1>
            </div>

            <div class="controls">
                <input type="text" id="search" class="search" placeholder="Search pet...">
                <select class="filter" id="filter">
                    <option value="all">All Pets</option>
                    <option value="Cat">Cats</option>
                    <option value="Dog">Dogs</option>
                    <option value="Hamster">Hamsters</option>
                    <option value="Bird">Birds</option>
                    <option value="Fox">Fox</option>
                </select>
            </div>
        </div>

        <div class="grid" id="grid"></div>
    </div>

    <!-- POPUP MODAL -->
    <div class="popup" id="popup">
        <div class="popup-box">
            <div class="close" id="close">✕</div>
            <div class="popup-photo">
                <img id="popImg" src="" alt="Pet Image">
            </div>
            <div>
                <div class="popup-title-row">
                    <div class="gender-icon" id="popGenderIcon"></div>
                    <h1 class="popup-name" id="popName"></h1>
                </div>
                <div class="traits" id="popTraits"></div>
                <div class="text" id="popDesc"></div>

                <form action="Adopt.php" method="POST">
                    <input type="hidden" name="pet_id" id="popPetId">
                    <button type="submit" class="adopt">ADOPT ME!</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Pass database array from PHP directly to JS
        const pets = <?= json_encode($db_pets); ?>;

        const grid = document.getElementById("grid");
        const popup = document.getElementById("popup");
        const popImg = document.getElementById("popImg");
        const popName = document.getElementById("popName");
        const popGenderIcon = document.getElementById("popGenderIcon");
        const popTraits = document.getElementById("popTraits");
        const popDesc = document.getElementById("popDesc");
        const popPetId = document.getElementById("popPetId");
        const search = document.getElementById("search");
        const filter = document.getElementById("filter");

        // Display pet cards
        function display(list) {
            grid.innerHTML = "";
            if (list.length === 0) {
                grid.innerHTML = "<p style='grid-column: 1/-1; text-align:center;'>No pets found.</p>";
                return;
            }
            list.forEach((pet) => {
                const card = document.createElement("div");
                card.className = "card";
                card.innerHTML = `
                    <img src="${pet.image}" alt="${pet.name}">
                    <div class="info">
                        <div class="name">${pet.name}</div>
                        <div class="desc">Type: ${pet.type}</div>
                    </div>
                `;
                card.addEventListener("click", () => openPopup(pet));
                grid.appendChild(card);
            });
        }

        display(pets);

        // Open Modal Details
        function openPopup(pet) {
            popImg.src = pet.image;
            popName.textContent = pet.name;
            popPetId.value = pet.id;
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

            popup.classList.add("active");
        }

        // Close Modal Handlers
        document.getElementById("close").onclick = () => popup.classList.remove("active");
        popup.onclick = (e) => { if (e.target === popup) popup.classList.remove("active"); };

        // Search and Filter Listeners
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