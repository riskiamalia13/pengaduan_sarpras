/* =========================================================
   DATABASE: db_pengaduan_sarpras
   Sistem Informasi Pengaduan Sarana dan Prasarana - Polinela
   Versi: MySQL / MariaDB (untuk XAMPP + phpMyAdmin)
   ========================================================= */

CREATE DATABASE IF NOT EXISTS db_pengaduan_sarpras;
USE db_pengaduan_sarpras;

-- Hapus tabel lama jika ada (urutan sesuai dependency FK)
DROP TABLE IF EXISTS pengaduan;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS mahasiswa;
DROP TABLE IF EXISTS users;

-- 1. USERS (akun login: admin & mahasiswa)
CREATE TABLE users (
    id_users INT NOT NULL PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,   -- disimpan dalam bentuk hash (password_hash)
    role     VARCHAR(20) NOT NULL     -- 'admin' atau 'mahasiswa'
) ENGINE=InnoDB;

-- 2. MAHASISWA (npm sebagai Primary Key, sesuai Lampiran A)
-- npm dibuat VARCHAR(20) agar tipenya sama dengan pengaduan.npm (FK harus match tipe data)
CREATE TABLE mahasiswa (
    npm             VARCHAR(20) NOT NULL PRIMARY KEY,
    nama_mahasiswa  VARCHAR(100) NOT NULL,
    prodi           VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

-- 3. KATEGORI (jenis kerusakan sarpras)
CREATE TABLE kategori (
    id_kategori   INT NOT NULL PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- 4. PENGADUAN (laporan kerusakan)
CREATE TABLE pengaduan (
    id_pengaduan INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    npm          VARCHAR(20) NOT NULL,
    id_kategori  INT NOT NULL,
    lokasi       VARCHAR(100) NOT NULL,
    deskripsi    TEXT NOT NULL,
    tanggal      DATE NOT NULL,
    status       VARCHAR(20) NOT NULL DEFAULT 'Menunggu',
    FOREIGN KEY (npm) REFERENCES mahasiswa(npm) ON DELETE CASCADE,
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori) ON DELETE CASCADE
) ENGINE=InnoDB;

/* =========================
   DATA AWAL (DML)
   ========================= */

-- Password contoh: "password123" (sudah di-hash dengan PHP password_hash/BCRYPT)
-- Hash di bawah ini valid untuk teks "password123"
INSERT INTO users (id_users, username, password, role) VALUES
(1, 'admin',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
(2, 'riski123', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'mahasiswa');

INSERT INTO mahasiswa (npm, nama_mahasiswa, prodi) VALUES
('24781115', 'Riski Amalia', 'Manajemen Informatika');

INSERT INTO kategori (id_kategori, nama_kategori) VALUES
(1, 'Kerusakan Listrik'),
(2, 'Kerusakan Internet'),
(3, 'Kerusakan Meja dan Kursi'),
(4, 'Kerusakan Fasilitas Toilet');

INSERT INTO pengaduan (npm, id_kategori, lokasi, deskripsi, tanggal, status) VALUES
('24781115', 1, 'Laboratorium Komputer', 'Lampu ruangan mati', '2026-06-18', 'Menunggu'),
('24781115', 2, 'Gedung A',              'Jaringan internet tidak berfungsi', '2026-06-18', 'Diproses');
