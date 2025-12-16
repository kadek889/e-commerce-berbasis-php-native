<?php
/**
 * Admin Dashboard - LokFash
 */
$pageTitle = 'Dashboard';
require_once '../includes/admin-header.php';

$conn = getConnection();

// Get statistics
$productsCount = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
$ordersCount = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];
$customersCount = $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'customer'")->fetch_assoc()['total'];
$totalRevenue = $conn->query("SELECT COALESCE(SUM(total), 0) as total FROM orders WHERE status != 'cancelled'")->fetch_assoc()['total'];

// Get recent orders
$recentOrders = $conn->query("SELECT o.*, u.nama as customer_name 
                              FROM orders o 
                              JOIN users u ON o.user_id = u.id 
                              ORDER BY o.tanggal DESC 
                              LIMIT 5")->fetch_all(MYSQLI_ASSOC);

// Get low stock products
$lowStockProducts = $conn->query("SELECT * FROM products WHERE stok <= 10 ORDER BY stok ASC LIMIT 5")->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>

<!-- Page Header -->
<div class="admin-header">
    <div>
        <h4 class="mb-1">Dashboard</h4>
        <p class="text-muted mb-0">Selamat datang, <?= htmlspecialchars($_SESSION['nama']) ?>!</p>
    </div>
    <div>
        <span class="text-muted"><?= date('l, d F Y') ?></span>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon products">
                <i class="bi bi-box-seam"></i>
            </div>
            <div>
                <div class="stat-value"><?= $productsCount ?></div>
                <div class="stat-label">Total Produk</div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon orders">
                <i class="bi bi-bag-check"></i>
            </div>
            <div>
                <div class="stat-value"><?= $ordersCount ?></div>
                <div class="stat-label">Total Pesanan</div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon customers">
                <i class="bi bi-people"></i>
            </div>
            <div>
                <div class="stat-value"><?= $customersCount ?></div>
                <div class="stat-label">Total Customer</div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon revenue">
                <i class="bi bi-cash-stack"></i>
            </div>
            <div>
                <div class="stat-value"><?= formatRupiah($totalRevenue) ?></div>
                <div class="stat-label">Total Pendapatan</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Orders -->
    <div class="col-lg-8">
        <div class="bg-white rounded-custom shadow-custom p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Pesanan Terbaru</h5>
                <a href="orders.php" class="btn btn-sm btn-outline-custom">Lihat Semua</a>
            </div>
            
            <?php if (empty($recentOrders)): ?>
                <p class="text-muted text-center py-4">Belum ada pesanan.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No. Pesanan</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentOrders as $order): ?>
                                <tr>
                                    <td>
                                        <a href="order-detail.php?id=<?= $order['id'] ?>" class="text-primary-custom fw-bold">
                                            #<?= str_pad($order['id'], 6, '0', STR_PAD_LEFT) ?>
                                        </a>
                                    </td>
                                    <td><?= htmlspecialchars($order['customer_name']) ?></td>
                                    <td><?= formatRupiah($order['total']) ?></td>
                                    <td>
                                        <?php
                                        $statusClass = [
                                            'pending' => 'status-pending',
                                            'processing' => 'status-processing',
                                            'completed' => 'status-completed',
                                            'cancelled' => 'status-cancelled'
                                        ];
                                        $statusText = [
                                            'pending' => 'Pending',
                                            'processing' => 'Diproses',
                                            'completed' => 'Selesai',
                                            'cancelled' => 'Batal'
                                        ];
                                        ?>
                                        <span class="status-badge <?= $statusClass[$order['status']] ?>">
                                            <?= $statusText[$order['status']] ?>
                                        </span>
                                    </td>
                                    <td><?= date('d/m/Y H:i', strtotime($order['tanggal'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Low Stock Alert -->
    <div class="col-lg-4">
        <div class="bg-white rounded-custom shadow-custom p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Stok Menipis</h5>
                <span class="badge bg-warning"><?= count($lowStockProducts) ?></span>
            </div>
            
            <?php if (empty($lowStockProducts)): ?>
                <p class="text-muted text-center py-4">Semua stok aman.</p>
            <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($lowStockProducts as $product): ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <h6 class="mb-1"><?= htmlspecialchars($product['nama']) ?></h6>
                                <small class="text-muted"><?= formatRupiah($product['harga']) ?></small>
                            </div>
                            <span class="badge <?= $product['stok'] == 0 ? 'bg-danger' : 'bg-warning' ?>">
                                <?= $product['stok'] ?> pcs
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
                <a href="products.php" class="btn btn-sm btn-outline-custom w-100 mt-3">
                    Kelola Produk
                </a>
            <?php endif; ?>
        </div>
        
        <!-- Quick Links -->
        <div class="bg-white rounded-custom shadow-custom p-4 mt-4">
            <h5 class="fw-bold mb-4">Aksi Cepat</h5>
            <div class="d-grid gap-2">
                <a href="product-form.php" class="btn btn-primary-custom">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Produk
                </a>
                <a href="categories.php" class="btn btn-outline-custom">
                    <i class="bi bi-tags me-2"></i>Kelola Kategori
                </a>
                <a href="orders.php" class="btn btn-outline-custom">
                    <i class="bi bi-bag me-2"></i>Lihat Pesanan
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/admin-footer.php'; ?>
