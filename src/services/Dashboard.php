<?php

class Dashboard
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    private function countTable($table)
    {
        try {
            $result = $this->conn->query("SELECT COUNT(*) AS total FROM {$table}");
            if ($result && $row = $result->fetch_assoc()) {
                return (int) $row["total"];
            }
        } catch (Exception $e) {
            return 0;
        }

        return 0;
    }

    public function getSummary()
    {
        $categoryModel = new Category($this->conn);
        $productModel = new Product($this->conn);

        return [
            "totalCategories" => $this->countTable("categories"),
            "totalProducts" => $this->countTable("products"),
            "totalUsers" => $this->countTable("users"),
            "todayCategories" => $categoryModel->countToday(),
            "recentCategories" => $categoryModel->findRecent(5),
            "recentProducts" => $productModel->findRecentWithCategory(5),
        ];
    }
}
