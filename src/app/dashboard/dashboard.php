<?php
include_once(__DIR__ . "/../../connection/database.php");
include(__DIR__ . "/../layouts/auth_check.php");

// Count total categories
$totalCategories = 0;
$catCountRes = $conn->query("SELECT COUNT(*) AS total FROM categories");
if ($catCountRes && $row = $catCountRes->fetch_assoc()) {
    $totalCategories = (int) $row["total"];
}

// Count total products
$totalProducts = 0;
$prodCountRes = $conn->query("SELECT COUNT(*) AS total FROM products");
if ($prodCountRes && $row = $prodCountRes->fetch_assoc()) {
    $totalProducts = (int) $row["total"];
}

// Count total users
$totalUsers = 0;
try {
    $userCountRes = $conn->query("SELECT COUNT(*) AS total FROM users");
    if ($userCountRes && $row = $userCountRes->fetch_assoc()) {
        $totalUsers = (int) $row["total"];
    }
} catch (Exception $e) {
    $totalUsers = 0;
}

// Count categories added today
$todayCategories = 0;
$todayRes = $conn->query("SELECT COUNT(*) AS total FROM categories WHERE DATE(created_at) = CURDATE()");
if ($todayRes && $row = $todayRes->fetch_assoc()) {
    $todayCategories = (int) $row["total"];
}

$recentCategories = [];
$recentRes = $conn->query("SELECT * FROM categories ORDER BY id DESC LIMIT 5");
if ($recentRes) {
    while ($row = $recentRes->fetch_assoc()) {
        $recentCategories[] = $row;
    }
}

$pageTitle = "Dashboard";

// Fetch 5 most recent products
$recentProducts = [];
$recentProdRes = $conn->query("SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC LIMIT 5");
if ($recentProdRes) {
    while ($row = $recentProdRes->fetch_assoc()) {
        $recentProducts[] = $row;
    }
}
$activePage = "dashboard";

include(__DIR__ . "/../layouts/header.php");
include(__DIR__ . "/../layouts/sidebar.php");
?>

<!-- Welcome Banner -->
<div class="welcome-banner mb-4 animate-in">
    <div class="d-flex justify-content-between align-items-center position-relative" style="z-index:1">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-hand-wave me-1" style="font-size:1.3rem"></i>
                Welcome back, <?= htmlspecialchars($userName) ?>!
            </h4>
            <p class="mb-0 opacity-75">Here's what's happening with your project today.</p>
        </div>
        <div class="text-end d-none d-md-block">
            <span class="badge bg-white bg-opacity-25 px-3 py-2" style="border-radius:10px; font-size:0.8rem;">
                <i class="bi bi-calendar3 me-1"></i> <?= date("l, M d, Y") ?>
            </span>
        </div>
    </div>
</div>

<!-- Summary Stat Cards -->
<div class="row g-3 mb-4">
    <!-- Total Categories -->
    <div class="col-sm-6 col-xl-3 animate-in">
        <div class="card stat-card h-100">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="stat-label mb-1">Categories</p>
                        <h3 class="stat-value mb-0"><?= $totalCategories ?></h3>
                    </div>
                    <div class="stat-icon" style="background:rgba(102,126,234,0.1); color:#667eea;">
                        <i class="bi bi-bookmark-fill"></i>
                    </div>
                </div>
                <div class="mt-3 pt-2 border-top">
                    <a href="category.php" class="text-decoration-none small fw-semibold" style="color:#667eea;">
                        Manage <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Products -->
    <div class="col-sm-6 col-xl-3 animate-in">
        <div class="card stat-card h-100">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="stat-label mb-1">Products</p>
                        <h3 class="stat-value mb-0"><?= $totalProducts ?></h3>
                    </div>
                    <div class="stat-icon" style="background:rgba(6,182,212,0.1); color:#0891b2;">
                        <i class="bi bi-box-seam-fill"></i>
                    </div>
                </div>
                <div class="mt-3 pt-2 border-top">
                    <a href="product.php" class="text-decoration-none small fw-semibold" style="color:#0891b2;">
                        Manage <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Added Today -->
    <div class="col-sm-6 col-xl-3 animate-in">
        <div class="card stat-card h-100">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="stat-label mb-1">Added Today</p>
                        <h3 class="stat-value mb-0"><?= $todayCategories ?></h3>
                    </div>
                    <div class="stat-icon" style="background:rgba(234,179,8,0.1); color:#ca8a04;">
                        <i class="bi bi-lightning-fill"></i>
                    </div>
                </div>
                <div class="mt-3 pt-2 border-top">
                    <span class="text-muted small">New categories today</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Users -->
    <div class="col-sm-6 col-xl-3 animate-in">
        <div class="card stat-card h-100">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="stat-label mb-1">Users</p>
                        <h3 class="stat-value mb-0"><?= $totalUsers ?></h3>
                    </div>
                    <div class="stat-icon" style="background:rgba(34,197,94,0.1); color:#16a34a;">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
                <div class="mt-3 pt-2 border-top">
                    <span class="text-muted small">Registered accounts</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Products -->
<div class="card table-card mb-4 animate-in">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-muted"></i>Recent Products</h6>
        <a href="product.php" class="btn btn-sm btn-outline-primary" style="border-radius:8px; font-size:0.8rem;">View All</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Description</th>
                        <th class="pe-4">Created</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($recentProducts) > 0): ?>
                        <?php foreach ($recentProducts as $prod): ?>
                            <tr>
                                <td class="ps-4 text-muted"><?= htmlspecialchars($prod["id"]) ?></td>
                                <td>
                                    <?php if (!empty($prod["image"])): ?>
                                        <img src="../../uploads/products/<?= htmlspecialchars($prod["image"]) ?>" alt="<?= htmlspecialchars($prod["name"]) ?>" class="product-thumb" />
                                    <?php else: ?>
                                        <div class="product-thumb-placeholder">
                                            <i class="bi bi-image"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-semibold"><?= htmlspecialchars($prod["name"]) ?></td>
                                <td><span class="badge-soft badge-soft-info"><?= htmlspecialchars($prod["category_name"] ?? "Uncategorized") ?></span></td>
                                <td class="fw-semibold">$<?= number_format((float)$prod["price"], 2) ?></td>
                                <td class="text-muted"><?= htmlspecialchars($prod["description"] ?? "") ?></td>
                                <td class="text-muted small pe-4"><?= htmlspecialchars($prod["created_at"] ?? "") ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="bi bi-box-seam d-block"></i>
                                    <span>No products yet</span>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Recent Categories -->
<div class="card table-card animate-in">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-muted"></i>Recent Categories</h6>
        <a href="category.php" class="btn btn-sm btn-outline-primary" style="border-radius:8px; font-size:0.8rem;">View All</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th class="pe-4">Created</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($recentCategories) > 0): ?>
                        <?php foreach ($recentCategories as $cat): ?>
                            <tr>
                                <td class="ps-4 text-muted"><?= htmlspecialchars($cat["id"]) ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($cat["name"]) ?></td>
                                <td class="text-muted"><?= htmlspecialchars($cat["description"] ?? "") ?></td>
                                <td class="text-muted small pe-4"><?= htmlspecialchars($cat["created_at"]) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    <i class="bi bi-bookmark d-block"></i>
                                    <span>No categories yet</span>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include(__DIR__ . "/../layouts/footer.php"); ?>
