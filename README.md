# PHP MVC Database Relasi Sederhana

Project ini adalah contoh aplikasi PHP MVC sederhana dengan database MySQL. Fitur yang tersedia:

- Dashboard
- CRUD Kategori
- CRUD Supplier
- CRUD Produk
- CRUD Transaksi
- Relasi database antar tabel
- Total transaksi otomatis dihitung dari harga produk x jumlah

## Struktur Relasi Database

Relasi yang digunakan:

- `kategori` 1 — banyak `produk`
- `supplier` 1 — banyak `produk`
- `produk` 1 — banyak `transaksi`

Ringkasnya:

```text
kategori.id  -> produk.kategori_id
supplier.id  -> produk.supplier_id
produk.id    -> transaksi.produk_id
```

## File Penting

```text
config/database.php                 Konfigurasi koneksi database
app/App/Database.php                Class koneksi PDO
app/Controller/KategoriController.php
app/Controller/SupplierController.php
app/Controller/ProdukController.php
app/Controller/TransaksiController.php
app/Model/Kategori.php
app/Model/Supplier.php
app/Model/Produk.php
app/Model/Transaksi.php
database/php_mvc_relasi.sql         File SQL untuk membuat database dan tabel
public/index.php                    Entry point dan route aplikasi
```

## Cara Menjalankan

### 1. Import Database

Buka phpMyAdmin, lalu import file:

```text
database/php_mvc_relasi.sql
```

Database yang dibuat bernama:

```text
php_mvc_relasi
```

### 2. Atur Koneksi Database

Edit file berikut jika username/password MySQL berbeda:

```text
config/database.php
```

Default konfigurasi:

```php
'host' => 'localhost',
'port' => '3306',
'database' => 'php_mvc_relasi',
'username' => 'root',
'password' => '',
'charset' => 'utf8mb4',
```

### 3. Jalankan Project

Dari folder utama project, jalankan:

```bash
php -S localhost:8080 -t public public/index.php
```

Lalu buka browser:

```text
http://localhost:8080
```

## Route yang Tersedia

```text
/                       Dashboard
/kategori               Data kategori
/kategori/tambah        Tambah kategori
/kategori/edit?id=1     Edit kategori

/supplier               Data supplier
/supplier/tambah        Tambah supplier
/supplier/edit?id=1     Edit supplier

/produk                 Data produk
/produk/tambah          Tambah produk
/produk/edit?id=1       Edit produk

/transaksi              Data transaksi
/transaksi/tambah       Tambah transaksi
/transaksi/edit?id=1    Edit transaksi
```

## Catatan

- Data tidak lagi memakai session, tetapi sudah memakai database MySQL.
- Produk wajib memilih kategori dan supplier.
- Transaksi wajib memilih produk.
- Pada transaksi, `harga_satuan` dan `total_harga` dihitung otomatis dari data produk.
- Hapus kategori/supplier/produk bisa gagal jika datanya masih dipakai oleh tabel lain karena ada foreign key `ON DELETE RESTRICT`.
