<?php

class Dashboard
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    private function countTable(string $table): int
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

    public function getSummary(): array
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
