<?php
/**
 * Helper Functions
 * LokFash - Lokal Fashion E-Commerce
 */

require_once __DIR__ . '/../config/database.php';

/**
 * Format currency to Indonesian Rupiah
 */
function formatRupiah($angka) {
    return 'Rp' . number_format($angka, 0, ',', '.');
}

/**
 * Sanitize input
 */
function sanitize($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Check if user is admin
 */
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Check if user is customer
 */
function isCustomer() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'customer';
}

/**
 * Redirect to URL
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * Set flash message
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Get and clear flash message
 */
function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Display flash message
 */
function displayFlash() {
    $flash = getFlash();
    if ($flash) {
        $type = $flash['type'];
        $message = $flash['message'];
        echo "<div class='alert alert-{$type} alert-dismissible fade show' role='alert'>
                {$message}
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>";
    }
}

/**
 * Get cart count for user
 */
function getCartCount($userId) {
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT SUM(qty) as total FROM cart WHERE user_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $row['total'] ?? 0;
}

/**
 * Get all categories
 */
function getAllCategories() {
    $conn = getConnection();
    $result = $conn->query("SELECT * FROM categories ORDER BY nama_kategori");
    $categories = $result->fetch_all(MYSQLI_ASSOC);
    $conn->close();
    return $categories;
}

/**
 * Upload image
 */
function uploadImage($file, $targetDir = '../assets/images/products/') {
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    
    $fileName = time() . '_' . basename($file['name']);
    $targetFile = $targetDir . $fileName;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    
    // Check if image file is a actual image
    $check = getimagesize($file['tmp_name']);
    if ($check === false) {
        return ['success' => false, 'message' => 'File bukan gambar.'];
    }
    
    // Check file size (max 5MB)
    if ($file['size'] > 5000000) {
        return ['success' => false, 'message' => 'File terlalu besar (max 5MB).'];
    }
    
    // Allow certain file formats
    if (!in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
        return ['success' => false, 'message' => 'Hanya JPG, JPEG, PNG, GIF & WEBP yang diizinkan.'];
    }
    
    if (move_uploaded_file($file['tmp_name'], $targetFile)) {
        return ['success' => true, 'filename' => $fileName];
    } else {
        return ['success' => false, 'message' => 'Gagal mengupload file.'];
    }
}

/**
 * Generate placeholder image URL or product image
 */
function getProductImage($image, $productId = null) {
    // Mapping product ID to Unsplash images
    $unsplashImages = [
        1 => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=500&h=500&fit=crop', // Kaos Polos
        2 => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=500&h=500&fit=crop',  // Hoodie
        3 => 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?w=500&h=500&fit=crop', // Kemeja Flanel
        4 => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=500&h=500&fit=crop', // Jaket Varsity
        5 => 'https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=500&h=500&fit=crop', // T-Shirt Oversize
        6 => 'https://images.unsplash.com/photo-1473966968600-fa801b869a1a?w=500&h=500&fit=crop', // Celana Chino
        7 => 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=500&h=500&fit=crop',  // Celana Jeans
        8 => 'https://images.unsplash.com/photo-1517445312882-bc9910d016b7?w=500&h=500&fit=crop', // Celana Cargo
        9 => 'https://images.unsplash.com/photo-1591195853828-11db59a44f6b?w=500&h=500&fit=crop', // Celana Pendek
        10 => 'https://images.unsplash.com/photo-1556906781-9a412961c28c?w=500&h=500&fit=crop', // Celana Training
        11 => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500&h=500&fit=crop', // Sepatu Sneakers
        12 => 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?w=500&h=500&fit=crop', // Sepatu Kanvas
        13 => 'https://images.unsplash.com/photo-1604001307862-2d953b875079?w=500&h=500&fit=crop', // Sepatu Slip On
        14 => 'https://images.unsplash.com/photo-1460353581641-37baddab0fa2?w=500&h=500&fit=crop', // Sepatu Running
        15 => 'https://images.unsplash.com/photo-1603487742131-4160ec999306?w=500&h=500&fit=crop', // Sandal Casual
    ];
    
    // If product ID is provided and exists in mapping, use Unsplash
    if ($productId && isset($unsplashImages[$productId])) {
        return $unsplashImages[$productId];
    }
    
    // If image starts with http, it's already a URL
    if (!empty($image) && strpos($image, 'http') === 0) {
        return $image;
    }
    
    // If image exists locally
    if (!empty($image) && $image !== 'default.jpg') {
        $localPath = __DIR__ . '/../assets/images/products/' . $image;
        if (file_exists($localPath)) {
            return '../assets/images/products/' . $image;
        }
    }
    
    // Default placeholder
    return 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=500&h=500&fit=crop';
}
?>
