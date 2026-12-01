<?php
$activePage = $activePage ?? "dashboard";
?>
<aside class="app-sidebar d-flex flex-column flex-shrink-0">
    <div class="sidebar-label">Navigation</div>
    <ul class="nav flex-column sidebar-nav mb-auto">
        <li class="nav-item">
            <a href="../dashboard/dashboard.php" class="nav-link <?= $activePage === 'dashboard' ? 'active' : '' ?>">
                <i class="bi bi-house-door-fill"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="../dashboard/category.php" class="nav-link <?= $activePage === 'categories' ? 'active' : '' ?>">
                <i class="bi bi-bookmark-fill"></i>
                <span>Categories</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="../dashboard/product.php" class="nav-link <?= $activePage === 'products' ? 'active' : '' ?>">
                <i class="bi bi-box-seam-fill"></i>
                <span>Products</span>
            </a>
        </li>
    </ul>

    <div class="mt-auto pt-3">
        <div class="sidebar-label">Account</div>
        <ul class="nav flex-column sidebar-nav">
            <li class="nav-item">
                <a href="../auth/login.php?action=logout" class="nav-link text-danger" style="opacity:0.8">
                    <i class="bi bi-box-arrow-left"></i>
                    <span>Sign Out</span>
                </a>
            </li>
        </ul>
    </div>
</aside>

<div class="content-wrapper">
    <main class="main-content">
