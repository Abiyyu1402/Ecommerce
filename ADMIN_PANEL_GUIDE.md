# Admin Panel - Panduan Penggunaan

## Informasi Login Admin

**Email:** `admin@example.com`
**Password:** `admin123`

Akses admin panel di: `http://localhost:8000/admin/dashboard`

## Fitur-Fitur Admin Panel

### 1. Dashboard
- Menampilkan statistik penjualan:
  - Total Produk
  - Total Pesanan
  - Total Pengguna
  - Total Pendapatan
- Menampilkan 5 pesanan terbaru

### 2. Manajemen Produk
#### Fitur:
- **Lihat Semua Produk** - Daftar semua produk dengan pagination
- **Tambah Produk Baru** - Form untuk menambahkan produk
  - Nama Produk
  - Deskripsi
  - Harga
  - Kategori (Men, Women, Kids, dll)
  - Stok
  - Gambar/Foto
  - Status (Aktif/Nonaktif)
- **Edit Produk** - Mengubah informasi produk
- **Hapus Produk** - Menghapus produk dari sistem

### 3. Manajemen Pesanan
#### Fitur:
- **Lihat Semua Pesanan** - Daftar semua pesanan dengan status
- **Detail Pesanan** - Melihat detail pesanan termasuk:
  - Informasi pelanggan
  - Alamat pengiriman
  - Item yang dipesan
  - Total harga
- **Update Status Pesanan** - Mengubah status pesanan
  - Pending (Tertunda)
  - Processing (Sedang diproses)
  - Completed (Selesai)
  - Cancelled (Dibatalkan)
- **Tambah Catatan** - Menambahkan catatan untuk pesanan
- **Hapus Pesanan** - Menghapus pesanan dari sistem

### 4. Manajemen Pengguna
#### Fitur:
- **Lihat Semua Pengguna** - Daftar semua pengguna terdaftar
- **Jadikan Admin** - Memberikan hak akses admin ke user
- **Hapus Admin** - Mencabut hak akses admin
- **Hapus Pengguna** - Menghapus pengguna dari sistem

## User untuk Testing

### Admin User
- Email: `admin@example.com`
- Password: `admin123`
- Role: Admin

### Regular Users
- **User 1**
  - Email: `john@example.com`
  - Password: `password123`
  - Role: User

- **User 2**
  - Email: `jane@example.com`
  - Password: `password123`
  - Role: User

## Contoh Produk

Sistem sudah dilengkapi dengan 5 produk contoh:
1. Adidas Ultraboost 22 - Rp 1.500.000
2. Adidas NMD R1 - Rp 1.200.000
3. Adidas Stan Smith - Rp 900.000
4. Adidas Gazelle - Rp 1.100.000
5. Adidas Superstar - Rp 1.000.000

## Struktur Database

### Tabel Products
- `id` - ID Produk (Primary Key)
- `name` - Nama Produk
- `description` - Deskripsi Produk
- `price` - Harga (Decimal)
- `image` - Nama File Gambar
- `category` - Kategori Produk
- `stock` - Jumlah Stok
- `is_active` - Status (Aktif/Nonaktif)
- `timestamps` - Created At & Updated At

### Tabel Orders
- `id` - ID Pesanan (Primary Key)
- `user_id` - User ID (Foreign Key)
- `customer_name` - Nama Pelanggan
- `customer_email` - Email Pelanggan
- `customer_phone` - Nomor Telepon
- `shipping_address` - Alamat Pengiriman
- `total_price` - Total Harga (Decimal)
- `status` - Status Pesanan (pending, processing, completed, cancelled)
- `notes` - Catatan Pesanan
- `timestamps` - Created At & Updated At

### Tabel Order Items
- `id` - ID Item (Primary Key)
- `order_id` - Order ID (Foreign Key)
- `product_id` - Product ID (Foreign Key)
- `product_name` - Nama Produk
- `product_price` - Harga Produk (Decimal)
- `quantity` - Jumlah Barang
- `subtotal` - Subtotal (Decimal)
- `timestamps` - Created At & Updated At

### Tabel Users
- `id` - ID User (Primary Key)
- `name` - Nama User
- `email` - Email User (Unique)
- `password` - Password (Hashed)
- `is_admin` - Status Admin (Boolean)
- `remember_token` - Remember Me Token
- `timestamps` - Created At & Updated At

## Panduan Keamanan

1. **Middleware Protection**: Halaman admin dilindungi oleh middleware `is_admin` yang memastikan hanya user dengan role admin yang dapat mengakses.

2. **Authentication**: Semua halaman admin memerlukan user untuk login terlebih dahulu.

3. **Admin Check**: Sistem secara otomatis mengecek apakah user adalah admin sebelum mengizinkan akses.

## Cara Mengubah User Menjadi Admin

1. Masuk ke Admin Panel
2. Pilih menu "Pengguna"
3. Cari user yang ingin dijadikan admin
4. Klik tombol "Jadikan Admin"

## Cara Membuat Produk Baru

1. Masuk ke Admin Panel
2. Pilih menu "Produk"
3. Klik tombol "+ Tambah Produk"
4. Isi semua informasi produk
5. Klik tombol "Simpan"

## Cara Update Status Pesanan

1. Masuk ke Admin Panel
2. Pilih menu "Pesanan"
3. Klik "Lihat" pada pesanan yang ingin diupdate
4. Ubah status di dropdown "Status"
5. (Opsional) Tambahkan catatan
6. Klik tombol "Perbarui Status"

---

**Dibuat dengan Laravel Framework**
