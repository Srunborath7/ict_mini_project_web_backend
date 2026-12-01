<?php

class Database
{
    private ?mysqli $conn = null;
    private array $config;

    public function __construct(?array $config = null)
    {
        $this->config = $config ?? require __DIR__ . "/../config/config.php";
        $this->connect();
    }

    private function connect(): void
    {
        $host = $this->config["db"]["host"];
        $user = $this->config["db"]["user"];
        $password = $this->config["db"]["password"];
        $db = $this->config["db"]["name"];

        try {
            // Connect to MySQL server first so we can auto-create the database if missing
            $this->conn = mysqli_connect($host, $user, $password);
            if (!$this->conn) {
                die("Connection failed: " . mysqli_connect_error());
            }

            // Create database if it does not exist, then select it
            $this->conn->query("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $this->conn->select_db($db);

            $this->runMigrations();
        } catch (Exception $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }

    private function runMigrations(): void
    {
        $migrationFiles = glob(__DIR__ . "/../migrations/*.php");
        if ($migrationFiles === false) {
            return;
        }

        sort($migrationFiles);
        foreach ($migrationFiles as $file) {
            $sql = require $file;
            if (is_string($sql) && trim($sql) !== "") {
                if (!$this->conn->query($sql)) {
                    die("Migration failed (" . basename($file) . "): " . $this->conn->error);
                }
            }
        }
    }

    public function getConnection(): mysqli
    {
        return $this->conn;
    }
}

require_once __DIR__ . "/../config/helper.php";
require_once __DIR__ . "/../services/Auth.php";
require_once __DIR__ . "/../services/Dashboard.php";
require_once __DIR__ . "/../services/Category.php";
require_once __DIR__ . "/../services/Product.php";

$database = new Database();
$conn = $database->getConnection();
