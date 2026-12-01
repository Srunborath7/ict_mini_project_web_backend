<?php

class Product
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function findById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE id = ?");
        if (!$stmt) {
            return null;
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = ($result && $result->num_rows > 0) ? $result->fetch_assoc() : null;
        $stmt->close();

        return $row;
    }

    public function findAllWithCategory()
    {
        $rows = [];
        $sql = "SELECT p.*, c.name AS category_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                ORDER BY p.id DESC";
        $result = $this->conn->query($sql);
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
        }
        return $rows;
    }

    public function findRecentWithCategory($limit = 5)
    {
        $rows = [];
        $sql = "SELECT p.*, c.name AS category_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                ORDER BY p.id DESC
                LIMIT ?";
        $stmt = $this->conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("i", $limit);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $rows[] = $row;
                }
            }
            $stmt->close();
        }
        return $rows;
    }

    public function create($categoryId, $name, $price, $image, $description)
    {
        $stmt = $this->conn->prepare("INSERT INTO products (category_id, name, price, image, description) VALUES (?, ?, ?, ?, ?)");
        if (!$stmt) {
            die("Database query error: " . $this->conn->error);
        }

        $stmt->bind_param("isdss", $categoryId, $name, $price, $image, $description);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    public function update($id, $categoryId, $name, $price, $image, $description)
    {
        $stmt = $this->conn->prepare("UPDATE products SET category_id = ?, name = ?, price = ?, image = ?, description = ? WHERE id = ?");
        if (!$stmt) {
            die("Database query error: " . $this->conn->error);
        }

        $stmt->bind_param("isdssi", $categoryId, $name, $price, $image, $description, $id);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    public function deleteWithImage($id, $uploadDir)
    {
        $product = $this->findById($id);
        $oldImage = $product["image"] ?? "";

        $stmt = $this->conn->prepare("DELETE FROM products WHERE id = ?");
        if (!$stmt) {
            die("Database query error: " . $this->conn->error);
        }

        $stmt->bind_param("i", $id);
        $success = $stmt->execute();
        $stmt->close();

        if ($success && !empty($oldImage)) {
            $filePath = rtrim($uploadDir, "/") . "/" . $oldImage;
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        return $success;
    }

    public function uploadImage($file, $uploadDir, $oldImage = null)
    {
        if (($file["error"] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return ["success" => true, "filename" => $oldImage, "error" => null];
        }

        $allowedExt = ["jpg", "jpeg", "png", "gif", "webp"];
        $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowedExt)) {
            return [
                "success" => false,
                "filename" => $oldImage,
                "error" => "Only JPG, JPEG, PNG, GIF, and WEBP images are allowed!"
            ];
        }

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $newImageName = time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "_", basename($file["name"]));
        $destination = rtrim($uploadDir, "/") . "/" . $newImageName;

        if (!move_uploaded_file($file["tmp_name"], $destination)) {
            return [
                "success" => false,
                "filename" => $oldImage,
                "error" => "Failed to upload image!"
            ];
        }

        if (!empty($oldImage)) {
            $oldPath = rtrim($uploadDir, "/") . "/" . $oldImage;
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }

        return ["success" => true, "filename" => $newImageName, "error" => null];
    }
}
