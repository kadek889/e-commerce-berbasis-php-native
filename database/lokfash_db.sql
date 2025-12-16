-- =====================================================
-- LokFash Database Setup
-- Lokal Fashion E-Commerce
-- =====================================================

-- Create database
CREATE DATABASE IF NOT EXISTS lokfash_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lokfash_db;

-- =====================================================
-- Table: users
-- =====================================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'customer') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- Table: categories
-- =====================================================
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- Table: products
-- =====================================================
CREATE TABLE IF NOT EXISTS products (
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
) ENGINE=InnoDB;

-- =====================================================
-- Table: orders
-- =====================================================
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(12,2) NOT NULL,
    status ENUM('pending', 'processing', 'completed', 'cancelled') DEFAULT 'pending',
    alamat TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- Table: order_details
-- =====================================================
CREATE TABLE IF NOT EXISTS order_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    qty INT NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- Table: cart (for shopping cart)
-- =====================================================
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    qty INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_item (user_id, product_id)
) ENGINE=InnoDB;

-- =====================================================
-- Insert Default Admin
-- Password: password
-- =====================================================
INSERT INTO users (nama, email, password, role) VALUES 
('Admin LokFash', 'admin@lokfash.com', '$2y$10$HfzIhGCCaxqyaIdGgjARSuOKAcm1Uy82YfLuNaajn6JrjLWy9Sj/W', 'admin');

-- =====================================================
-- Insert Categories
-- =====================================================
INSERT INTO categories (nama_kategori) VALUES 
('Pakaian'),
('Celana'),
('Sepatu');

-- =====================================================
-- Insert Dummy Products - Pakaian (Category ID: 1)
-- =====================================================
INSERT INTO products (nama, harga, stok, deskripsi, gambar, category_id) VALUES 
('Kaos Polos Cotton Lokal', 75000, 50, 'Kaos polos berbahan cotton combed 30s yang nyaman dan adem. Produk UMKM lokal dengan kualitas premium.', 'kaos-polos.jpg', 1),
('Hoodie Lokal Nusantara', 185000, 30, 'Hoodie premium dengan bahan fleece tebal. Desain minimalis khas Indonesia. Cocok untuk cuaca dingin.', 'hoodie-lokal.jpg', 1),
('Kemeja Flanel Lokal', 150000, 40, 'Kemeja flanel berkualitas tinggi dengan motif kotak-kotak klasik. Bahan lembut dan tidak panas.', 'kemeja-flanel.jpg', 1),
('Jaket Varsity Lokal', 220000, 25, 'Jaket varsity dengan kombinasi bahan parasut dan fleece. Gaya casual sporty untuk aktivitas sehari-hari.', 'jaket-varsity.jpg', 1),
('T-Shirt Oversize Lokal', 95000, 60, 'T-shirt oversize trendy dengan bahan cotton bamboo yang ramah lingkungan. Nyaman untuk daily wear.', 'tshirt-oversize.jpg', 1);

-- =====================================================
-- Insert Dummy Products - Celana (Category ID: 2)
-- =====================================================
INSERT INTO products (nama, harga, stok, deskripsi, gambar, category_id) VALUES 
('Celana Chino Lokal', 160000, 35, 'Celana chino slim fit dengan bahan twill cotton. Formal namun tetap casual untuk berbagai acara.', 'celana-chino.jpg', 2),
('Celana Jeans Lokal', 210000, 45, 'Celana jeans denim premium dengan washing efek vintage. Nyaman dipakai seharian.', 'celana-jeans.jpg', 2),
('Celana Cargo Lokal', 190000, 30, 'Celana cargo dengan banyak kantong fungsional. Cocok untuk outdoor dan adventure.', 'celana-cargo.jpg', 2),
('Celana Pendek Lokal', 110000, 55, 'Celana pendek santai dengan bahan cotton twill. Ideal untuk cuaca panas Indonesia.', 'celana-pendek.jpg', 2),
('Celana Training Lokal', 130000, 40, 'Celana training dengan bahan dry-fit yang cepat kering. Sempurna untuk olahraga.', 'celana-training.jpg', 2);

-- =====================================================
-- Insert Dummy Products - Sepatu (Category ID: 3)
-- =====================================================
INSERT INTO products (nama, harga, stok, deskripsi, gambar, category_id) VALUES 
('Sepatu Sneakers Lokal', 275000, 25, 'Sneakers casual dengan desain modern. Sol karet anti-slip untuk kenyamanan maksimal.', 'sepatu-sneakers.jpg', 3),
('Sepatu Kanvas Lokal', 185000, 40, 'Sepatu kanvas klasik yang timeless. Ringan dan cocok untuk aktivitas sehari-hari.', 'sepatu-kanvas.jpg', 3),
('Sepatu Slip On Lokal', 165000, 35, 'Sepatu slip on praktis tanpa tali. Mudah dipakai dengan gaya yang tetap stylish.', 'sepatu-slipon.jpg', 3),
('Sepatu Running Lokal', 320000, 20, 'Sepatu running dengan teknologi cushion untuk kenyamanan berlari. Desain aerodinamis.', 'sepatu-running.jpg', 3),
('Sandal Casual Lokal', 95000, 50, 'Sandal casual dengan bahan kulit sintetis premium. Nyaman untuk jalan-jalan santai.', 'sandal-casual.jpg', 3);

-- =====================================================
-- Insert Sample Customer
-- Password: password
-- =====================================================
INSERT INTO users (nama, email, password, role) VALUES 
('Budi Santoso', 'budi@email.com', '$2y$10$HfzIhGCCaxqyaIdGgjARSuOKAcm1Uy82YfLuNaajn6JrjLWy9Sj/W', 'customer'),
('Siti Rahayu', 'siti@email.com', '$2y$10$HfzIhGCCaxqyaIdGgjARSuOKAcm1Uy82YfLuNaajn6JrjLWy9Sj/W', 'customer');
