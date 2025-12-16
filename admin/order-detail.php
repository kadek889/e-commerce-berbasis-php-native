<?php
/**
 * Admin Order Detail - LokFash
 */
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    setFlash('danger', 'Akses ditolak!');
    redirect('login.php');
}

$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($orderId <= 0) {
    setFlash('danger', 'Pesanan tidak ditemukan.');
    redirect('orders.php');
}

$conn = getConnection();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $newStatus = sanitize($_POST['status']);
    $validStatuses = ['pending', 'processing', 'completed', 'cancelled'];
    
    if (in_array($newStatus, $validStatuses)) {
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $newStatus, $orderId);
        
        if ($stmt->execute()) {
            setFlash('success', 'Status pesanan berhasil diperbarui.');
        } else {
            setFlash('danger', 'Gagal mengupdate status.');
        }
    }
    redirect('order-detail.php?id=' . $orderId);
}

// Get order details
$orderQuery = "SELECT o.*, u.nama as customer_name, u.email as customer_email 
               FROM orders o 
               JOIN users u ON o.user_id = u.id 
               WHERE o.id = ?";
$stmt = $conn->prepare($orderQuery);
$stmt->bind_param("i", $orderId);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    setFlash('danger', 'Pesanan tidak ditemukan.');
    redirect('orders.php');
}

// Get order items
$itemsQuery = "SELECT od.*, p.nama, p.gambar, p.harga as unit_price 
               FROM order_details od 
               JOIN products p ON od.product_id = p.id 
               WHERE od.order_id = ?";
$itemsStmt = $conn->prepare($itemsQuery);
$itemsStmt->bind_param("i", $orderId);
$itemsStmt->execute();
$orderItems = $itemsStmt->get_result()->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Detail Pesanan #' . str_pad($orderId, 6, '0', STR_PAD_LEFT);
require_once '../includes/admin-header.php';

$statusClass = [
    'pending' => 'status-pending',
    'processing' => 'status-processing',
    'completed' => 'status-completed',
    'cancelled' => 'status-cancelled'
];
$statusText = [
    'pending' => 'Menunggu Konfirmasi',
    'processing' => 'Sedang Diproses',
    'completed' => 'Selesai',
    'cancelled' => 'Dibatalkan'
];
?>

<!-- Page Header -->
<div class="admin-header">
    <div>
        <h4 class="mb-1">Detail Pesanan #<?= str_pad($orderId, 6, '0', STR_PAD_LEFT) ?></h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="orders.php" class="text-primary-custom">Pesanan</a></li>
                <li class="breadcrumb-item active">Detail</li>
            </ol>
        </nav>
    </div>
    <a href="orders.php" class="btn btn-outline-custom">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="row g-4">
    <!-- Order Info -->
    <div class="col-lg-8">
        <!-- Status Card -->
        <div class="bg-white rounded-custom shadow-custom p-4 mb-4">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="fw-bold mb-3">Status Pesanan</h5>
                    <span class="status-badge <?= $statusClass[$order['status']] ?> fs-6">
                        <?= $statusText[$order['status']] ?>
                    </span>
                </div>
                <div class="col-md-6">
                    <form method="POST" class="d-flex gap-2">
                        <select name="status" class="form-select form-control-custom">
                            <?php foreach ($statusText as $key => $text): ?>
                                <option value="<?= $key ?>" <?= $order['status'] === $key ? 'selected' : '' ?>>
                                    <?= $text ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" name="update_status" class="btn btn-primary-custom">
                            Update
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Order Items -->
        <div class="bg-white rounded-custom shadow-custom p-4">
            <h5 class="fw-bold mb-4">Produk Dipesan</h5>
            
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th class="text-center">Harga</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orderItems as $item): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="<?= getProductImage($item['gambar'], $item['product_id']) ?>" 
                                             alt="<?= htmlspecialchars($item['nama']) ?>" 
                                             class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                        <div>
                                            <strong><?= htmlspecialchars($item['nama']) ?></strong>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center"><?= formatRupiah($item['unit_price']) ?></td>
                                <td class="text-center"><?= $item['qty'] ?></td>
                                <td class="text-end fw-bold"><?= formatRupiah($item['subtotal']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end fw-bold">Total:</td>
                            <td class="text-end fs-5 fw-bold text-primary-custom">
                                <?= formatRupiah($order['total']) ?>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Order Summary -->
        <div class="bg-white rounded-custom shadow-custom p-4 mb-4">
            <h5 class="fw-bold mb-4">Informasi Pesanan</h5>
            
            <div class="mb-3">
                <small class="text-muted d-block">No. Pesanan</small>
                <strong>#<?= str_pad($order['id'], 6, '0', STR_PAD_LEFT) ?></strong>
            </div>
            
            <div class="mb-3">
                <small class="text-muted d-block">Tanggal Pesanan</small>
                <strong><?= date('d F Y, H:i', strtotime($order['tanggal'])) ?></strong>
            </div>
            
            <div class="mb-3">
                <small class="text-muted d-block">Total Pembayaran</small>
                <strong class="text-primary-custom fs-5"><?= formatRupiah($order['total']) ?></strong>
            </div>
        </div>
        
        <!-- Customer Info -->
        <div class="bg-white rounded-custom shadow-custom p-4 mb-4">
            <h5 class="fw-bold mb-4">Informasi Customer</h5>
            
            <div class="mb-3">
                <small class="text-muted d-block">Nama</small>
                <strong><?= htmlspecialchars($order['customer_name']) ?></strong>
            </div>
            
            <div class="mb-3">
                <small class="text-muted d-block">Email</small>
                <strong><?= htmlspecialchars($order['customer_email']) ?></strong>
            </div>
        </div>
        
        <!-- Shipping Address -->
        <?php if (!empty($order['alamat'])): ?>
            <div class="bg-white rounded-custom shadow-custom p-4">
                <h5 class="fw-bold mb-4">Alamat Pengiriman</h5>
                <p class="mb-0"><?= nl2br(htmlspecialchars($order['alamat'])) ?></p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php 
$conn->close();
require_once '../includes/admin-footer.php'; 
?>
