<?php
/**
 * Admin Product Form - LokFash
 */
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    setFlash('danger', 'Akses ditolak!');
    redirect('login.php');
}

$conn = getConnection();
$categories = getAllCategories();

$isEdit = false;
$product = [
    'id' => 0,
    'nama' => '',
    'harga' => '',
    'stok' => 0,
    'deskripsi' => '',
    'gambar' => '',
    'category_id' => ''
];
$errors = [];

// Check if editing
if (isset($_GET['id'])) {
    $productId = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $productId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $product = $result->fetch_assoc();
        $isEdit = true;
    } else {
        setFlash('danger', 'Produk tidak ditemukan.');
        redirect('products.php');
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product['nama'] = sanitize($_POST['nama'] ?? '');
    $product['harga'] = (float)($_POST['harga'] ?? 0);
    $product['stok'] = (int)($_POST['stok'] ?? 0);
    $product['deskripsi'] = sanitize($_POST['deskripsi'] ?? '');
    $product['category_id'] = (int)($_POST['category_id'] ?? 0);
    
    // Validation
    if (empty($product['nama'])) {
        $errors[] = 'Nama produk wajib diisi.';
    }
    
    if ($product['harga'] <= 0) {
        $errors[] = 'Harga harus lebih dari 0.';
    }
    
    if ($product['stok'] < 0) {
        $errors[] = 'Stok tidak boleh negatif.';
    }
    
    if ($product['category_id'] <= 0) {
        $errors[] = 'Kategori wajib dipilih.';
    }
    
    // Handle image upload
    $gambar = $isEdit ? $product['gambar'] : 'default.jpg';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $uploadResult = uploadImage($_FILES['gambar']);
        if ($uploadResult['success']) {
            $gambar = $uploadResult['filename'];
        } else {
            $errors[] = $uploadResult['message'];
        }
    }
    
    if (empty($errors)) {
        if ($isEdit) {
            // Update product
            $stmt = $conn->prepare("UPDATE products SET nama = ?, harga = ?, stok = ?, deskripsi = ?, gambar = ?, category_id = ? WHERE id = ?");
            $stmt->bind_param("sdissii", $product['nama'], $product['harga'], $product['stok'], $product['deskripsi'], $gambar, $product['category_id'], $product['id']);
        } else {
            // Insert new product
            $stmt = $conn->prepare("INSERT INTO products (nama, harga, stok, deskripsi, gambar, category_id) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sdissi", $product['nama'], $product['harga'], $product['stok'], $product['deskripsi'], $gambar, $product['category_id']);
        }
        
        if ($stmt->execute()) {
            setFlash('success', $isEdit ? 'Produk berhasil diperbarui.' : 'Produk berhasil ditambahkan.');
            redirect('products.php');
        } else {
            $errors[] = 'Terjadi kesalahan. Silakan coba lagi.';
        }
    }
}

$pageTitle = $isEdit ? 'Edit Produk' : 'Tambah Produk';
require_once '../includes/admin-header.php';
?>

<!-- Page Header -->
<div class="admin-header">
    <div>
        <h4 class="mb-1"><?= $isEdit ? 'Edit Produk' : 'Tambah Produk Baru' ?></h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="products.php" class="text-primary-custom">Produk</a></li>
                <li class="breadcrumb-item active"><?= $isEdit ? 'Edit' : 'Tambah' ?></li>
            </ol>
        </nav>
    </div>
    <a href="products.php" class="btn btn-outline-custom">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<!-- Form -->
<div class="bg-white rounded-custom shadow-custom p-4">
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= $error ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    
    <form method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label">Nama Produk <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control form-control-custom" 
                           value="<?= htmlspecialchars($product['nama']) ?>" required>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="harga" class="form-control form-control-custom" 
                               value="<?= $product['harga'] ?>" min="0" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stok <span class="text-danger">*</span></label>
                        <input type="number" name="stok" class="form-control form-control-custom" 
                               value="<?= $product['stok'] ?>" min="0" required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Kategori <span class="text-danger">*</span></label>
                    <select name="category_id" class="form-select form-control-custom" required>
                        <option value="">Pilih Kategori</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= $product['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['nama_kategori']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control form-control-custom" rows="5"><?= htmlspecialchars($product['deskripsi']) ?></textarea>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label">Gambar Produk</label>
                    <input type="file" name="gambar" class="form-control form-control-custom" accept="image/*">
                    <small class="text-muted">Format: JPG, PNG, GIF, WEBP. Max 5MB</small>
                </div>
                
                <?php if ($isEdit && !empty($product['gambar'])): ?>
                    <div class="mt-3">
                        <label class="form-label">Gambar Saat Ini:</label>
                        <div class="p-3 bg-light rounded text-center">
                            <img src="https://via.placeholder.com/200x200/e8d5c4/8b7355?text=<?= urlencode($product['nama']) ?>" 
                                 alt="Current Image" class="img-fluid rounded" style="max-height: 200px;">
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <hr>
        
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary-custom">
                <i class="bi bi-check-circle me-2"></i><?= $isEdit ? 'Simpan Perubahan' : 'Tambah Produk' ?>
            </button>
            <a href="products.php" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>

<?php 
$conn->close();
require_once '../includes/admin-footer.php'; 
?>
