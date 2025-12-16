<?php
/**
 * Admin Orders - LokFash
 */
$pageTitle = 'Kelola Pesanan';
require_once '../includes/admin-header.php';

$conn = getConnection();

// Handle status update
if (isset($_POST['update_status'])) {
    $orderId = (int)$_POST['order_id'];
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
    redirect('orders.php');
}

// Get filter
$statusFilter = isset($_GET['status']) ? sanitize($_GET['status']) : '';

// Build query
$query = "SELECT o.*, u.nama as customer_name, u.email as customer_email 
          FROM orders o 
          JOIN users u ON o.user_id = u.id";

if (!empty($statusFilter)) {
    $query .= " WHERE o.status = ?";
}

$query .= " ORDER BY o.tanggal DESC";

if (!empty($statusFilter)) {
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $statusFilter);
    $stmt->execute();
    $orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
} else {
    $orders = $conn->query($query)->fetch_all(MYSQLI_ASSOC);
}

// Count by status
$statusCounts = $conn->query("SELECT status, COUNT(*) as count FROM orders GROUP BY status")->fetch_all(MYSQLI_ASSOC);
$counts = [];
foreach ($statusCounts as $sc) {
    $counts[$sc['status']] = $sc['count'];
}
?>

<!-- Page Header -->
<div class="admin-header">
    <div>
        <h4 class="mb-1">Kelola Pesanan</h4>
        <p class="text-muted mb-0">Total <?= count($orders) ?> pesanan</p>
    </div>
</div>

<!-- Status Filter -->
<div class="bg-white rounded-custom shadow-custom p-4 mb-4">
    <div class="d-flex flex-wrap gap-2">
        <a href="orders.php" class="btn <?= empty($statusFilter) ? 'btn-primary-custom' : 'btn-outline-custom' ?>">
            Semua
        </a>
        <a href="orders.php?status=pending" class="btn <?= $statusFilter === 'pending' ? 'btn-primary-custom' : 'btn-outline-custom' ?>">
            Pending <span class="badge bg-warning ms-1"><?= $counts['pending'] ?? 0 ?></span>
        </a>
        <a href="orders.php?status=processing" class="btn <?= $statusFilter === 'processing' ? 'btn-primary-custom' : 'btn-outline-custom' ?>">
            Diproses <span class="badge bg-info ms-1"><?= $counts['processing'] ?? 0 ?></span>
        </a>
        <a href="orders.php?status=completed" class="btn <?= $statusFilter === 'completed' ? 'btn-primary-custom' : 'btn-outline-custom' ?>">
            Selesai <span class="badge bg-success ms-1"><?= $counts['completed'] ?? 0 ?></span>
        </a>
        <a href="orders.php?status=cancelled" class="btn <?= $statusFilter === 'cancelled' ? 'btn-primary-custom' : 'btn-outline-custom' ?>">
            Batal <span class="badge bg-danger ms-1"><?= $counts['cancelled'] ?? 0 ?></span>
        </a>
    </div>
</div>

<!-- Orders Table -->
<div class="table-custom">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>No. Pesanan</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Tidak ada pesanan.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>
                                <a href="order-detail.php?id=<?= $order['id'] ?>" class="text-primary-custom fw-bold">
                                    #<?= str_pad($order['id'], 6, '0', STR_PAD_LEFT) ?>
                                </a>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($order['customer_name']) ?></strong>
                                <br>
                                <small class="text-muted"><?= htmlspecialchars($order['customer_email']) ?></small>
                            </td>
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
                            <td>
                                <a href="order-detail.php?id=<?= $order['id'] ?>" 
                                   class="btn btn-sm btn-outline-primary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                
                                <!-- Quick Status Update -->
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                            data-bs-toggle="dropdown">
                                        <i class="bi bi-gear"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><h6 class="dropdown-header">Ubah Status</h6></li>
                                        <?php foreach ($statusText as $key => $text): ?>
                                            <?php if ($key !== $order['status']): ?>
                                                <li>
                                                    <form method="POST" class="d-inline">
                                                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                                        <input type="hidden" name="status" value="<?= $key ?>">
                                                        <button type="submit" name="update_status" class="dropdown-item">
                                                            <?= $text ?>
                                                        </button>
                                                    </form>
                                                </li>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php 
$conn->close();
require_once '../includes/admin-footer.php'; 
?>
