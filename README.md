# Lab10Web - PHP OOP dan Modularisasi CRUD

**Nama :** Sayyid Sulthan Abyan

**NIM :** 312410496

**Kelas :** TI.24.A5 

---
## Deskripsi Proyek
Proyek ini mengimplementasikan konsep **Object Oriented Programming (OOP)** dan **Modularisasi** pada aplikasi PHP sederhana berbasis CRUD (Create, Read, Update, Delete) data barang. Implementasi kunci meliputi:
1.  Penggunaan **Class Library** (`Database.php`) untuk mengelola koneksi dan operasi database.
2.  **Sistem Modular** yang memisahkan logika aplikasi ke dalam *modules* (seperti `user/list.php`).
3.  **Konsistensi Path** untuk penanganan *upload* dan tampilan gambar.

## Tujuan Praktikum
1. Memahami dan mengimplementasikan konsep dasar **OOP (Class, Object, Properties, Methods)** pada PHP.
2. Menggunakan **Modularisasi** dan **Template System** untuk struktur kode yang rapi.
3. Mengembangkan operasi **CRUD** data barang menggunakan pendekatan OOP.
4. Memastikan **Path Fisik dan Path Web** gambar konsisten selama proses *upload* dan *display*.

## Struktur Direktori

```
project/
├── config/
|   ├── databse.php
│   └── config.php    
|
├── aset/
│   └── css         
│     └── style.css   
|
├── libraries/          
│   └── form.php    
|
├── modules/            
│   ├── auth/
|   |   ├── logout.php
│   |   └── login.php  
|   |
|   └── auth/
|       ├── add.php
|       ├── delete.php
|       ├── edit.php
|       └── list.php  
|
├── views/   
|   ├── dashboard.php
|   ├── header.php
|   └── footer.php  
|
└── index.php                   

```

---

## Konsep OOP Kunci

### Class `Database`
Class ini bertindak sebagai *library* koneksi database.

| **Komponen OOP** | **Deskripsi** |
| :--- | :--- |
| **Class** | `Database` (Blueprint koneksi) |
| **Object** | `$db = new Database();` |
| **Properties** | `$host`, `$user`, `$password`, `$db_name` (private/protected) |
| **Constructor** | `__construct()` (Menginisiasi koneksi `mysqli` saat object dibuat) |
| **Methods Kunci** | `query()`, `getConnection()` (untuk mendapatkan objek `mysqli` agar bisa digunakan oleh `mysqli_prepare`), `insert()`, `update()`, `delete()`. |
| **Encapsulation** | Penggunaan `private` dan `protected` untuk melindungi properti koneksi. |

### Implementasi di Module
Untuk menggunakan koneksi di setiap module (misalnya `add.php`):
```php
require_once(__DIR__ . '/../../config/database.php');
$db = new Database(); 
$conn = $db->getConnection(); // Mengambil object koneksi mysqli yang dibutuhkan
```
---

### Penanganan Upload Gambar dan Path
Konsistensi path sangat krusial dalam proyek ini:
1. Folder Gambar: Semua gambar upload disimpan di folder gambar/ yang berada di Root Proyek (sejajar dengan index.php).
2. Path Database: Path yang disimpan ke dalam kolom gambar di database adalah Path Relatif Web (Contoh: gambar/170000_namafile.jpg).
3. Path File System (Upload): Saat move_uploaded_file(), script menggunakan path Absolut Fisik untuk memastikan file tersimpan di lokasi yang benar (Contoh: C:\xampp\htdocs\project\gambar/170000_namafile.jpg).

---

### Instalasi dan Konfigurasi
**1. Persiapan Database**
Buat database dan tabel berikut (latihan1 atau sesuai keinginan Anda):

```sql

CREATE DATABASE latihan1;
USE latihan1;

CREATE TABLE data_barang (
    id_barang INT AUTO_INCREMENT PRIMARY KEY,
    kategori VARCHAR(50),
    nama VARCHAR(100),
    harga_jual INT,
    harga_beli INT,
    stok INT,
    gambar VARCHAR(255)
);
```

**2. Konfigurasi Database**
Sesuaikan file config/config.php (yang di-include oleh database.php) dengan kredensial server Anda:

```PHP

$config = array(
    'host' => 'localhost',
    'username' => 'root', // Sesuaikan
    'password' => '',   // Sesuaikan
    'db_name' => 'latihan1'
);
```
3. Folder Gambar
Buat folder gambar/ di root proyek Anda dan pastikan sudah memiliki izin tulis.

---

### Sistem Routing
Aplikasi menggunakan routing sederhana melalui parameter page di index.php.

**Contoh URL:**
- List Barang: index.php?page=user/list
- Tambah Barang: index.php?page=user/add
- Edit Barang: index.php?page=user/edit&id=1
- Hapus Barang: index.php?page=user/delete&id=1

| **Keunggulan** | **Manfaat dalam Proyek Ini** |
| :--- | :--- |
| Reusability | Class Database dapat digunakan ulang di semua module CRUD. |
| Maintainability | "Jika terjadi perubahan pada koneksi database, hanya perlu mengubah config/database.php." |
| Organization | "Kode terpisah berdasarkan fungsi (Class, Module, Template), membuat struktur mudah dipahami." |

### Kesimpulan
Proyek ini berhasil mengimplementasikan workflow CRUD yang bersih dan terstruktur dengan memanfaatkan kekuatan OOP PHP, terutama dalam sentralisasi koneksi database dan penanganan path file yang konsisten.

---

© 2025 Universitas Pelita Bangsa
