<?php
session_start();

if (!isset($_SESSION["user_id"]) && !isset($_SESSION["user_email"])) {
    header("Location: ../../app/auth/login.php");
    exit();
}

include_once(__DIR__ . "/../../connection/database.php");

if (isset($_POST["update_category"])) {
    $id = (int) ($_POST["id"] ?? 0);
    $name = trim($_POST["name"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if ($id <= 0 || empty($name)) {
        echo "
            <script>
                alert('Invalid category data!');
                window.location.href = '../../app/dashboard/category.php';
            </script>
        ";
        exit();
    }

    $sql = "UPDATE categories SET name = ?, description = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Database query error: " . $conn->error);
    }

    $stmt->bind_param("ssi", $name, $description, $id);

    if ($stmt->execute()) {
        echo "
            <script>
                alert('Category updated successfully!');
                window.location.href = '../../app/dashboard/category.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Failed to update category!');
                window.location.href = '../../app/dashboard/category.php';
            </script>
        ";
    }

    $stmt->close();
} else {
    header("Location: ../../app/dashboard/category.php");
    exit();
}
