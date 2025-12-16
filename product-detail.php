<?php
/**
 * Product Detail Page - LokFash
 */
require_once 'includes/functions.php';

// Get product ID
$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($productId <= 0) {
    setFlash('danger', 'Produk tidak ditemukan.');
    redirect('products.php');
}

$conn = getConnection();

// Get product details
$stmt = $conn->prepare("SELECT p.*, c.nama_kategori 
                        FROM products p 
                        LEFT JOIN categories c ON p.category_id = c.id 
                        WHERE p.id = ?");
$stmt->bind_param("i", $productId);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    setFlash('danger', 'Produk tidak ditemukan.');
    redirect('products.php');
}

// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    if (!isLoggedIn()) {
        setFlash('warning', 'Silakan login terlebih dahulu untuk menambah ke keranjang.');
        redirect('login.php?redirect=product-detail.php?id=' . $productId);
    }
    
    if (!isCustomer()) {
        setFlash('danger', 'Hanya customer yang dapat berbelanja.');
        redirect('product-detail.php?id=' . $productId);
    }
    
    $qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 1;
    $qty = max(1, min($qty, $product['stok'])); // Limit to available stock
    
    if ($product['stok'] < $qty) {
        setFlash('danger', 'Stok tidak mencukupi.');
        redirect('product-detail.php?id=' . $productId);
    }
    
    $userId = $_SESSION['user_id'];
    
    // Check if product already in cart
    $checkStmt = $conn->prepare("SELECT id, qty FROM cart WHERE user_id = ? AND product_id = ?");
    $checkStmt->bind_param("ii", $userId, $productId);
    $checkStmt->execute();
    $existing = $checkStmt->get_result()->fetch_assoc();
    
    if ($existing) {
        // Update quantity
        $newQty = $existing['qty'] + $qty;
        if ($newQty > $product['stok']) {
            $newQty = $product['stok'];
        }
        $updateStmt = $conn->prepare("UPDATE cart SET qty = ? WHERE id = ?");
        $updateStmt->bind_param("ii", $newQty, $existing['id']);
        $updateStmt->execute();
    } else {
        // Insert new cart item
        $insertStmt = $conn->prepare("INSERT INTO cart (user_id, product_id, qty) VALUES (?, ?, ?)");
        $insertStmt->bind_param("iii", $userId, $productId, $qty);
        $insertStmt->execute();
    }
    
    setFlash('success', 'Produk berhasil ditambahkan ke keranjang!');
    redirect('product-detail.php?id=' . $productId);
}

// Get related products
$relatedStmt = $conn->prepare("SELECT p.*, c.nama_kategori 
                               FROM products p 
                               LEFT JOIN categories c ON p.category_id = c.id 
                               WHERE p.category_id = ? AND p.id != ? 
                               ORDER BY RAND() 
                               LIMIT 4");
$relatedStmt->bind_param("ii", $product['category_id'], $productId);
$relatedStmt->execute();
$relatedProducts = $relatedStmt->get_result()->fetch_all(MYSQLI_ASSOC);

$pageTitle = $product['nama'];
require_once 'includes/header.php';

$conn->close();
?>

<!-- Breadcrumb -->
<section class="py-3 bg-white">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php" class="text-primary-custom">Beranda</a></li>
                <li class="breadcrumb-item"><a href="products.php" class="text-primary-custom">Produk</a></li>
                <li class="breadcrumb-item"><a href="products.php?category=<?= $product['category_id'] ?>" class="text-primary-custom"><?= htmlspecialchars($product['nama_kategori']) ?></a></li>
                <li class="breadcrumb-item active"><?= htmlspecialchars($product['nama']) ?></li>
            </ol>
        </nav>
    </div>
</section>

<!-- Product Detail -->
<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Product Image -->
            <div class="col-lg-6">
                <div class="product-image-wrapper rounded-custom overflow-hidden" style="padding-top: 100%;">
                    <img src="<?= getProductImage($product['gambar'], $product['id']) ?>" 
                         alt="<?= htmlspecialchars($product['nama']) ?>" 
                         class="product-image">
                    <?php if ($product['stok'] == 0): ?>
                        <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" 
                             style="background: rgba(0,0,0,0.5);">
                            <span class="badge bg-danger fs-4 px-4 py-2">HABIS</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Product Info -->
            <div class="col-lg-6">
                <span class="product-category fs-6"><?= htmlspecialchars($product['nama_kategori']) ?></span>
                <h1 class="h2 fw-bold mt-2 mb-3"><?= htmlspecialchars($product['nama']) ?></h1>
                
                <div class="d-flex align-items-center gap-3 mb-4">
                    <span class="fs-2 fw-bold text-primary-custom"><?= formatRupiah($product['harga']) ?></span>
                    <?php if ($product['stok'] > 0): ?>
                        <span class="badge bg-success fs-6">Tersedia</span>
                    <?php else: ?>
                        <span class="badge bg-danger fs-6">Habis</span>
                    <?php endif; ?>
                </div>
                
                <p class="text-muted mb-4">
                    <?= nl2br(htmlspecialchars($product['deskripsi'])) ?>
                </p>
                
                <div class="mb-4">
                    <p class="mb-2">
                        <strong>Stok:</strong> 
                        <span class="<?= $product['stok'] <= 5 ? 'text-danger' : 'text-success' ?>">
                            <?= $product['stok'] ?> unit
                        </span>
                    </p>
                    <p class="mb-0">
                        <strong>Kategori:</strong> 
                        <a href="products.php?category=<?= $product['category_id'] ?>" class="text-primary-custom">
                            <?= htmlspecialchars($product['nama_kategori']) ?>
                        </a>
                    </p>
                </div>
                
                <?php if ($product['stok'] > 0): ?>
                    <form method="POST" class="mb-4">
                        <div class="row g-3 align-items-end">
                            <div class="col-auto">
                                <label class="form-label fw-bold">Jumlah</label>
                                <div class="input-group" style="width: 140px;">
                                    <button type="button" class="btn btn-outline-secondary" onclick="decreaseQty()">-</button>
                                    <input type="number" name="qty" id="qty" class="form-control text-center" 
                                           value="1" min="1" max="<?= $product['stok'] ?>">
                                    <button type="button" class="btn btn-outline-secondary" onclick="increaseQty()">+</button>
                                </div>
                            </div>
                            <div class="col">
                                <button type="submit" name="add_to_cart" class="btn btn-primary-custom btn-lg w-100">
                                    <i class="bi bi-cart-plus me-2"></i>Tambah ke Keranjang
                                </button>
                            </div>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Maaf, produk ini sedang tidak tersedia.
                    </div>
                <?php endif; ?>
                
                <!-- Product Features -->
                <div class="bg-light rounded-custom p-4 mt-4">
                    <h6 class="fw-bold mb-3">Keunggulan Produk Lokal</h6>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-check-circle-fill text-success"></i>
                                <small>100% Original</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-check-circle-fill text-success"></i>
                                <small>Kualitas Premium</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-check-circle-fill text-success"></i>
                                <small>Brand Lokal</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-check-circle-fill text-success"></i>
                                <small>Mendukung UMKM</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Products -->
<?php if (!empty($relatedProducts)): ?>
<section class="py-5 bg-white">
    <div class="container">
        <h3 class="section-title mb-4">Produk Serupa</h3>
        <div class="row g-4">
            <?php foreach ($relatedProducts as $related): ?>
            <div class="col-6 col-md-3">
                <div class="product-card">
                    <a href="product-detail.php?id=<?= $related['id'] ?>">
                        <div class="product-image-wrapper">
                            <img src="<?= getProductImage($related['gambar'], $related['id']) ?>" 
                                 alt="<?= htmlspecialchars($related['nama']) ?>" 
                                 class="product-image">
                        </div>
                    </a>
                    <div class="product-body">
                        <span class="product-category"><?= htmlspecialchars($related['nama_kategori']) ?></span>
                        <h5 class="product-title">
                            <a href="product-detail.php?id=<?= $related['id'] ?>">
                                <?= htmlspecialchars($related['nama']) ?>
                            </a>
                        </h5>
                        <div class="product-price"><?= formatRupiah($related['harga']) ?></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<script>
const maxQty = <?= $product['stok'] ?>;

function increaseQty() {
    const input = document.getElementById('qty');
    let val = parseInt(input.value) || 1;
    if (val < maxQty) {
        input.value = val + 1;
    }
}

function decreaseQty() {
    const input = document.getElementById('qty');
    let val = parseInt(input.value) || 1;
    if (val > 1) {
        input.value = val - 1;
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>
