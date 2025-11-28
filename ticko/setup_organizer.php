<?php
require_once 'db_connect.php';

try {
    // Add organizer_id column
    $sql = "ALTER TABLE events ADD COLUMN organizer_id INT NULL";
    $pdo->exec($sql);
    echo "Successfully added 'organizer_id' column to 'events' table.<br>";
} catch (PDOException $e) {
    echo "Note: 'organizer_id' column might already exist. Error: " . $e->getMessage() . "<br>";
}

try {
    // Add image_url column if it doesn't exist (it was used in get_event.php but might not be in schema)
    $sql = "ALTER TABLE events ADD COLUMN image_url VARCHAR(255) NULL";
    $pdo->exec($sql);
    echo "Successfully added 'image_url' column to 'events' table.<br>";
} catch (PDOException $e) {
    echo "Note: 'image_url' column might already exist.<br>";
}

echo "Database schema update complete.";
?>
