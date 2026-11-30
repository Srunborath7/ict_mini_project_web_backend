<?php

/**
 * Automatically creates required tables if they do not exist.
 */
function runMigrations(mysqli $conn): void
{
    $migrations = [
        "users" => "
            CREATE TABLE IF NOT EXISTS users (
                id INT(11) AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(50) NOT NULL,
                email VARCHAR(100) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                update_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )
        ",
        // Add more tables here as your project grows, e.g.:
        // "products" => "CREATE TABLE IF NOT EXISTS products (...)"
    ];

    foreach ($migrations as $table => $sql) {
        if (!$conn->query($sql)) {
            die("Migration failed for table '$table': " . $conn->error);
        }
    }
}
