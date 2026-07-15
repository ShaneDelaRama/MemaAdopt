<?php
require_once 'DB_Setup.php';

$pets_to_add = [
    ['name' => 'Tweety',  'type' => 'Bird', 'image' => 'Peet Pics/Birb1.jpg'],
    ['name' => 'Sky',     'type' => 'Bird', 'image' => 'Peet Pics/Birb2.jpg'],
    ['name' => 'Sunny',   'type' => 'Bird', 'image' => 'Peet Pics/Birb3.jpg'],
    ['name' => 'Kiwi',    'type' => 'Bird', 'image' => 'Peet Pics/Birb4.jpg'],
    ['name' => 'Luna',    'type' => 'Cat',  'image' => 'Peet Pics/Cat1.jpg'],
    ['name' => 'Oliver',  'type' => 'Cat',  'image' => 'Peet Pics/Cat2.jpg'],
    ['name' => 'Bella',   'type' => 'Cat',  'image' => 'Peet Pics/Cat3.jpg'],
    ['name' => 'Leo',     'type' => 'Cat',  'image' => 'Peet Pics/Cat4.jpg'],
    ['name' => 'Chloe',   'type' => 'Cat',  'image' => 'Peet Pics/Cat5.jpg'],
    ['name' => 'Milo',    'type' => 'Cat',  'image' => 'Peet Pics/Cat6.jpg'],
    ['name' => 'Nala',    'type' => 'Cat',  'image' => 'Peet Pics/Cat7.jpg'],
    ['name' => 'Simba',   'type' => 'Cat',  'image' => 'Peet Pics/Cat8.jpg'],
    ['name' => 'Max',     'type' => 'Dog',  'image' => 'Peet Pics/Dog1.jpg'],
    ['name' => 'Charlie', 'type' => 'Dog',  'image' => 'Peet Pics/Dog2.jpg'],
    ['name' => 'Daisy',   'type' => 'Dog',  'image' => 'Peet Pics/Dog3.jpg'],
    ['name' => 'Buddy',   'type' => 'Dog',  'image' => 'Peet Pics/Dog4.jpg'],
    ['name' => 'Rocky',   'type' => 'Dog',  'image' => 'Peet Pics/Dog5.jpg'],
    ['name' => 'Todd',    'type' => 'Fox',  'image' => 'Peet Pics/Fox1.jpg'],
    ['name' => 'Robin',   'type' => 'Fox',  'image' => 'Peet Pics/Fox2.jpg'],
    ['name' => 'Vixey',   'type' => 'Fox',  'image' => 'Peet Pics/Fox3.jpg'],
    ['name' => 'Finn',    'type' => 'Fox',  'image' => 'Peet Pics/Fox4.jpg'],
    ['name' => 'Peanut',  'type' => 'Hamster', 'image' => 'Peet Pics/Ham1.jpg'],
    ['name' => 'Cheeks',  'type' => 'Hamster', 'image' => 'Peet Pics/Ham2.jpg'],
    ['name' => 'Nibbles', 'type' => 'Hamster', 'image' => 'Peet Pics/Ham3.jpg'],
    ['name' => 'Biscuit', 'type' => 'Hamster', 'image' => 'Peet Pics/Ham4.jpg']
];

$stmt = $db->prepare("INSERT INTO pets (name, pet_type, image_path, is_adopted) VALUES (:name, :type, :image, 0)");

$inserted = 0;
foreach ($pets_to_add as $pet) {
    //preventing dups
    $check = $db->prepare("SELECT id FROM pets WHERE image_path = :image");
    $check->bindValue(':image', $pet['image'], SQLITE3_TEXT);
    if (!$check->execute()->fetchArray()) {
        $stmt->bindValue(':name', $pet['name'], SQLITE3_TEXT);
        $stmt->bindValue(':type', $pet['type'], SQLITE3_TEXT);
        $stmt->bindValue(':image', $pet['image'], SQLITE3_TEXT);
        $stmt->execute();
        $inserted++;
    }
}
echo "Database populated successfully! Added $inserted pets.";
?>