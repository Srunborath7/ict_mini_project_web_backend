<?php
session_start();

if (!isset($_SESSION["user_id"]) && !isset($_SESSION["user_email"])) {
    header("Location: ../../app/auth/login.php");
    exit();
}

include_once(__DIR__ . "/../../connection/database.php");

$id = (int) ($_POST["id"] ?? $_GET["id"] ?? 0);

if ($id <= 0) {
    echo "
        <script>
            alert('Invalid category ID!');
            window.location.href = '../../app/dashboard/category.php';
        </script>
    ";
    exit();
}

$sql = "DELETE FROM categories WHERE id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database query error: " . $conn->error);
}

$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "
        <script>
            alert('Category deleted successfully!');
            window.location.href = '../../app/dashboard/category.php';
        </script>
    ";
} else {
    echo "
        <script>
            alert('Failed to delete category!');
            window.location.href = '../../app/dashboard/category.php';
        </script>
    ";
}

$stmt->close();
