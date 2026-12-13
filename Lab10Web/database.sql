-- ============================================================================
-- Database Praktikum 10 & 11: PHP OOP, Framework Modular, Autentikasi & Session
-- ============================================================================

CREATE DATABASE IF NOT EXISTS lab10_web
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE lab10_web;

-- ----------------------------------------------------------------------------
-- Tabel artikel (Base Project Praktikum 10)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    isi TEXT NOT NULL,
    penulis VARCHAR(100) NOT NULL DEFAULT 'Admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO artikel (judul, isi, penulis) VALUES
('Pengenalan PHP OOP dan Framework Modular', 'Pemrograman berorientasi objek (OOP) pada PHP memungkinkan kode disusun secara modular menggunakan class Database, Form, dan front controller index.php.', 'Administrator'),
('Keamanan Autentikasi dengan Password Hashing', 'Menyimpan password wajib menggunakan fungsi password_hash() dan diverifikasi menggunakan password_verify() agar kredensial pengguna tetap aman.', 'Administrator'),
('Manajemen Sesi dan Hak Akses (Role)', 'Session PHP menyimpan informasi identitas pengguna di sisi server, sedangkan otorisasi memastikan hanya pengguna yang berhak dapat mengakses route tertentu.', 'Administrator');

-- ----------------------------------------------------------------------------
-- Tabel users (Diperluas untuk Praktikum 11)
-- Struktur akhir minimum: id, nama, email (UNIQUE), password_hash, role
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================================
-- CATATAN MIGRASI (Jika sudah memiliki tabel users dari Praktikum 10):
-- ============================================================================
-- ALTER TABLE users
--     ADD COLUMN password_hash VARCHAR(255) NOT NULL,
--     ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
--
-- Untuk menjadikan akun hasil registrasi sebagai admin (jalankan setelah daftar):
-- UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
