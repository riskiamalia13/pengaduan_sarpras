<?php
/**
 * config/koneksi.php
 * Menghubungkan PHP ke MySQL/MariaDB (driver mysqli) - bawaan XAMPP.
 *
 * Syarat:
 * - MySQL/MariaDB aktif di XAMPP Control Panel
 * - Database db_pengaduan_sarpras sudah diimpor lewat phpMyAdmin
 */

// Sesuaikan jika MySQL XAMPP-mu pakai user/password berbeda
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "db_pengaduan_sarpras";

// Buka koneksi - variabel $conn dipakai konsisten di SELURUH file (bukan $koneksi)
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

// Base URL — diubah saat deployment (lihat 5.4 Dokumen RND)
$base_url = "http://localhost/pengaduan_sarpras/";
// $base_url = "https://pengaduan-sarpras.ngrok-free.app/";
?>
