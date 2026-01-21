# Website Manajemen Customer — PHP MySQL

## 📌 Deskripsi Proyek
Website sederhana untuk manajemen data customer menggunakan PHP native dan MySQL.  
Fitur utama meliputi autentikasi login, CRUD data customer, dan implementasi keamanan dasar.

---

## 🚀 Fitur Aplikasi
- Login & Session Authentication
- CRUD Customer:
  - Tambah Data
  - Edit Data
  - Hapus Data
  - Lihat Data di Dashboard
- Validasi Input (Client-side & Server-side)
- Proteksi SQL Injection

---

## 🛡️ Keamanan & Validasi

### ✔ Server-side Validation
- Nama minimal 3 karakter dan hanya boleh huruf & spasi
- Tanggal tidak boleh kosong dan tidak boleh melebihi tanggal hari ini
- Status harus dipilih

## 🖼 Screenshot Validasi Form

| Form | Screenshot |
|------|------------|
| Validasi Login | ![Login Validation](www/website-Sederhana/assets/img/validasiLogin.png) |
| Validasi Tambah Customer | ![Tambah Validation](www/website-Sederhana/assets/img/TambahCustomer.png) |
| Validasi Edit Customer | ![Edit Validation](www/website-Sederhana/assets/img/VEdit.png) |
| Validasi Delete Customer | ![Delete Validation](www/website-Sederhana/assets/img/VDelete.png) |

### ✔ SQL Injection Protection
Menggunakan Prepared Statements:
```php
$stmt = $conn->prepare("INSERT INTO customers (nama, join_date, status) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nama, $join_date, $status);
$stmt->execute();