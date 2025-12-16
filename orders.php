<?php
/**
 * Customer Orders - LokFash
 */
require_once 'includes/functions.php';

// Check if user is logged in
if (!isLoggedIn() || !isCustomer()) {
    setFlash('warning', 'Silakan login terlebih dahulu.');
    redirect('login.php');
}

$conn = getConnection();
$userId = $_SESSION['user_id'];

// Get all orders for user
$ordersQuery = "SELECT * FROM orders WHERE user_id = ? ORDER BY tanggal DESC";
$stmt = $conn->prepare($ordersQuery);
$stmt->bind_param("i", $userId);
$stmt->execute();
$orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Pesanan Saya';
require_once 'includes/header.php';
?>

<!-- Page Header -->
<section class="py-4 bg-white">
    <div class="container">
        <h1 class="section-title mb-0">Pesanan Saya</h1>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <?php if (empty($orders)): ?>
            <div class="empty-state bg-white rounded-custom shadow-custom py-5">
                <i class="bi bi-bag-x"></i>
                <h4>Belum Ada Pesanan</h4>
                <p>Anda belum memiliki pesanan. Mulai belanja sekarang!</p>
                <a href="products.php" class="btn btn-primary-custom mt-3">
                    <i class="bi bi-bag me-2"></i>Mulai Belanja
                </a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($orders as $order): 
                    // Get order items
                    $itemsQuery = "SELECT od.*, p.nama, p.gambar 
                                   FROM order_details od 
                                   JOIN products p ON od.product_id = p.id 
                                   WHERE od.order_id = ?";
                    $itemsStmt = $conn->prepare($itemsQuery);
                    $itemsStmt->bind_param("i", $order['id']);
                    $itemsStmt->execute();
                    $orderItems = $itemsStmt->get_result()->fetch_all(MYSQLI_ASSOC);
                ?>
                    <div class="col-12">
                        <div class="bg-white rounded-custom shadow-custom overflow-hidden">
                            <!-- Order Header -->
                            <div class="p-4 bg-light border-bottom">
                                <div class="row align-items-center">
                                    <div class="col-md-3 mb-2 mb-md-0">
                                        <small class="text-muted d-block">No. Pesanan</small>
                                        <span class="fw-bold">#<?= str_pad($order['id'], 6, '0', STR_PAD_LEFT) ?></span>
                                    </div>
                                    <div class="col-md-3 mb-2 mb-md-0">
                                        <small class="text-muted d-block">Tanggal</small>
                                        <span><?= date('d M Y, H:i', strtotime($order['tanggal'])) ?></span>
                                    </div>
                                    <div class="col-md-3 mb-2 mb-md-0">
                                        <small class="text-muted d-block">Total</small>
                                        <span class="fw-bold text-primary-custom"><?= formatRupiah($order['total']) ?></span>
                                    </div>
                                    <div class="col-md-3 text-md-end">
                                        <?php
                                        $statusClass = [
                                            'pending' => 'status-pending',
                                            'processing' => 'status-processing',
                                            'completed' => 'status-completed',
                                            'cancelled' => 'status-cancelled'
                                        ];
                                        $statusText = [
                                            'pending' => 'Menunggu Konfirmasi',
                                            'processing' => 'Diproses',
                                            'completed' => 'Selesai',
                                            'cancelled' => 'Dibatalkan'
                                        ];
                                        ?>
                                        <span class="status-badge <?= $statusClass[$order['status']] ?>">
                                            <?= $statusText[$order['status']] ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Order Items -->
                            <div class="p-4">
                                <?php foreach ($orderItems as $index => $item): ?>
                                    <div class="d-flex gap-3 align-items-center <?= $index < count($orderItems) - 1 ? 'mb-3 pb-3 border-bottom' : '' ?>">
                                        <img src="<?= getProductImage($item['gambar'], $item['product_id']) ?>" 
                                             alt="<?= htmlspecialchars($item['nama']) ?>" 
                                             class="rounded" style="width: 70px; height: 70px; object-fit: cover;">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">
                                                <a href="product-detail.php?id=<?= $item['product_id'] ?>" class="text-dark">
                                                    <?= htmlspecialchars($item['nama']) ?>
                                                </a>
                                            </h6>
                                            <small class="text-muted"><?= $item['qty'] ?> barang</small>
                                        </div>
                                        <div class="text-end">
                                            <span class="fw-bold"><?= formatRupiah($item['subtotal']) ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <!-- Shipping Address -->
                            <?php if (!empty($order['alamat'])): ?>
                                <div class="p-4 bg-light border-top">
                                    <small class="text-muted d-block mb-1">
                                        <i class="bi bi-geo-alt me-1"></i>Alamat Pengiriman
                                    </small>
                                    <span><?= nl2br(htmlspecialchars($order['alamat'])) ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php 
$conn->close();
require_once 'includes/footer.php'; 
?>
