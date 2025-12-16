<?php
/**
 * Shopping Cart - LokFash
 */
require_once 'includes/functions.php';

// Check if user is logged in
if (!isLoggedIn() || !isCustomer()) {
    setFlash('warning', 'Silakan login terlebih dahulu.');
    redirect('login.php');
}

$conn = getConnection();
$userId = $_SESSION['user_id'];

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_cart'])) {
        $cartId = (int)$_POST['cart_id'];
        $qty = (int)$_POST['qty'];
        
        if ($qty <= 0) {
            // Remove item
            $stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
            $stmt->bind_param("ii", $cartId, $userId);
            $stmt->execute();
            setFlash('success', 'Produk dihapus dari keranjang.');
        } else {
            // Update quantity
            $stmt = $conn->prepare("UPDATE cart SET qty = ? WHERE id = ? AND user_id = ?");
            $stmt->bind_param("iii", $qty, $cartId, $userId);
            $stmt->execute();
            setFlash('success', 'Keranjang diperbarui.');
        }
        redirect('cart.php');
    }
    
    if (isset($_POST['remove_item'])) {
        $cartId = (int)$_POST['cart_id'];
        $stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $cartId, $userId);
        $stmt->execute();
        setFlash('success', 'Produk dihapus dari keranjang.');
        redirect('cart.php');
    }
}

// Get cart items
$cartQuery = "SELECT c.*, p.nama, p.harga, p.stok, p.gambar, cat.nama_kategori
              FROM cart c
              JOIN products p ON c.product_id = p.id
              LEFT JOIN categories cat ON p.category_id = cat.id
              WHERE c.user_id = ?
              ORDER BY c.created_at DESC";
$stmt = $conn->prepare($cartQuery);
$stmt->bind_param("i", $userId);
$stmt->execute();
$cartItems = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Calculate total
$subtotal = 0;
foreach ($cartItems as $item) {
    $subtotal += $item['harga'] * $item['qty'];
}

$pageTitle = 'Keranjang Belanja';
require_once 'includes/header.php';
?>

<!-- Page Header -->
<section class="py-4 bg-white">
    <div class="container">
        <h1 class="section-title mb-0">Keranjang Belanja</h1>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <?php if (empty($cartItems)): ?>
            <div class="empty-state bg-white rounded-custom shadow-custom py-5">
                <i class="bi bi-cart-x"></i>
                <h4>Keranjang Kosong</h4>
                <p>Belum ada produk di keranjang belanja Anda.</p>
                <a href="products.php" class="btn btn-primary-custom mt-3">
                    <i class="bi bi-bag me-2"></i>Mulai Belanja
                </a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <!-- Cart Items -->
                <div class="col-lg-8">
                    <?php foreach ($cartItems as $item): ?>
                        <div class="cart-item">
                            <img src="<?= getProductImage($item['gambar'], $item['product_id']) ?>" 
                                 alt="<?= htmlspecialchars($item['nama']) ?>" 
                                 class="cart-item-image">
                            
                            <div class="cart-item-details">
                                <span class="product-category"><?= htmlspecialchars($item['nama_kategori']) ?></span>
                                <h5 class="mb-1">
                                    <a href="product-detail.php?id=<?= $item['product_id'] ?>" class="text-dark">
                                        <?= htmlspecialchars($item['nama']) ?>
                                    </a>
                                </h5>
                                <p class="text-primary-custom fw-bold mb-2"><?= formatRupiah($item['harga']) ?></p>
                                
                                <form method="POST" class="d-flex align-items-center gap-2">
                                    <input type="hidden" name="cart_id" value="<?= $item['id'] ?>">
                                    <div class="input-group" style="width: 120px;">
                                        <button type="button" class="btn btn-outline-secondary btn-sm" 
                                                onclick="this.parentNode.querySelector('input').stepDown(); this.form.submit();">-</button>
                                        <input type="number" name="qty" class="form-control form-control-sm text-center" 
                                               value="<?= $item['qty'] ?>" min="1" max="<?= $item['stok'] ?>"
                                               onchange="this.form.submit();">
                                        <button type="button" class="btn btn-outline-secondary btn-sm" 
                                                onclick="this.parentNode.querySelector('input').stepUp(); this.form.submit();">+</button>
                                    </div>
                                    <input type="hidden" name="update_cart" value="1">
                                </form>
                                
                                <?php if ($item['qty'] > $item['stok']): ?>
                                    <small class="text-danger">
                                        <i class="bi bi-exclamation-triangle"></i> Stok tersisa: <?= $item['stok'] ?>
                                    </small>
                                <?php endif; ?>
                            </div>
                            
                            <div class="text-end">
                                <p class="fw-bold text-dark mb-2"><?= formatRupiah($item['harga'] * $item['qty']) ?></p>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="cart_id" value="<?= $item['id'] ?>">
                                    <button type="submit" name="remove_item" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <div class="mt-3">
                        <a href="products.php" class="btn btn-outline-custom">
                            <i class="bi bi-arrow-left me-2"></i>Lanjut Belanja
                        </a>
                    </div>
                </div>
                
                <!-- Cart Summary -->
                <div class="col-lg-4">
                    <div class="cart-summary">
                        <h5 class="fw-bold mb-4">Ringkasan Belanja</h5>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <span>Subtotal (<?= count($cartItems) ?> produk)</span>
                            <span class="fw-bold"><?= formatRupiah($subtotal) ?></span>
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between mb-4">
                            <span class="fw-bold">Total</span>
                            <span class="fs-4 fw-bold text-primary-custom"><?= formatRupiah($subtotal) ?></span>
                        </div>
                        
                        <a href="checkout.php" class="btn btn-primary-custom w-100 btn-lg">
                            <i class="bi bi-credit-card me-2"></i>Checkout
                        </a>
                        
                        <div class="mt-4 pt-3 border-top">
                            <small class="text-muted">
                                <i class="bi bi-shield-check me-1"></i> Transaksi aman & terpercaya
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php 
$conn->close();
require_once 'includes/footer.php'; 
?>
