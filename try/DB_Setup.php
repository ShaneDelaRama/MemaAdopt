<?php
//opens/creates the sqlite database file
$db = new SQLite3(__DIR__ . '/pet_adoption.db');

//enable foreign key constraints in sqlite
$db->exec('PRAGMA foreign_keys = ON;');

//Create the logininfo table
$db->exec("CREATE TABLE IF NOT EXISTS logininfo (
    username TEXT PRIMARY KEY,
    password_hash TEXT NOT NULL,
    remember_token TEXT DEFAULT NULL
)");

//create the pets table
$db->exec("CREATE TABLE IF NOT EXISTS pets (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    pet_type TEXT NOT NULL,
    image_path TEXT,
    is_adopted INTEGER DEFAULT 0,
    adopted_by TEXT,
    FOREIGN KEY (adopted_by) REFERENCES logininfo(username) ON DELETE SET NULL
)");

//create the member registration profiles table (based on image)
$db->exec("CREATE TABLE IF NOT EXISTS member_profiles (
    username TEXT PRIMARY KEY,
    household_comp TEXT,
    allergies TEXT,
    owned_before TEXT,
    hours_alone TEXT,
    vet_care TEXT,
    pref_animal TEXT,
    pref_breed TEXT,
    pref_age TEXT,
    other_pref TEXT,
    motivation TEXT,
    FOREIGN KEY(username) REFERENCES logininfo(username) ON DELETE CASCADE
)");
?>