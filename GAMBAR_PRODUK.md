# 📸 Gambar Produk Dummy LokFash

Berikut adalah daftar URL gambar **GRATIS** dari Unsplash dan Pexels yang bisa digunakan untuk produk dummy LokFash.

> **Catatan:** Semua gambar dari Unsplash dan Pexels adalah gratis untuk penggunaan komersial tanpa atribusi.

---

## 👕 KATEGORI: PAKAIAN

### 1. Kaos Polos Cotton Lokal
```
https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=500&h=500&fit=crop
```
![Kaos Polos](https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=300&h=300&fit=crop)

### 2. Hoodie Lokal Nusantara
```
https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=500&h=500&fit=crop
```
![Hoodie](https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=300&h=300&fit=crop)

### 3. Kemeja Flanel Lokal
```
https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?w=500&h=500&fit=crop
```
![Kemeja Flanel](https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?w=300&h=300&fit=crop)

### 4. Jaket Varsity Lokal
```
https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=500&h=500&fit=crop
```
![Jaket Varsity](https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=300&h=300&fit=crop)

### 5. T-Shirt Oversize Lokal
```
https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=500&h=500&fit=crop
```
![T-Shirt Oversize](https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=300&h=300&fit=crop)

---

## 👖 KATEGORI: CELANA

### 6. Celana Chino Lokal
```
https://images.unsplash.com/photo-1473966968600-fa801b869a1a?w=500&h=500&fit=crop
```
![Celana Chino](https://images.unsplash.com/photo-1473966968600-fa801b869a1a?w=300&h=300&fit=crop)

### 7. Celana Jeans Lokal
```
https://images.unsplash.com/photo-1542272604-787c3835535d?w=500&h=500&fit=crop
```
![Celana Jeans](https://images.unsplash.com/photo-1542272604-787c3835535d?w=300&h=300&fit=crop)

### 8. Celana Cargo Lokal
```
https://images.unsplash.com/photo-1517445312882-bc9910d016b7?w=500&h=500&fit=crop
```
![Celana Cargo](https://images.unsplash.com/photo-1517445312882-bc9910d016b7?w=300&h=300&fit=crop)

### 9. Celana Pendek Lokal
```
https://images.unsplash.com/photo-1591195853828-11db59a44f6b?w=500&h=500&fit=crop
```
![Celana Pendek](https://images.unsplash.com/photo-1591195853828-11db59a44f6b?w=300&h=300&fit=crop)

### 10. Celana Training Lokal
```
https://images.unsplash.com/photo-1556906781-9a412961c28c?w=500&h=500&fit=crop
```
![Celana Training](https://images.unsplash.com/photo-1556906781-9a412961c28c?w=300&h=300&fit=crop)

---

## 👟 KATEGORI: SEPATU

### 11. Sepatu Sneakers Lokal
```
https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500&h=500&fit=crop
```
![Sepatu Sneakers](https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=300&h=300&fit=crop)

### 12. Sepatu Kanvas Lokal
```
https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?w=500&h=500&fit=crop
```
![Sepatu Kanvas](https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?w=300&h=300&fit=crop)

### 13. Sepatu Slip On Lokal
```
https://images.unsplash.com/photo-1604001307862-2d953b875079?w=500&h=500&fit=crop
```
![Sepatu Slip On](https://images.unsplash.com/photo-1604001307862-2d953b875079?w=300&h=300&fit=crop)

### 14. Sepatu Running Lokal
```
https://images.unsplash.com/photo-1460353581641-37baddab0fa2?w=500&h=500&fit=crop
```
![Sepatu Running](https://images.unsplash.com/photo-1460353581641-37baddab0fa2?w=300&h=300&fit=crop)

### 15. Sandal Casual Lokal
```
https://images.unsplash.com/photo-1603487742131-4160ec999306?w=500&h=500&fit=crop
```
![Sandal Casual](https://images.unsplash.com/photo-1603487742131-4160ec999306?w=300&h=300&fit=crop)

---

## 🔧 Cara Menggunakan

### Opsi 1: Langsung dari URL (Recommended untuk Development)
Update file `includes/functions.php` atau langsung di database untuk menggunakan URL ini sebagai gambar produk.

### Opsi 2: Download & Upload ke Server
1. Download gambar dari URL di atas
2. Simpan ke folder `assets/images/products/`
3. Rename sesuai nama file di database (misal: `kaos-polos.jpg`)

---

## 📝 SQL Update untuk Menggunakan URL Gambar

Jalankan SQL berikut untuk update gambar produk di database:

```sql
-- Update gambar produk dengan URL Unsplash
UPDATE products SET gambar = 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=500&h=500&fit=crop' WHERE id = 1;
UPDATE products SET gambar = 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=500&h=500&fit=crop' WHERE id = 2;
UPDATE products SET gambar = 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?w=500&h=500&fit=crop' WHERE id = 3;
UPDATE products SET gambar = 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=500&h=500&fit=crop' WHERE id = 4;
UPDATE products SET gambar = 'https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=500&h=500&fit=crop' WHERE id = 5;
UPDATE products SET gambar = 'https://images.unsplash.com/photo-1473966968600-fa801b869a1a?w=500&h=500&fit=crop' WHERE id = 6;
UPDATE products SET gambar = 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=500&h=500&fit=crop' WHERE id = 7;
UPDATE products SET gambar = 'https://images.unsplash.com/photo-1517445312882-bc9910d016b7?w=500&h=500&fit=crop' WHERE id = 8;
UPDATE products SET gambar = 'https://images.unsplash.com/photo-1591195853828-11db59a44f6b?w=500&h=500&fit=crop' WHERE id = 9;
UPDATE products SET gambar = 'https://images.unsplash.com/photo-1556906781-9a412961c28c?w=500&h=500&fit=crop' WHERE id = 10;
UPDATE products SET gambar = 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500&h=500&fit=crop' WHERE id = 11;
UPDATE products SET gambar = 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?w=500&h=500&fit=crop' WHERE id = 12;
UPDATE products SET gambar = 'https://images.unsplash.com/photo-1604001307862-2d953b875079?w=500&h=500&fit=crop' WHERE id = 13;
UPDATE products SET gambar = 'https://images.unsplash.com/photo-1460353581641-37baddab0fa2?w=500&h=500&fit=crop' WHERE id = 14;
UPDATE products SET gambar = 'https://images.unsplash.com/photo-1603487742131-4160ec999306?w=500&h=500&fit=crop' WHERE id = 15;
```

---

## 🎨 Sumber Gambar Gratis Lainnya

Jika ingin mencari lebih banyak gambar:

1. **Unsplash** - https://unsplash.com
   - Search: "t-shirt", "hoodie", "jeans", "sneakers", "fashion"
   
2. **Pexels** - https://www.pexels.com
   - Search: "clothing", "shoes", "fashion product"
   
3. **Pixabay** - https://pixabay.com
   - Search: "apparel", "footwear"

Semua platform di atas menyediakan gambar gratis untuk penggunaan komersial.
