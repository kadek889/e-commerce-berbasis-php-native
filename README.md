# 🏪 LokFash - Lokal Fashion E-Commerce

Website e-commerce sederhana menggunakan PHP Native dengan database MySQL untuk menjual produk fashion dari brand lokal Indonesia.

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white)

## 📋 Deskripsi

**LokFash** (Lokal Fashion) adalah toko online yang menjual produk fashion dari brand lokal Indonesia, dengan tujuan mendukung produk UMKM dan fashion lokal.

## ✨ Fitur

### 👤 Customer
- ✅ Registrasi & Login
- ✅ Melihat daftar produk
- ✅ Filter produk berdasarkan kategori
- ✅ Detail produk
- ✅ Keranjang belanja (Cart)
- ✅ Checkout sederhana
- ✅ Melihat riwayat pesanan
- ✅ Logout

### 🔐 Admin
- ✅ Login admin
- ✅ Dashboard dengan statistik
- ✅ CRUD Produk (Tambah, Edit, Hapus)
- ✅ CRUD Kategori
- ✅ Melihat daftar customer
- ✅ Melihat & kelola pesanan customer
- ✅ Update status pesanan
- ✅ Logout

## 🗂️ Kategori Produk

1. **Pakaian** - Kaos, Hoodie, Kemeja, Jaket, T-Shirt
2. **Celana** - Chino, Jeans, Cargo, Pendek, Training
3. **Sepatu** - Sneakers, Kanvas, Slip On, Running, Sandal

## 🛠️ Teknologi

- **Backend:** PHP Native (tanpa framework)
- **Database:** MySQL
- **Frontend:** HTML, CSS, Bootstrap 5
- **Icons:** Bootstrap Icons
- **Fonts:** Plus Jakarta Sans (Google Fonts)

## 📁 Struktur Project

```
lokfash/
├── admin/                  # Admin panel
│   ├── index.php          # Dashboard admin
│   ├── login.php          # Login admin
│   ├── logout.php         # Logout admin
│   ├── products.php       # Kelola produk
│   ├── product-form.php   # Form tambah/edit produk
│   ├── categories.php     # Kelola kategori
│   ├── orders.php         # Daftar pesanan
│   ├── order-detail.php   # Detail pesanan
│   └── customers.php      # Daftar customer
├── assets/
│   ├── css/
│   │   └── style.css      # Custom stylesheet
│   └── images/
│       └── products/      # Gambar produk
├── config/
│   └── database.php       # Konfigurasi database
├── database/
│   └── lokfash_db.sql     # SQL setup & dummy data
├── includes/
│   ├── functions.php      # Helper functions
│   ├── header.php         # Customer header
│   ├── footer.php         # Customer footer
│   ├── admin-header.php   # Admin header
│   └── admin-footer.php   # Admin footer
├── index.php              # Homepage
├── products.php           # Daftar produk
├── product-detail.php     # Detail produk
├── login.php              # Login customer
├── register.php           # Registrasi customer
├── logout.php             # Logout customer
├── cart.php               # Keranjang belanja
├── checkout.php           # Checkout
├── orders.php             # Riwayat pesanan customer
└── README.md              # Dokumentasi
```

## 🗄️ Struktur Database

### Tabel `users`
| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary Key |
| nama | VARCHAR(100) | Nama lengkap |
| email | VARCHAR(100) | Email (unique) |
| password | VARCHAR(255) | Password (hashed) |
| role | ENUM | 'admin' atau 'customer' |
| created_at | TIMESTAMP | Waktu registrasi |

### Tabel `categories`
| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary Key |
| nama_kategori | VARCHAR(100) | Nama kategori |
| created_at | TIMESTAMP | Waktu dibuat |

### Tabel `products`
| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary Key |
| nama | VARCHAR(200) | Nama produk |
| harga | DECIMAL(12,2) | Harga produk |
| stok | INT | Jumlah stok |
| deskripsi | TEXT | Deskripsi produk |
| gambar | VARCHAR(255) | Nama file gambar |
| category_id | INT | Foreign Key ke categories |
| created_at | TIMESTAMP | Waktu dibuat |

### Tabel `orders`
| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary Key |
| user_id | INT | Foreign Key ke users |
| tanggal | DATETIME | Tanggal pesanan |
| total | DECIMAL(12,2) | Total pembayaran |
| status | ENUM | pending/processing/completed/cancelled |
| alamat | TEXT | Alamat pengiriman |

### Tabel `order_details`
| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary Key |
| order_id | INT | Foreign Key ke orders |
| product_id | INT | Foreign Key ke products |
| qty | INT | Jumlah item |
| subtotal | DECIMAL(12,2) | Subtotal item |

### Tabel `cart`
| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary Key |
| user_id | INT | Foreign Key ke users |
| product_id | INT | Foreign Key ke products |
| qty | INT | Jumlah item |

## 🚀 Instalasi

### Prasyarat
- XAMPP / WAMP / LAMP dengan PHP 7.4+
- MySQL 5.7+
- Web browser modern

### Langkah Instalasi

1. **Clone atau download project**
   ```bash
   # Letakkan folder 'lokfash' di dalam folder htdocs (XAMPP)
   # Contoh: C:/xampp/htdocs/lokfash
   ```

2. **Jalankan Setup Otomatis (RECOMMENDED)**
   ```
   Buka browser dan akses: http://localhost/lokfash/setup.php
   ```
   Script ini akan otomatis:
   - Membuat database `lokfash_db`
   - Membuat semua tabel
   - Menambahkan data dummy (15 produk, 3 kategori)
   - Membuat akun admin dan customer dengan password yang benar

3. **ATAU Import Manual via phpMyAdmin**
   ```bash
   # Buka phpMyAdmin (http://localhost/phpmyadmin)
   # Buat database baru: lokfash_db
   # Import file: database/lokfash_db.sql
   ```

4. **Konfigurasi database** (jika perlu)
   ```php
   # Edit file: config/database.php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');  // Sesuaikan jika ada password
   define('DB_NAME', 'lokfash_db');
   ```

5. **Akses website**
   ```
   Customer: http://localhost/lokfash/
   Admin: http://localhost/lokfash/admin/
   ```

## 🔑 Akun Demo

### Admin
- **Email:** admin@lokfash.com
- **Password:** password

### Customer
- **Email:** budi@email.com
- **Password:** password

> ⚠️ **PENTING:** Jika login tidak bekerja setelah import SQL manual, jalankan `setup.php` untuk regenerate password hash yang benar.

## 🔒 Keamanan

- Password di-hash menggunakan `password_hash()` dengan algoritma bcrypt
- Verifikasi password menggunakan `password_verify()`
- Input di-sanitize untuk mencegah XSS
- Prepared statements untuk mencegah SQL Injection
- Session-based authentication

## 📸 Screenshot

### Homepage
Menampilkan hero section, kategori produk, dan produk terbaru.

### Product List
Menampilkan semua produk dengan filter kategori dan pencarian.

### Shopping Cart
Keranjang belanja dengan update quantity dan hapus item.

### Admin Dashboard
Dashboard dengan statistik produk, pesanan, customer, dan pendapatan.

## 🎯 Tujuan Project

- ✅ Cocok untuk project kuliah / portofolio
- ✅ Fokus ke konsep dasar e-commerce
- ✅ Mudah dikembangkan ke fitur lanjutan
- ✅ Clean code dan terstruktur
- ✅ Responsive design (mobile & desktop)

## 🔮 Pengembangan Lanjutan

Fitur yang bisa ditambahkan:
- [ ] Integrasi payment gateway (Midtrans, dll)
- [ ] Upload gambar produk
- [ ] Review & rating produk
- [ ] Wishlist
- [ ] Kupon diskon
- [ ] Laporan penjualan
- [ ] Export data ke Excel/PDF
- [ ] Notifikasi email
- [ ] Multiple admin roles

## 📄 Lisensi

Project ini dibuat untuk tujuan edukasi.

---

**Dibuat dengan ❤️ untuk mendukung UMKM Indonesia**
