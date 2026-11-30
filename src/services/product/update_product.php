<?php
session_start();

if (!isset($_SESSION["user_id"]) && !isset($_SESSION["user_email"])) {
    header("Location: ../../app/auth/login.php");
    exit();
}

include_once(__DIR__ . "/../../connection/database.php");

if (isset($_POST["update_product"])) {
    $id = (int) ($_POST["id"] ?? 0);
    $name = trim($_POST["name"] ?? "");
    $categoryId = !empty($_POST["category_id"]) ? (int) $_POST["category_id"] : null;
    $price = (float) ($_POST["price"] ?? 0);
    $description = trim($_POST["description"] ?? "");
    $imageName = trim($_POST["existing_image"] ?? "");

    if ($id <= 0 || empty($name)) {
        echo "
            <script>
                alert('Invalid product data!');
                window.location.href = '../../app/dashboard/product.php';
            </script>
        ";
        exit();
    }

    // Handle new image upload if provided
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] === UPLOAD_ERR_OK) {
        $allowedExt = ["jpg", "jpeg", "png", "gif", "webp"];
        $ext = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowedExt)) {
            echo "
                <script>
                    alert('Only JPG, JPEG, PNG, GIF, and WEBP images are allowed!');
                    window.location.href = '../../app/dashboard/product.php';
                </script>
            ";
            exit();
        }

        $uploadDir = __DIR__ . "/../../uploads/products/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $newImageName = time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "_", basename($_FILES["image"]["name"]));
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $uploadDir . $newImageName)) {
            // Remove old image file if it exists
            if (!empty($imageName) && file_exists($uploadDir . $imageName)) {
                unlink($uploadDir . $imageName);
            }
            $imageName = $newImageName;
        }
    }

    $sql = "UPDATE products SET category_id = ?, name = ?, price = ?, image = ?, description = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Database query error: " . $conn->error);
    }

    $stmt->bind_param("isdssi", $categoryId, $name, $price, $imageName, $description, $id);

    if ($stmt->execute()) {
        echo "
            <script>
                alert('Product updated successfully!');
                window.location.href = '../../app/dashboard/product.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Failed to update product!');
                window.location.href = '../../app/dashboard/product.php';
            </script>
        ";
    }

    $stmt->close();
} else {
    header("Location: ../../app/dashboard/product.php");
    exit();
}
