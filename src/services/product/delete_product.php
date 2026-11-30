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
            alert('Invalid product ID!');
            window.location.href = '../../app/dashboard/product.php';
        </script>
    ";
    exit();
}

// Fetch existing image so we can remove the file after deleting the record
$imgStmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
$oldImage = "";
if ($imgStmt) {
    $imgStmt->bind_param("i", $id);
    $imgStmt->execute();
    $res = $imgStmt->get_result();
    if ($res && $row = $res->fetch_assoc()) {
        $oldImage = $row["image"] ?? "";
    }
    $imgStmt->close();
}

$sql = "DELETE FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database query error: " . $conn->error);
}

$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    if (!empty($oldImage)) {
        $filePath = __DIR__ . "/../../uploads/products/" . $oldImage;
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    echo "
        <script>
            alert('Product deleted successfully!');
            window.location.href = '../../app/dashboard/product.php';
        </script>
    ";
} else {
    echo "
        <script>
            alert('Failed to delete product!');
            window.location.href = '../../app/dashboard/product.php';
        </script>
    ";
}

$stmt->close();
