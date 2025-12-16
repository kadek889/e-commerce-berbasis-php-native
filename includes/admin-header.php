<?php
require_once __DIR__ . '/functions.php';

// Check if user is admin
if (!isLoggedIn() || !isAdmin()) {
    setFlash('danger', 'Akses ditolak! Silakan login sebagai admin.');
    redirect('../admin/login.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' - ' : '' ?>Admin LokFash</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="admin-logo">
                Lok<span>Fash</span>
                <small class="d-block fs-6 fw-normal" style="opacity: 0.7;">Admin Panel</small>
            </div>
            
            <ul class="admin-nav">
                <li class="admin-nav-item">
                    <a class="admin-nav-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>" href="index.php">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="admin-nav-item">
                    <a class="admin-nav-link <?= basename($_SERVER['PHP_SELF']) == 'products.php' || basename($_SERVER['PHP_SELF']) == 'product-form.php' ? 'active' : '' ?>" href="products.php">
                        <i class="bi bi-box-seam"></i> Produk
                    </a>
                </li>
                <li class="admin-nav-item">
                    <a class="admin-nav-link <?= basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'active' : '' ?>" href="categories.php">
                        <i class="bi bi-tags"></i> Kategori
                    </a>
                </li>
                <li class="admin-nav-item">
                    <a class="admin-nav-link <?= basename($_SERVER['PHP_SELF']) == 'orders.php' || basename($_SERVER['PHP_SELF']) == 'order-detail.php' ? 'active' : '' ?>" href="orders.php">
                        <i class="bi bi-bag-check"></i> Pesanan
                    </a>
                </li>
                <li class="admin-nav-item">
                    <a class="admin-nav-link <?= basename($_SERVER['PHP_SELF']) == 'customers.php' ? 'active' : '' ?>" href="customers.php">
                        <i class="bi bi-people"></i> Customer
                    </a>
                </li>
                <li class="admin-nav-item mt-4">
                    <a class="admin-nav-link" href="../index.php" target="_blank">
                        <i class="bi bi-shop"></i> Lihat Toko
                    </a>
                </li>
                <li class="admin-nav-item">
                    <a class="admin-nav-link text-danger" href="logout.php">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </li>
            </ul>
        </aside>
        
        <!-- Main Content -->
        <main class="admin-content">
            <!-- Flash Messages -->
            <?php displayFlash(); ?>
