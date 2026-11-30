<?php
$config = require __DIR__ . "/../config/config.php";

$host = $config["db"]["host"];
$user = $config["db"]["user"];
$password = $config["db"]["password"];
$db = $config["db"]["name"];

try {
    // Connect to MySQL server first so we can auto-create the database if missing
    $conn = mysqli_connect($host, $user, $password);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Create database if it does not exist, then select it
    $conn->query("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $conn->select_db($db);

    // Run auto-migration files from src/migrations/*.php
    $migrationFiles = glob(__DIR__ . "/../migrations/*.php");
    if ($migrationFiles !== false) {
        sort($migrationFiles);
        foreach ($migrationFiles as $file) {
            $sql = require $file;
            if (is_string($sql) && trim($sql) !== "") {
                if (!$conn->query($sql)) {
                    die("Migration failed (" . basename($file) . "): " . $conn->error);
                }
            }
        }
    }
} catch (Exception $e) {
    die("Connection failed: " . $e->getMessage());
}
