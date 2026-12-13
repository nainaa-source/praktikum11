# Lab10Web — Praktikum 11: Autentikasi dan Manajemen Sesi PHP

Project ini mengintegrasikan fitur **Registrasi, Login, Logout, Session, Profil, dan Hak Akses (Role)** ke dalam base project **Praktikum 10 (PHP OOP dan Framework Modular)**.

## 1. Struktur Direktori

```text
Lab10Web/
├── .htaccess
├── config.php
├── database.sql
├── index.php
├── README.md
├── assets/
│   └── style.css
├── class/
│   ├── Auth.php          [BARU - Praktikum 11]
│   ├── Database.php      [DIPERLUAS - Praktikum 11]
│   └── Form.php          [DARI PRAKTIKUM 10]
├── module/
│   ├── admin/
│   │   └── kelola.php    [BARU - Pengayaan Role Admin]
│   ├── artikel/          [DARI PRAKTIKUM 10 - Dilindungi Login]
│   │   ├── index.php
│   │   ├── tambah.php
│   │   ├── ubah.php
│   │   └── hapus.php
│   ├── auth/             [BARU - Praktikum 11]
│   │   ├── register.php
│   │   ├── login.php
│   │   └── logout.php
│   ├── dashboard/        [BARU - Praktikum 11]
│   │   └── index.php
│   └── profil/           [BARU - Tugas Pengembangan]
│       └── index.php
└── template/
    ├── header.php
    ├── sidebar.php       [DIPERBARUI - Navigasi Dinamis]
    └── footer.php
```

## 2. Konfigurasi Database dan Skema Tabel

Konfigurasi koneksi berada di `config.php`:
- **Host:** `localhost`
- **Username:** `root`
- **Password:** *(kosong — sesuaikan dengan XAMPP/Laragon Anda)*
- **Database:** `lab10_web`

### Skema Tabel `users`
| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | `INT AUTO_INCREMENT` | Primary Key |
| `nama` | `VARCHAR(100)` | Nama lengkap pengguna |
| `email` | `VARCHAR(150)` | **UNIQUE**, identitas login |
| `password_hash` | `VARCHAR(255)` | Hasil `password_hash(..., PASSWORD_DEFAULT)` |
| `role` | `VARCHAR(20)` | Default `'user'` (`'user'` / `'admin'`) |
| `created_at` | `TIMESTAMP` | Waktu pendaftaran |

Jika sebelumnya sudah memiliki tabel `users` dari Praktikum 10, jalankan migrasi:
```sql
ALTER TABLE users
ADD COLUMN password_hash VARCHAR(255) NOT NULL,
ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
```

## 3. Daftar Route Aplikasi

| Route | Akses | Keterangan |
|---|---|---|
| `/Lab10Web/artikel/index` | Publik | Daftar artikel (tombol CRUD tampil setelah login) |
| `/Lab10Web/auth/register` | Publik | Form registrasi pengguna baru (role otomatis `user`) |
| `/Lab10Web/auth/login` | Publik | Form login dengan verifikasi `password_verify()` |
| `/Lab10Web/auth/logout` | Login | Menghapus session & cookie, redirect ke login |
| `/Lab10Web/dashboard/index` | **Terproteksi (Login)** | Dashboard pengguna |
| `/Lab10Web/profil/index` | **Terproteksi (Login)** | Menampilkan nama, email, dan role dari session |
| `/Lab10Web/artikel/tambah` | **Terproteksi (Login)** | Tambah artikel (class `Form`) |
| `/Lab10Web/artikel/ubah` | **Terproteksi (Login)** | Ubah artikel berdasarkan `id` |
| `/Lab10Web/artikel/hapus` | **Terproteksi (Login)** | Hapus artikel berdasarkan `id` |
| `/Lab10Web/admin/kelola` | **Khusus Role `admin`** | Pengelolaan role pengguna (403 jika diakses role `user`) |

## 4. Langkah Menjalankan Aplikasi

1. Ekstrak folder `Lab10Web` ke direktori web server:
   - **XAMPP:** `C:\xampp\htdocs\Lab10Web`
   - **Laragon:** `C:\laragon\www\Lab10Web`
2. Jalankan **Apache** dan **MySQL** melalui XAMPP Control Panel / Laragon.
3. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`), pilih tab **Import**, lalu pilih file `Lab10Web/database.sql` dan klik **Go/Import**.
4. Pastikan konfigurasi di `config.php` sesuai dengan kredensial MySQL Anda.
5. Buka browser dan akses:
   `http://localhost/Lab10Web/artikel/index`

## 5. Akun Uji & Pengujian Role Admin

Sesuai prinsip keamanan, aplikasi **tidak** menyimpan password asli di database maupun menyediakan pilihan role `admin` di form registrasi publik.

1. Daftarkan akun uji pertama melalui `http://localhost/Lab10Web/auth/register` (misalnya email `user@example.com`).
2. Daftarkan akun uji kedua (misalnya email `admin@example.com`).
3. Buka **phpMyAdmin** → database `lab10_web` → tab **SQL**, lalu jalankan:
   ```sql
   UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
   ```
4. Login kembali menggunakan `admin@example.com` untuk menguji halaman `/Lab10Web/admin/kelola`. Jika diakses oleh `user@example.com`, server akan mengembalikan **403 Forbidden**.

## 6. Kendala Umum dan Solusinya

1. **Error `Headers already sent` saat redirect login/logout:**
   - *Penyebab:* `session_start()` atau `header("Location: ...")` dipanggil setelah HTML dari `template/header.php` dicetak.
   - *Solusi:* Pastikan `session_start()` berada di baris pertama `index.php`, gunakan `ob_start()`, dan jalankan route aksi seperti `auth/logout` sebelum `header.php` di-include.
2. **Error `404 Not Found` saat mengakses `/Lab10Web/auth/login`:**
   - *Penyebab:* Modul Apache `mod_rewrite` belum aktif, `AllowOverride None` di konfigurasi Apache, atau nama folder tidak sesuai dengan `RewriteBase /Lab10Web/` pada `.htaccess`.
   - *Solusi:* Aktifkan `mod_rewrite`, pastikan `AllowOverride All`, dan samakan nama folder dengan `RewriteBase` di `.htaccess` serta `BASE_URL` di `config.php`.
