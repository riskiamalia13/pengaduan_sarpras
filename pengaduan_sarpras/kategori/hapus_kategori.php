<?php
session_start();
include '../config/koneksi.php';
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) { header("Location: ../login.php"); exit; }
if ($_SESSION['role'] !== 'admin') { header("Location: ../dashboard.php?error=akses_ditolak"); exit; }

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_kategori'])) {
    $id = intval($_POST['id_kategori']);
    $del = mysqli_prepare($conn, "DELETE FROM kategori WHERE id_kategori = ?");
    mysqli_stmt_bind_param($del, "i", $id);
    mysqli_stmt_execute($del);
}
header("Location: data_kategori.php");
exit;
?>
