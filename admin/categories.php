<?php
/**
 * Admin Categories - LokFash
 */
$pageTitle = 'Kelola Kategori';
require_once '../includes/admin-header.php';

$conn = getConnection();
$errors = [];
$editCategory = null;

// Handle delete
if (isset($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    
    // Check if category has products
    $checkStmt = $conn->prepare("SELECT COUNT(*) as count FROM products WHERE category_id = ?");
    $checkStmt->bind_param("i", $deleteId);
    $checkStmt->execute();
    $productCount = $checkStmt->get_result()->fetch_assoc()['count'];
    
    if ($productCount > 0) {
        setFlash('danger', 'Kategori tidak dapat dihapus karena masih memiliki ' . $productCount . ' produk.');
    } else {
        $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->bind_param("i", $deleteId);
        
        if ($stmt->execute()) {
            setFlash('success', 'Kategori berhasil dihapus.');
        } else {
            setFlash('danger', 'Gagal menghapus kategori.');
        }
    }
    redirect('categories.php');
}

// Handle edit - load category data
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->bind_param("i", $editId);
    $stmt->execute();
    $editCategory = $stmt->get_result()->fetch_assoc();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaKategori = sanitize($_POST['nama_kategori'] ?? '');
    $categoryId = isset($_POST['category_id']) ? (int)$_POST['category_id'] : 0;
    
    if (empty($namaKategori)) {
        $errors[] = 'Nama kategori wajib diisi.';
    }
    
    if (empty($errors)) {
        if ($categoryId > 0) {
            // Update category
            $stmt = $conn->prepare("UPDATE categories SET nama_kategori = ? WHERE id = ?");
            $stmt->bind_param("si", $namaKategori, $categoryId);
            $message = 'Kategori berhasil diperbarui.';
        } else {
            // Check duplicate
            $checkStmt = $conn->prepare("SELECT id FROM categories WHERE nama_kategori = ?");
            $checkStmt->bind_param("s", $namaKategori);
            $checkStmt->execute();
            
            if ($checkStmt->get_result()->num_rows > 0) {
                $errors[] = 'Kategori sudah ada.';
            } else {
                $stmt = $conn->prepare("INSERT INTO categories (nama_kategori) VALUES (?)");
                $stmt->bind_param("s", $namaKategori);
                $message = 'Kategori berhasil ditambahkan.';
            }
        }
        
        if (empty($errors) && isset($stmt) && $stmt->execute()) {
            setFlash('success', $message);
            redirect('categories.php');
        } elseif (empty($errors)) {
            $errors[] = 'Terjadi kesalahan. Silakan coba lagi.';
        }
    }
}

// Get all categories with product count
$categories = $conn->query("SELECT c.*, COUNT(p.id) as product_count 
                            FROM categories c 
                            LEFT JOIN products p ON c.id = p.category_id 
                            GROUP BY c.id 
                            ORDER BY c.nama_kategori")->fetch_all(MYSQLI_ASSOC);
?>

<!-- Page Header -->
<div class="admin-header">
    <div>
        <h4 class="mb-1">Kelola Kategori</h4>
        <p class="text-muted mb-0">Total <?= count($categories) ?> kategori</p>
    </div>
</div>

<div class="row g-4">
    <!-- Form -->
    <div class="col-md-4">
        <div class="bg-white rounded-custom shadow-custom p-4">
            <h5 class="fw-bold mb-4">
                <?= $editCategory ? 'Edit Kategori' : 'Tambah Kategori Baru' ?>
            </h5>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?= $error ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <?php if ($editCategory): ?>
                    <input type="hidden" name="category_id" value="<?= $editCategory['id'] ?>">
                <?php endif; ?>
                
                <div class="mb-3">
                    <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                    <input type="text" name="nama_kategori" class="form-control form-control-custom" 
                           value="<?= htmlspecialchars($editCategory['nama_kategori'] ?? '') ?>" required>
                </div>
                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-check-circle me-2"></i><?= $editCategory ? 'Simpan' : 'Tambah' ?>
                    </button>
                    <?php if ($editCategory): ?>
                        <a href="categories.php" class="btn btn-outline-secondary">Batal</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Table -->
    <div class="col-md-8">
        <div class="table-custom">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Kategori</th>
                            <th>Jumlah Produk</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($categories)): ?>
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    Belum ada kategori.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($categories as $cat): ?>
                                <tr>
                                    <td><?= $cat['id'] ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($cat['nama_kategori']) ?></strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary"><?= $cat['product_count'] ?> produk</span>
                                    </td>
                                    <td>
                                        <a href="categories.php?edit=<?= $cat['id'] ?>" 
                                           class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="categories.php?delete=<?= $cat['id'] ?>" 
                                           class="btn btn-sm btn-outline-danger" 
                                           onclick="return confirm('Yakin ingin menghapus kategori ini?')" title="Hapus">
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
    </div>
</div>

<?php 
$conn->close();
require_once '../includes/admin-footer.php'; 
?>
