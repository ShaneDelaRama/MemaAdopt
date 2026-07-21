<?php
require_once 'DB_Setup.php';

$pets_to_add = [
    ['name' => 'Tweety',  'type' => 'Bird', 'image' => 'Peet Pics/Birb1.jpeg'],
    ['name' => 'Sky',     'type' => 'Bird', 'image' => 'Peet Pics/Birb2.jpeg'],
    ['name' => 'Sunny',   'type' => 'Bird', 'image' => 'Peet Pics/Birb3.jpeg'],
    ['name' => 'Kiwi',    'type' => 'Bird', 'image' => 'Peet Pics/Birb4.jpeg'],
    ['name' => 'Luna',    'type' => 'Cat',  'image' => 'Peet Pics/Cat1.jpeg'],
    ['name' => 'Oliver',  'type' => 'Cat',  'image' => 'Peet Pics/Cat2.jpeg'],
    ['name' => 'Bella',   'type' => 'Cat',  'image' => 'Peet Pics/Cat3.jpeg'],
    ['name' => 'Leo',     'type' => 'Cat',  'image' => 'Peet Pics/Cat4.jpeg'],
    ['name' => 'Chloe',   'type' => 'Cat',  'image' => 'Peet Pics/Cat5.jpeg'],
    ['name' => 'Milo',    'type' => 'Cat',  'image' => 'Peet Pics/Cat6.jpeg'],
    ['name' => 'Nala',    'type' => 'Cat',  'image' => 'Peet Pics/Cat7.jpeg'],
    ['name' => 'Simba',   'type' => 'Cat',  'image' => 'Peet Pics/Cat8.jpeg'],
    ['name' => 'Max',     'type' => 'Dog',  'image' => 'Peet Pics/Dog1.jpeg'],
    ['name' => 'Charlie', 'type' => 'Dog',  'image' => 'Peet Pics/Dog2.jpeg'],
    ['name' => 'Daisy',   'type' => 'Dog',  'image' => 'Peet Pics/Dog3.jpeg'],
    ['name' => 'Buddy',   'type' => 'Dog',  'image' => 'Peet Pics/Dog4.jpeg'],
    ['name' => 'Rocky',   'type' => 'Dog',  'image' => 'Peet Pics/Dog5.jpeg'],
    ['name' => 'Todd',    'type' => 'Fox',  'image' => 'Peet Pics/Fox1.jpeg'],
    ['name' => 'Robin',   'type' => 'Fox',  'image' => 'Peet Pics/Fox2.jpeg'],
    ['name' => 'Vixey',   'type' => 'Fox',  'image' => 'Peet Pics/Fox3.jpeg'],
    ['name' => 'Finn',    'type' => 'Fox',  'image' => 'Peet Pics/Fox4.jpeg'],
    ['name' => 'Peanut',  'type' => 'Hamster', 'image' => 'Peet Pics/Ham1.jpeg'],
    ['name' => 'Cheeks',  'type' => 'Hamster', 'image' => 'Peet Pics/Ham2.jpeg'],
    ['name' => 'Nibbles', 'type' => 'Hamster', 'image' => 'Peet Pics/Ham3.jpeg'],
    ['name' => 'Biscuit', 'type' => 'Hamster', 'image' => 'Peet Pics/Ham4.jpeg']
];

$stmt = $db->prepare("INSERT INTO pets (name, pet_type, image_path, is_adopted) VALUES (:name, :type, :image, 0)");

$inserted = 0;
foreach ($pets_to_add as $pet) {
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