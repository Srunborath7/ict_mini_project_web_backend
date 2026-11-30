<?php
session_start();

if (!isset($_SESSION["user_id"]) && !isset($_SESSION["user_email"])) {
    header("Location: ../../app/auth/login.php");
    exit();
}

include(__DIR__ . "/../../connection/database.php");

if (isset($_POST["create_category"])) {
    $name = trim($_POST["name"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if (empty($name)) {
        echo "
            <script>
                alert('Category name is required!');
                window.location.href = '../../app/dashboard/category.php';
            </script>
        ";
        exit();
    }

    $sql = "INSERT INTO categories (name, description) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Database query error: " . $conn->error);
    }

    $stmt->bind_param("ss", $name, $description);

    if ($stmt->execute()) {
        echo "
            <script>
                alert('Category created successfully!');
                window.location.href = '../../app/dashboard/category.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Failed to create category!');
                window.location.href = '../../app/dashboard/category.php';
            </script>
        ";
    }

    $stmt->close();
} else {
    header("Location: ../../app/dashboard/category.php");
    exit();
}
