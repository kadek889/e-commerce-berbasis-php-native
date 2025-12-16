<?php
/**
 * Products Page - LokFash
 */
$pageTitle = 'Produk';
require_once 'includes/header.php';

$conn = getConnection();

// Get filter parameters
$categoryId = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Build query
$query = "SELECT p.*, c.nama_kategori 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          WHERE 1=1";
$params = [];
$types = '';

if ($categoryId > 0) {
    $query .= " AND p.category_id = ?";
    $params[] = $categoryId;
    $types .= 'i';
}

if (!empty($search)) {
    $query .= " AND (p.nama LIKE ? OR p.deskripsi LIKE ?)";
    $searchParam = "%$search%";
    $params[] = $searchParam;
    $params[] = $searchParam;
    $types .= 'ss';
}

$query .= " ORDER BY p.created_at DESC";

// Execute query
$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get categories
$categories = getAllCategories();

// Get current category name
$currentCategory = '';
if ($categoryId > 0) {
    foreach ($categories as $cat) {
        if ($cat['id'] == $categoryId) {
            $currentCategory = $cat['nama_kategori'];
            break;
        }
    }
}

$conn->close();
?>

<!-- Page Header -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="section-title">
                    <?php if (!empty($currentCategory)): ?>
                        <?= htmlspecialchars($currentCategory) ?>
                    <?php elseif (!empty($search)): ?>
                        Hasil Pencarian: "<?= htmlspecialchars($search) ?>"
                    <?php else: ?>
                        Semua Produk
                    <?php endif; ?>
                </h1>
                <p class="text-muted mt-4 mb-0">
                    Menampilkan <?= count($products) ?> produk fashion lokal terbaik
                </p>
            </div>
            <div class="col-md-6">
                <form action="" method="GET" class="d-flex gap-2">
                    <?php if ($categoryId > 0): ?>
                        <input type="hidden" name="category" value="<?= $categoryId ?>">
                    <?php endif; ?>
                    <input type="text" name="search" class="form-control form-control-custom" 
                           placeholder="Cari produk..." value="<?= htmlspecialchars($search) ?>">
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Products Section -->
<section class="py-5">
    <div class="container">
        <!-- Category Pills -->
        <div class="category-pills">
            <a href="products.php" class="category-pill <?= $categoryId == 0 ? 'active' : '' ?>">
                Semua
            </a>
            <?php foreach ($categories as $cat): ?>
                <a href="products.php?category=<?= $cat['id'] ?>" 
                   class="category-pill <?= $categoryId == $cat['id'] ? 'active' : '' ?>">
                    <?= htmlspecialchars($cat['nama_kategori']) ?>
                </a>
            <?php endforeach; ?>
        </div>
        
        <?php if (empty($products)): ?>
            <div class="empty-state">
                <i class="bi bi-box-seam"></i>
                <h4>Tidak Ada Produk</h4>
                <p>Maaf, tidak ada produk yang sesuai dengan pencarian Anda.</p>
                <a href="products.php" class="btn btn-primary-custom mt-3">Lihat Semua Produk</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($products as $product): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="product-card">
                        <a href="product-detail.php?id=<?= $product['id'] ?>">
                            <div class="product-image-wrapper">
                                <img src="<?= getProductImage($product['gambar'], $product['id']) ?>" 
                                     alt="<?= htmlspecialchars($product['nama']) ?>" 
                                     class="product-image">
                                <?php if ($product['stok'] <= 10 && $product['stok'] > 0): ?>
                                    <span class="product-badge">Stok Terbatas</span>
                                <?php elseif ($product['stok'] == 0): ?>
                                    <span class="product-badge" style="background: var(--danger);">Habis</span>
                                <?php endif; ?>
                            </div>
                        </a>
                        <div class="product-body">
                            <span class="product-category"><?= htmlspecialchars($product['nama_kategori']) ?></span>
                            <h5 class="product-title">
                                <a href="product-detail.php?id=<?= $product['id'] ?>">
                                    <?= htmlspecialchars($product['nama']) ?>
                                </a>
                            </h5>
                            <div class="product-price"><?= formatRupiah($product['harga']) ?></div>
                            <small class="product-stock <?= $product['stok'] <= 5 ? 'stock-low' : '' ?>">
                                Stok: <?= $product['stok'] ?>
                            </small>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
