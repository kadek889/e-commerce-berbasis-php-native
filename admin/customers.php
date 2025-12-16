<?php
/**
 * Admin Customers - LokFash
 */
$pageTitle = 'Daftar Customer';
require_once '../includes/admin-header.php';

$conn = getConnection();

// Get search filter
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Build query
$query = "SELECT u.*, 
          (SELECT COUNT(*) FROM orders WHERE user_id = u.id) as total_orders,
          (SELECT COALESCE(SUM(total), 0) FROM orders WHERE user_id = u.id AND status != 'cancelled') as total_spent
          FROM users u 
          WHERE u.role = 'customer'";

if (!empty($search)) {
    $query .= " AND (u.nama LIKE ? OR u.email LIKE ?)";
}

$query .= " ORDER BY u.created_at DESC";

if (!empty($search)) {
    $stmt = $conn->prepare($query);
    $searchParam = "%$search%";
    $stmt->bind_param("ss", $searchParam, $searchParam);
    $stmt->execute();
    $customers = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
} else {
    $customers = $conn->query($query)->fetch_all(MYSQLI_ASSOC);
}
?>

<!-- Page Header -->
<div class="admin-header">
    <div>
        <h4 class="mb-1">Daftar Customer</h4>
        <p class="text-muted mb-0">Total <?= count($customers) ?> customer terdaftar</p>
    </div>
</div>

<!-- Search -->
<div class="bg-white rounded-custom shadow-custom p-4 mb-4">
    <form method="GET" class="row g-3">
        <div class="col-md-8">
            <input type="text" name="search" class="form-control form-control-custom" 
                   placeholder="Cari berdasarkan nama atau email..." value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary-custom">
                <i class="bi bi-search me-1"></i>Cari
            </button>
            <a href="customers.php" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<!-- Customers Table -->
<div class="table-custom">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Email</th>
                    <th class="text-center">Total Pesanan</th>
                    <th class="text-end">Total Belanja</th>
                    <th>Terdaftar</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($customers)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            Tidak ada customer ditemukan.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($customers as $customer): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center" 
                                         style="width: 40px; height: 40px;">
                                        <i class="bi bi-person text-white"></i>
                                    </div>
                                    <strong><?= htmlspecialchars($customer['nama']) ?></strong>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($customer['email']) ?></td>
                            <td class="text-center">
                                <span class="badge bg-secondary"><?= $customer['total_orders'] ?> pesanan</span>
                            </td>
                            <td class="text-end fw-bold text-primary-custom">
                                <?= formatRupiah($customer['total_spent']) ?>
                            </td>
                            <td><?= date('d/m/Y', strtotime($customer['created_at'])) ?></td>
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
