<?php

class Category
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function findAll($orderBy = "id DESC")
    {
        $rows = [];
        $result = $this->conn->query("SELECT * FROM categories ORDER BY {$orderBy}");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
        }
        return $rows;
    }

    public function countToday()
    {
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM categories WHERE DATE(created_at) = CURDATE()");
        if ($result && $row = $result->fetch_assoc()) {
            return (int) $row["total"];
        }
        return 0;
    }

    public function findRecent($limit = 5)
    {
        $rows = [];
        $stmt = $this->conn->prepare("SELECT * FROM categories ORDER BY id DESC LIMIT ?");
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

    public function create($name, $description)
    {
        $stmt = $this->conn->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        if (!$stmt) {
            die("Database query error: " . $this->conn->error);
        }

        $stmt->bind_param("ss", $name, $description);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    public function update($id, $name, $description)
    {
        $stmt = $this->conn->prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?");
        if (!$stmt) {
            die("Database query error: " . $this->conn->error);
        }

        $stmt->bind_param("ssi", $name, $description, $id);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM categories WHERE id = ?");
        if (!$stmt) {
            die("Database query error: " . $this->conn->error);
        }

        $stmt->bind_param("i", $id);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }
}
