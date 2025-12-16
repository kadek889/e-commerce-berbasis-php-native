<?php
/**
 * Admin Products - LokFash
 */
$pageTitle = 'Kelola Produk';
require_once '../includes/admin-header.php';

$conn = getConnection();

// Handle delete
if (isset($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $deleteId);
    
    if ($stmt->execute()) {
        setFlash('success', 'Produk berhasil dihapus.');
    } else {
        setFlash('danger', 'Gagal menghapus produk.');
    }
    redirect('products.php');
}

// Get filter
$categoryFilter = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Build query
$query = "SELECT p.*, c.nama_kategori 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          WHERE 1=1";
$params = [];
$types = '';

if ($categoryFilter > 0) {
    $query .= " AND p.category_id = ?";
    $params[] = $categoryFilter;
    $types .= 'i';
}

if (!empty($search)) {
    $query .= " AND p.nama LIKE ?";
    $searchParam = "%$search%";
    $params[] = $searchParam;
    $types .= 's';
}

$query .= " ORDER BY p.created_at DESC";

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$categories = getAllCategories();
?>

<!-- Page Header -->
<div class="admin-header">
    <div>
        <h4 class="mb-1">Kelola Produk</h4>
        <p class="text-muted mb-0">Total <?= count($products) ?> produk</p>
    </div>
    <a href="product-form.php" class="btn btn-primary-custom">
        <i class="bi bi-plus-circle me-2"></i>Tambah Produk
    </a>
</div>

<!-- Filters -->
<div class="bg-white rounded-custom shadow-custom p-4 mb-4">
    <form method="GET" class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Cari Produk</label>
            <input type="text" name="search" class="form-control form-control-custom" 
                   placeholder="Nama produk..." value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">Kategori</label>
            <select name="category" class="form-select form-control-custom">
                <option value="0">Semua Kategori</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= $categoryFilter == $cat['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['nama_kategori']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4 d-flex align-items-end gap-2">
            <button type="submit" class="btn btn-primary-custom">
                <i class="bi bi-search me-1"></i>Filter
            </button>
            <a href="products.php" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<!-- Products Table -->
<div class="table-custom">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th width="60">Gambar</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Tidak ada produk ditemukan.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td>
                                <img src="<?= getProductImage($product['gambar'], $product['id']) ?>" 
                                     alt="<?= htmlspecialchars($product['nama']) ?>" 
                                     class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($product['nama']) ?></strong>
                                <br>
                                <small class="text-muted"><?= substr(htmlspecialchars($product['deskripsi']), 0, 50) ?>...</small>
                            </td>
                            <td>
                                <span class="badge bg-secondary"><?= htmlspecialchars($product['nama_kategori'] ?? '-') ?></span>
                            </td>
                            <td><?= formatRupiah($product['harga']) ?></td>
                            <td>
                                <span class="badge <?= $product['stok'] <= 10 ? ($product['stok'] == 0 ? 'bg-danger' : 'bg-warning') : 'bg-success' ?>">
                                    <?= $product['stok'] ?>
                                </span>
                            </td>
                            <td>
                                <a href="product-form.php?id=<?= $product['id'] ?>" 
                                   class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="products.php?delete=<?= $product['id'] ?>" 
                                   class="btn btn-sm btn-outline-danger" 
                                   onclick="return confirm('Yakin ingin menghapus produk ini?')" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </a>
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
