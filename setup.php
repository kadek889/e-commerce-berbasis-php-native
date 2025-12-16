<?php
/**
 * Database Setup Script
 * LokFash - Lokal Fashion E-Commerce
 * 
 * Jalankan file ini sekali untuk setup database dengan password yang benar.
 * Akses via browser: http://localhost/lokfash/setup.php
 */

// Prevent direct access after setup
$lockFile = __DIR__ . '/.setup_complete';

echo "<!DOCTYPE html>
<html lang='id'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Setup LokFash Database</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' rel='stylesheet'>
    <style>
        body { background: #f8f9fa; padding: 50px 0; }
        .setup-card { max-width: 600px; margin: 0 auto; }
    </style>
</head>
<body>
    <div class='container'>
        <div class='setup-card bg-white rounded shadow p-4'>";

if (file_exists($lockFile)) {
    echo "<div class='alert alert-warning'>
            <h4>Setup Sudah Selesai</h4>
            <p>Database sudah di-setup sebelumnya. Hapus file <code>.setup_complete</code> untuk menjalankan ulang setup.</p>
            <a href='index.php' class='btn btn-primary'>Ke Homepage</a>
          </div>";
} else {
    // Database configuration
    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $dbname = 'lokfash_db';
    
    $errors = [];
    $success = [];
    
    try {
        // Connect without database first
        $conn = new mysqli($host, $user, $pass);
        
        if ($conn->connect_error) {
            throw new Exception("Koneksi gagal: " . $conn->connect_error);
        }
        
        // Create database
        $conn->query("CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $success[] = "Database '$dbname' berhasil dibuat/ditemukan.";
        
        // Select database
        $conn->select_db($dbname);
        
        // Create tables
        $tables = [
            "users" => "CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                nama VARCHAR(100) NOT NULL,
                email VARCHAR(100) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                role ENUM('admin', 'customer') DEFAULT 'customer',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB",
            
            "categories" => "CREATE TABLE IF NOT EXISTS categories (
                id INT AUTO_INCREMENT PRIMARY KEY,
                nama_kategori VARCHAR(100) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB",
            
            "products" => "CREATE TABLE IF NOT EXISTS products (
                id INT AUTO_INCREMENT PRIMARY KEY,
                nama VARCHAR(200) NOT NULL,
                harga DECIMAL(12,2) NOT NULL,
                stok INT NOT NULL DEFAULT 0,
                deskripsi TEXT,
                gambar VARCHAR(255) DEFAULT 'default.jpg',
                category_id INT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
            ) ENGINE=InnoDB",
            
            "orders" => "CREATE TABLE IF NOT EXISTS orders (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
                total DECIMAL(12,2) NOT NULL,
                status ENUM('pending', 'processing', 'completed', 'cancelled') DEFAULT 'pending',
                alamat TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            ) ENGINE=InnoDB",
            
            "order_details" => "CREATE TABLE IF NOT EXISTS order_details (
                id INT AUTO_INCREMENT PRIMARY KEY,
                order_id INT NOT NULL,
                product_id INT NOT NULL,
                qty INT NOT NULL,
                subtotal DECIMAL(12,2) NOT NULL,
                FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
                FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
            ) ENGINE=InnoDB",
            
            "cart" => "CREATE TABLE IF NOT EXISTS cart (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                product_id INT NOT NULL,
                qty INT NOT NULL DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
                UNIQUE KEY unique_cart_item (user_id, product_id)
            ) ENGINE=InnoDB"
        ];
        
        foreach ($tables as $name => $sql) {
            if ($conn->query($sql)) {
                $success[] = "Tabel '$name' berhasil dibuat.";
            } else {
                $errors[] = "Gagal membuat tabel '$name': " . $conn->error;
            }
        }
        
        // Generate proper password hash
        $passwordHash = password_hash('password', PASSWORD_DEFAULT);
        
        // Check if admin exists
        $result = $conn->query("SELECT id FROM users WHERE email = 'admin@lokfash.com'");
        if ($result->num_rows == 0) {
            // Insert admin
            $stmt = $conn->prepare("INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, 'admin')");
            $adminName = 'Admin LokFash';
            $adminEmail = 'admin@lokfash.com';
            $stmt->bind_param("sss", $adminName, $adminEmail, $passwordHash);
            if ($stmt->execute()) {
                $success[] = "Admin berhasil dibuat (admin@lokfash.com / password)";
            }
        } else {
            // Update admin password
            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = 'admin@lokfash.com'");
            $stmt->bind_param("s", $passwordHash);
            $stmt->execute();
            $success[] = "Password admin diperbarui.";
        }
        
        // Insert categories if not exist
        $result = $conn->query("SELECT id FROM categories LIMIT 1");
        if ($result->num_rows == 0) {
            $conn->query("INSERT INTO categories (nama_kategori) VALUES ('Pakaian'), ('Celana'), ('Sepatu')");
            $success[] = "Kategori berhasil ditambahkan.";
        }
        
        // Insert products if not exist
        $result = $conn->query("SELECT id FROM products LIMIT 1");
        if ($result->num_rows == 0) {
            $products = [
                // Pakaian
                ['Kaos Polos Cotton Lokal', 75000, 50, 'Kaos polos berbahan cotton combed 30s yang nyaman dan adem.', 1],
                ['Hoodie Lokal Nusantara', 185000, 30, 'Hoodie premium dengan bahan fleece tebal.', 1],
                ['Kemeja Flanel Lokal', 150000, 40, 'Kemeja flanel berkualitas tinggi dengan motif kotak-kotak klasik.', 1],
                ['Jaket Varsity Lokal', 220000, 25, 'Jaket varsity dengan kombinasi bahan parasut dan fleece.', 1],
                ['T-Shirt Oversize Lokal', 95000, 60, 'T-shirt oversize trendy dengan bahan cotton bamboo.', 1],
                // Celana
                ['Celana Chino Lokal', 160000, 35, 'Celana chino slim fit dengan bahan twill cotton.', 2],
                ['Celana Jeans Lokal', 210000, 45, 'Celana jeans denim premium dengan washing efek vintage.', 2],
                ['Celana Cargo Lokal', 190000, 30, 'Celana cargo dengan banyak kantong fungsional.', 2],
                ['Celana Pendek Lokal', 110000, 55, 'Celana pendek santai dengan bahan cotton twill.', 2],
                ['Celana Training Lokal', 130000, 40, 'Celana training dengan bahan dry-fit yang cepat kering.', 2],
                // Sepatu
                ['Sepatu Sneakers Lokal', 275000, 25, 'Sneakers casual dengan desain modern.', 3],
                ['Sepatu Kanvas Lokal', 185000, 40, 'Sepatu kanvas klasik yang timeless.', 3],
                ['Sepatu Slip On Lokal', 165000, 35, 'Sepatu slip on praktis tanpa tali.', 3],
                ['Sepatu Running Lokal', 320000, 20, 'Sepatu running dengan teknologi cushion.', 3],
                ['Sandal Casual Lokal', 95000, 50, 'Sandal casual dengan bahan kulit sintetis premium.', 3]
            ];
            
            $stmt = $conn->prepare("INSERT INTO products (nama, harga, stok, deskripsi, category_id) VALUES (?, ?, ?, ?, ?)");
            foreach ($products as $p) {
                $stmt->bind_param("sdisi", $p[0], $p[1], $p[2], $p[3], $p[4]);
                $stmt->execute();
            }
            $success[] = "15 produk dummy berhasil ditambahkan.";
        }
        
        // Insert sample customers if not exist
        $result = $conn->query("SELECT id FROM users WHERE email = 'budi@email.com'");
        if ($result->num_rows == 0) {
            $stmt = $conn->prepare("INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, 'customer')");
            
            $customers = [
                ['Budi Santoso', 'budi@email.com'],
                ['Siti Rahayu', 'siti@email.com']
            ];
            
            foreach ($customers as $c) {
                $stmt->bind_param("sss", $c[0], $c[1], $passwordHash);
                $stmt->execute();
            }
            $success[] = "Sample customer berhasil ditambahkan.";
        } else {
            // Update customer passwords
            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE role = 'customer'");
            $stmt->bind_param("s", $passwordHash);
            $stmt->execute();
            $success[] = "Password customer diperbarui.";
        }
        
        $conn->close();
        
        // Create lock file
        file_put_contents($lockFile, date('Y-m-d H:i:s'));
        
    } catch (Exception $e) {
        $errors[] = $e->getMessage();
    }
    
    // Display results
    echo "<h2 class='mb-4'>🏪 Setup LokFash Database</h2>";
    
    if (!empty($errors)) {
        echo "<div class='alert alert-danger'><h5>Errors:</h5><ul class='mb-0'>";
        foreach ($errors as $err) {
            echo "<li>$err</li>";
        }
        echo "</ul></div>";
    }
    
    if (!empty($success)) {
        echo "<div class='alert alert-success'><h5>✅ Berhasil:</h5><ul class='mb-0'>";
        foreach ($success as $msg) {
            echo "<li>$msg</li>";
        }
        echo "</ul></div>";
    }
    
    echo "<div class='mt-4 p-3 bg-light rounded'>
            <h5>📋 Akun Login</h5>
            <table class='table table-sm mb-0'>
                <tr><th>Role</th><th>Email</th><th>Password</th></tr>
                <tr><td>Admin</td><td><code>admin@lokfash.com</code></td><td><code>password</code></td></tr>
                <tr><td>Customer</td><td><code>budi@email.com</code></td><td><code>password</code></td></tr>
            </table>
          </div>";
    
    echo "<div class='mt-4'>
            <a href='index.php' class='btn btn-primary me-2'>Ke Homepage</a>
            <a href='admin/login.php' class='btn btn-secondary'>Admin Login</a>
          </div>";
}

echo "</div></div></body></html>";
?>
