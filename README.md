# 🌿 Aplikasi Katalog Produk

Aplikasi berbasis **Client-Server (Website)** yang dibangun untuk memenuhi tugas **Uji Kompetensi Keahlian (UKK) Web Developer**.  
Aplikasi ini berfungsi sebagai **katalog produk digital** di mana pengguna dapat melihat produk, membaca detail produk, serta berinteraksi melalui fitur komentar.

---

# 🚀 Fitur Utama

Aplikasi ini memiliki pembagian hak akses (**Role-based Access**) untuk **User** dan **Admin**.

## 👤 Fitur User (Pengunjung)

- Registrasi dan Login akun.
- Melihat daftar katalog produk di halaman utama.
- Melihat detail produk:
  - Gambar Produk
  - Nama Produk
  - Deskripsi Produk
  - Sisa Stok
- Menambahkan komentar atau pertanyaan pada produk.
- Membaca balasan komentar dari Admin.

---

## 👑 Fitur Admin (Pengelola)

- Login menggunakan akun Admin.
- **CRUD Produk:**
  - Menambah produk
  - Mengedit produk
  - Menghapus produk
  - Melihat detail produk dan gambar
- Membalas komentar dari User langsung di halaman detail produk.

---

# 🛠️ Teknologi yang Digunakan

- **Framework:** Laravel (PHP)
- **Database:** MySQL
- **Styling / UI:** Bootstrap 5 (CDN) & Custom Green UI
- **Arsitektur:** MVC (Model - View - Controller)

---

## 📸 Preview Aplikasi

### 1. Halaman Utama (Katalog User)
*(Menampilkan daftar produk dengan desain Green UI)*
![Halaman Utama Katalog](<img width="1858" height="835" alt="image" src="https://github.com/user-attachments/assets/23450439-ed33-4374-b670-7dc325670313" />

)

---

### 2. Halaman Detail Produk & Komentar
*(Menampilkan detail produk dan interaksi komentar antara User dan Admin)*
![Halaman Detail dan Komentar](<img width="1316" height="841" alt="image" src="https://github.com/user-attachments/assets/6d10e74d-d2aa-4374-aa42-ef79fd6e5249" />

)

---

### 3. Halaman Panel Admin (Kelola Produk)
*(Tabel data produk lengkap dengan fitur Tambah, Edit, dan Hapus)*
![Halaman Panel Admin](<img width="1661" height="765" alt="image" src="https://github.com/user-attachments/assets/dea205c0-308a-4f99-9c71-603005320e38" />

)

---


# ⚙️ Panduan Instalasi & Setup (Untuk Penguji)

Ikuti langkah-langkah berikut untuk menjalankan aplikasi ini di komputer lokal (**localhost**).

---

## 1️⃣ Persiapan

Pastikan komputer Anda sudah terinstal:

- XAMPP / Laragon (Apache & MySQL)
- PHP **versi 8.1 atau lebih baru**
- Composer

---

## 2️⃣ Langkah Instalasi

1. **Clone** atau ekstrak **source code** project ini ke dalam folder `htdocs` (jika menggunakan XAMPP).

2. Buka **Terminal / CMD** di dalam folder project, lalu jalankan perintah:

```bash
composer install
```

3. Ubah nama file:

```
.env.example
```

menjadi:

```
.env
```

4. Buka file `.env`, lalu sesuaikan konfigurasi database berikut:

```env
DB_DATABASE=katalog
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
```

5. Buat database baru di **phpMyAdmin** dengan nama:

```
katalog
```

6. Jalankan perintah berikut di terminal:

```bash
php artisan key:generate
php artisan migrate
```

7. **PENTING**

Buat folder baru secara manual di dalam folder `public/` dengan nama:

```
images
```

Sehingga path lengkapnya menjadi:

```
public/images/
```

Folder ini digunakan untuk menyimpan **file upload gambar produk**.

---

## 3️⃣ Menjalankan Aplikasi

Jalankan perintah berikut di terminal:

```bash
php artisan serve
```

Lalu buka browser dan akses:

```
http://localhost:8000
```

---
