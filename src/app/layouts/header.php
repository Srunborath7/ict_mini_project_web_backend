<?php
$pageTitle = $pageTitle ?? "Mini Project";
$userEmail = $_SESSION["user_email"] ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> — Mini Project</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 260px;
            --navbar-height: 64px;
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --sidebar-bg: #1e1e2d;
            --sidebar-hover: #2a2a3d;
            --sidebar-active: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --body-bg: #f0f2f5;
            --card-radius: 16px;
            --transition-speed: 0.2s;
        }

        * { font-family: 'Inter', sans-serif; }

        body {
            background: var(--body-bg);
            padding-top: var(--navbar-height);
            overflow-x: clip;
        }

        /* ─── Navbar ─── */
        .top-navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: var(--primary-gradient);
            height: var(--navbar-height);
            border-bottom: 1px solid rgba(255,255,255,0.1);
            z-index: 1030;
        }
        .top-navbar .navbar-brand {
            font-weight: 700;
            font-size: 1.3rem;
            letter-spacing: -0.5px;
        }
        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.85rem;
            color: #fff;
        }

        /* ─── Sidebar ─── */
        .app-sidebar {
            position: fixed;
            top: var(--navbar-height);
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            padding: 1.5rem 0.75rem;
            overflow-y: auto;
            z-index: 1020;
            transition: width var(--transition-speed);
        }
        .sidebar-label {
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.35);
            padding: 0 1rem;
            margin-bottom: 0.75rem;
        }
        .sidebar-nav .nav-link {
            color: rgba(255,255,255,0.65);
            padding: 0.65rem 1rem;
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all var(--transition-speed);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 2px;
        }
        .sidebar-nav .nav-link:hover {
            background: var(--sidebar-hover);
            color: #fff;
        }
        .sidebar-nav .nav-link.active {
            background: var(--sidebar-active);
            color: #fff;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        .sidebar-nav .nav-link i {
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
        }

        /* ─── Main Content ─── */
        .content-wrapper {
            margin-left: var(--sidebar-width);
            min-height: calc(100vh - var(--navbar-height));
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .main-content {
            flex: 1;
            padding: 2rem;
        }

        @media (max-width: 767.98px) {
            body {
                padding-top: var(--navbar-height);
            }
            .app-sidebar {
                position: static;
                width: 100%;
                height: auto;
            }
            .content-wrapper {
                margin-left: 0;
                min-height: auto;
            }
        }

        /* ─── Cards ─── */
        .card {
            border: none;
            border-radius: var(--card-radius);
            box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 4px 12px rgba(0,0,0,0.04);
            transition: box-shadow var(--transition-speed), transform var(--transition-speed);
        }
        .card:hover {
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }

        /* ─── Stat Cards ─── */
        .stat-card {
            border-radius: var(--card-radius);
            overflow: hidden;
            position: relative;
        }
        .stat-card .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }
        .stat-card .stat-value {
            font-size: 1.75rem;
            font-weight: 700;
            line-height: 1;
        }
        .stat-card .stat-label {
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6c757d;
        }

        /* ─── Tables ─── */
        .table-card {
            border-radius: var(--card-radius);
            overflow: hidden;
        }
        .table-card .card-header {
            background: #fff;
            border-bottom: 1px solid #f0f0f0;
            padding: 1.25rem 1.5rem;
        }
        .table th {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6c757d;
            border-bottom: 2px solid #f0f0f0;
            padding: 0.875rem 1rem;
            white-space: nowrap;
        }
        .table td {
            padding: 0.875rem 1rem;
            vertical-align: middle;
            font-size: 0.875rem;
            border-bottom: 1px solid #f5f5f5;
        }
        .table tbody tr {
            transition: background var(--transition-speed);
        }
        .table tbody tr:hover {
            background: #f8f9ff;
        }

        /* ─── Buttons ─── */
        .btn-gradient {
            background: var(--primary-gradient);
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 0.5rem 1.25rem;
            border-radius: 10px;
            transition: all var(--transition-speed);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }
        .btn-gradient:hover {
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }
        .btn-action {
            width: 34px;
            height: 34px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-size: 0.85rem;
            border: none;
            transition: all var(--transition-speed);
        }
        .btn-action.btn-edit {
            background: #fff3cd;
            color: #856404;
        }
        .btn-action.btn-edit:hover {
            background: #ffc107;
            color: #fff;
        }
        .btn-action.btn-delete {
            background: #f8d7da;
            color: #842029;
        }
        .btn-action.btn-delete:hover {
            background: #dc3545;
            color: #fff;
        }

        /* ─── Badges ─── */
        .badge-soft {
            font-weight: 600;
            font-size: 0.7rem;
            padding: 0.35rem 0.65rem;
            border-radius: 6px;
        }
        .badge-soft-primary { background: rgba(102,126,234,0.12); color: #667eea; }
        .badge-soft-success { background: rgba(34,197,94,0.12); color: #16a34a; }
        .badge-soft-warning { background: rgba(234,179,8,0.12); color: #ca8a04; }
        .badge-soft-info    { background: rgba(6,182,212,0.12); color: #0891b2; }
        .badge-soft-danger  { background: rgba(239,68,68,0.12); color: #dc2626; }

        /* ─── Product Image ─── */
        .product-thumb {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            object-fit: cover;
            border: 2px solid #f0f0f0;
        }
        .product-thumb-placeholder {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background: #f0f2f5;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #adb5bd;
            font-size: 1.1rem;
        }

        /* ─── Modals ─── */
        .modal-content {
            border: none;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        }
        .modal-header {
            border-bottom: 1px solid #f0f0f0;
            padding: 1.25rem 1.5rem;
        }
        .modal-footer {
            border-top: 1px solid #f0f0f0;
            padding: 1rem 1.5rem;
        }
        .modal-body { padding: 1.5rem; }

        .form-control, .form-select {
            border-radius: 10px;
            border: 1.5px solid #e2e8f0;
            padding: 0.6rem 0.9rem;
            font-size: 0.875rem;
            transition: border-color var(--transition-speed), box-shadow var(--transition-speed);
        }
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.15);
        }
        .form-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.4rem;
        }

        /* ─── Welcome Banner ─── */
        .welcome-banner {
            background: var(--primary-gradient);
            border-radius: var(--card-radius);
            padding: 1.75rem 2rem;
            color: #fff;
            position: relative;
            overflow: hidden;
        }
        .welcome-banner::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 300px;
            height: 300px;
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
        }
        .welcome-banner::after {
            content: '';
            position: absolute;
            bottom: -60%;
            right: 10%;
            width: 200px;
            height: 200px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
        }

        /* ─── Footer ─── */
        .app-footer {
            background: #fff;
            border-top: 1px solid #f0f0f0;
            padding: 1rem 2rem;
            font-size: 0.8rem;
            color: #9ca3af;
        }

        /* ─── Empty State ─── */
        .empty-state {
            padding: 3rem 1rem;
            text-align: center;
            color: #9ca3af;
        }
        .empty-state i {
            font-size: 2.5rem;
            margin-bottom: 0.75rem;
            opacity: 0.5;
        }

        /* ─── Page Title ─── */
        .page-header {
            margin-bottom: 1.5rem;
        }
        .page-header h4 {
            font-weight: 700;
            font-size: 1.5rem;
            color: #1e1e2d;
            margin: 0;
        }

        /* ─── Scrollbar ─── */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #9ca3af; }

        /* ─── Animations ─── */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .animate-in {
            animation: fadeInUp 0.4s ease-out both;
        }
        .animate-in:nth-child(1) { animation-delay: 0s; }
        .animate-in:nth-child(2) { animation-delay: 0.05s; }
        .animate-in:nth-child(3) { animation-delay: 0.1s; }
        .animate-in:nth-child(4) { animation-delay: 0.15s; }
    </style>
</head>
<body>
    <!-- Top Navbar -->
    <nav class="navbar top-navbar navbar-dark">
        <div class="container-fluid px-4">
            <a class="navbar-brand d-flex align-items-center gap-2" href="../dashboard/dashboard.php">
                <i class="bi bi-grid-fill"></i>
                Mini Project
            </a>
            <div class="d-flex align-items-center gap-3">
                <span class="text-white opacity-75 small d-none d-sm-inline"><?= $userEmail ?></span>
                <div class="user-avatar" title="<?= $userEmail ?>">
                    <?= strtoupper(substr($userEmail, 0, 1)) ?>
                </div>
                <a href="../auth/login.php?action=logout" class="btn btn-sm btn-light btn-logout" style="border-radius:8px; font-weight:600; font-size:0.8rem; padding:0.4rem 1rem;">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="app-shell">
