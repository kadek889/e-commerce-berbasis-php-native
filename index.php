<?php
/**
 * Homepage - LokFash
 */
$pageTitle = 'Beranda';
require_once 'includes/header.php';

$conn = getConnection();

// Get featured products (latest 8)
$productsQuery = "SELECT p.*, c.nama_kategori 
                  FROM products p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  ORDER BY p.created_at DESC 
                  LIMIT 8";
$products = $conn->query($productsQuery)->fetch_all(MYSQLI_ASSOC);

// Get categories
$categories = getAllCategories();

$conn->close();
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="hero-title">
                    Tampil <span>Stylish</span> dengan Fashion Lokal Indonesia
                </h1>
                <p class="hero-subtitle">
                    LokFash menghadirkan koleksi fashion terbaik dari brand-brand lokal Indonesia. 
                    Dukung produk UMKM, tampil keren dengan harga terjangkau!
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="products.php" class="btn btn-primary-custom btn-lg">
                        <i class="bi bi-bag me-2"></i>Belanja Sekarang
                    </a>
                    <a href="#featured" class="btn btn-outline-custom btn-lg">
                        Lihat Koleksi
                    </a>
                </div>
                
                <!-- Stats -->
                <div class="row mt-5 pt-3">
                    <div class="col-4">
                        <h3 class="fw-bold text-primary-custom mb-0">15+</h3>
                        <small class="text-muted">Produk Lokal</small>
                    </div>
                    <div class="col-4">
                        <h3 class="fw-bold text-primary-custom mb-0">100%</h3>
                        <small class="text-muted">Brand Indonesia</small>
                    </div>
                    <div class="col-4">
                        <h3 class="fw-bold text-primary-custom mb-0">3</h3>
                        <small class="text-muted">Kategori</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 text-center mt-5 mt-lg-0">
                <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=600&h=500&fit=crop" 
                     alt="Fashion Lokal" class="img-fluid rounded-custom shadow-custom" 
                     style="max-height: 450px; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title mx-auto">Kategori Produk</h2>
            <p class="text-muted mt-4">Temukan berbagai pilihan fashion lokal sesuai kebutuhanmu</p>
        </div>
        
        <div class="row g-4">
            <?php 
            $categoryImages = [
                1 => 'https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?w=400&h=300&fit=crop',
                2 => 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=400&h=300&fit=crop',
                3 => 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=400&h=300&fit=crop'
            ];
            $categoryIcons = [1 => 'bi-tshirt', 2 => 'bi-x-diamond', 3 => 'bi-boot'];
            foreach ($categories as $cat): 
            ?>
            <div class="col-md-4">
                <a href="products.php?category=<?= $cat['id'] ?>" class="text-decoration-none">
                    <div class="product-card text-center">
                        <div class="product-image-wrapper" style="padding-top: 75%;">
                            <img src="<?= $categoryImages[$cat['id']] ?? 'https://via.placeholder.com/400x300' ?>" 
                                 alt="<?= htmlspecialchars($cat['nama_kategori']) ?>" 
                                 class="product-image">
                        </div>
                        <div class="product-body">
                            <h4 class="mb-2">
                                <i class="bi <?= $categoryIcons[$cat['id']] ?? 'bi-tag' ?> me-2 text-accent"></i>
                                <?= htmlspecialchars($cat['nama_kategori']) ?>
                            </h4>
                            <p class="text-muted mb-0">Lihat Koleksi <i class="bi bi-arrow-right"></i></p>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="py-5 bg-white" id="featured">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title mb-0">Produk Terbaru</h2>
            <a href="products.php" class="btn btn-outline-custom">
                Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
        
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
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title mx-auto">Mengapa LokFash?</h2>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center mb-4" 
                         style="width: 80px; height: 80px;">
                        <i class="bi bi-award fs-1 text-primary-custom"></i>
                    </div>
                    <h5>100% Produk Lokal</h5>
                    <p class="text-muted">Semua produk kami berasal dari brand lokal Indonesia yang berkualitas.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center mb-4" 
                         style="width: 80px; height: 80px;">
                        <i class="bi bi-truck fs-1 text-primary-custom"></i>
                    </div>
                    <h5>Pengiriman Cepat</h5>
                    <p class="text-muted">Pesanan diproses dan dikirim dengan cepat ke seluruh Indonesia.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center mb-4" 
                         style="width: 80px; height: 80px;">
                        <i class="bi bi-shield-check fs-1 text-primary-custom"></i>
                    </div>
                    <h5>Pembayaran Aman</h5>
                    <p class="text-muted">Transaksi dijamin aman dengan berbagai metode pembayaran.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 bg-primary-custom text-white">
    <div class="container text-center">
        <h2 class="mb-3">Siap Tampil Keren dengan Fashion Lokal?</h2>
        <p class="mb-4 opacity-75">Daftar sekarang dan dapatkan update produk terbaru dari brand lokal favoritmu!</p>
        <?php if (!isLoggedIn()): ?>
            <a href="register.php" class="btn btn-light btn-lg">
                <i class="bi bi-person-plus me-2"></i>Daftar Sekarang
            </a>
        <?php else: ?>
            <a href="products.php" class="btn btn-light btn-lg">
                <i class="bi bi-bag me-2"></i>Mulai Belanja
            </a>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
