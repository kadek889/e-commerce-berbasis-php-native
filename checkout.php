<?php
/**
 * Checkout - LokFash
 */
require_once 'includes/functions.php';

// Check if user is logged in
if (!isLoggedIn() || !isCustomer()) {
    setFlash('warning', 'Silakan login terlebih dahulu.');
    redirect('login.php');
}

$conn = getConnection();
$userId = $_SESSION['user_id'];

// Get cart items
$cartQuery = "SELECT c.*, p.nama, p.harga, p.stok, p.gambar
              FROM cart c
              JOIN products p ON c.product_id = p.id
              WHERE c.user_id = ?";
$stmt = $conn->prepare($cartQuery);
$stmt->bind_param("i", $userId);
$stmt->execute();
$cartItems = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Redirect if cart is empty
if (empty($cartItems)) {
    setFlash('warning', 'Keranjang belanja kosong.');
    redirect('cart.php');
}

// Calculate total
$subtotal = 0;
$stockError = false;
foreach ($cartItems as $item) {
    $subtotal += $item['harga'] * $item['qty'];
    if ($item['qty'] > $item['stok']) {
        $stockError = true;
    }
}

$errors = [];

// Process checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $alamat = sanitize($_POST['alamat'] ?? '');
    
    if (empty($alamat)) {
        $errors[] = 'Alamat pengiriman wajib diisi.';
    }
    
    if ($stockError) {
        $errors[] = 'Beberapa produk memiliki jumlah melebihi stok. Silakan update keranjang.';
    }
    
    if (empty($errors)) {
        // Start transaction
        $conn->begin_transaction();
        
        try {
            // Create order
            $orderStmt = $conn->prepare("INSERT INTO orders (user_id, total, alamat, status) VALUES (?, ?, ?, 'pending')");
            $orderStmt->bind_param("ids", $userId, $subtotal, $alamat);
            $orderStmt->execute();
            $orderId = $conn->insert_id;
            
            // Add order details and update stock
            foreach ($cartItems as $item) {
                $itemSubtotal = $item['harga'] * $item['qty'];
                
                // Insert order detail
                $detailStmt = $conn->prepare("INSERT INTO order_details (order_id, product_id, qty, subtotal) VALUES (?, ?, ?, ?)");
                $detailStmt->bind_param("iiid", $orderId, $item['product_id'], $item['qty'], $itemSubtotal);
                $detailStmt->execute();
                
                // Update product stock
                $updateStock = $conn->prepare("UPDATE products SET stok = stok - ? WHERE id = ?");
                $updateStock->bind_param("ii", $item['qty'], $item['product_id']);
                $updateStock->execute();
            }
            
            // Clear cart
            $clearCart = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
            $clearCart->bind_param("i", $userId);
            $clearCart->execute();
            
            // Commit transaction
            $conn->commit();
            
            setFlash('success', 'Pesanan berhasil dibuat! Nomor pesanan: #' . str_pad($orderId, 6, '0', STR_PAD_LEFT));
            redirect('orders.php');
            
        } catch (Exception $e) {
            $conn->rollback();
            $errors[] = 'Terjadi kesalahan. Silakan coba lagi.';
        }
    }
}

$pageTitle = 'Checkout';
require_once 'includes/header.php';
?>

<!-- Page Header -->
<section class="py-4 bg-white">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="cart.php" class="text-primary-custom">Keranjang</a></li>
                <li class="breadcrumb-item active">Checkout</li>
            </ol>
        </nav>
        <h1 class="section-title mb-0">Checkout</h1>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <?php if ($stockError): ?>
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Beberapa produk memiliki jumlah melebihi stok. 
                <a href="cart.php" class="alert-link">Perbarui keranjang</a>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="row g-4">
                <!-- Shipping Details -->
                <div class="col-lg-8">
                    <div class="bg-white rounded-custom shadow-custom p-4 mb-4">
                        <h5 class="fw-bold mb-4">
                            <i class="bi bi-person me-2 text-primary-custom"></i>
                            Informasi Penerima
                        </h5>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control form-control-custom" 
                                       value="<?= htmlspecialchars($_SESSION['nama']) ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control form-control-custom" 
                                       value="<?= htmlspecialchars($_SESSION['email']) ?>" readonly>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-custom shadow-custom p-4 mb-4">
                        <h5 class="fw-bold mb-4">
                            <i class="bi bi-geo-alt me-2 text-primary-custom"></i>
                            Alamat Pengiriman
                        </h5>
                        
                        <div class="mb-3">
                            <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                            <textarea name="alamat" class="form-control form-control-custom" rows="3" 
                                      placeholder="Masukkan alamat lengkap termasuk RT/RW, Kelurahan, Kecamatan, Kota, Kode Pos" 
                                      required><?= isset($_POST['alamat']) ? htmlspecialchars($_POST['alamat']) : '' ?></textarea>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-custom shadow-custom p-4">
                        <h5 class="fw-bold mb-4">
                            <i class="bi bi-bag me-2 text-primary-custom"></i>
                            Produk Dipesan (<?= count($cartItems) ?> item)
                        </h5>
                        
                        <?php foreach ($cartItems as $item): ?>
                            <div class="d-flex gap-3 align-items-center py-3 <?= $item !== end($cartItems) ? 'border-bottom' : '' ?>">
                                <img src="<?= getProductImage($item['gambar'], $item['product_id']) ?>" 
                                     alt="<?= htmlspecialchars($item['nama']) ?>" 
                                     class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1"><?= htmlspecialchars($item['nama']) ?></h6>
                                    <small class="text-muted"><?= $item['qty'] ?> x <?= formatRupiah($item['harga']) ?></small>
                                </div>
                                <div class="text-end">
                                    <span class="fw-bold"><?= formatRupiah($item['harga'] * $item['qty']) ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="col-lg-4">
                    <div class="cart-summary">
                        <h5 class="fw-bold mb-4">Ringkasan Pesanan</h5>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span><?= formatRupiah($subtotal) ?></span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Ongkos Kirim</span>
                            <span class="text-success">Gratis</span>
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between mb-4">
                            <span class="fw-bold">Total Pembayaran</span>
                            <span class="fs-4 fw-bold text-primary-custom"><?= formatRupiah($subtotal) ?></span>
                        </div>
                        
                        <button type="submit" class="btn btn-primary-custom w-100 btn-lg" 
                                <?= $stockError ? 'disabled' : '' ?>>
                            <i class="bi bi-check-circle me-2"></i>Buat Pesanan
                        </button>
                        
                        <p class="text-center text-muted small mt-3 mb-0">
                            Dengan menekan tombol di atas, Anda menyetujui syarat dan ketentuan yang berlaku.
                        </p>
                        
                        <div class="mt-4 pt-3 border-top">
                            <div class="d-flex align-items-center gap-2 text-muted small mb-2">
                                <i class="bi bi-shield-check text-success"></i>
                                <span>Transaksi aman & terpercaya</span>
                            </div>
                            <div class="d-flex align-items-center gap-2 text-muted small">
                                <i class="bi bi-truck text-success"></i>
                                <span>Pengiriman gratis se-Indonesia</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<?php 
$conn->close();
require_once 'includes/footer.php'; 
?>
