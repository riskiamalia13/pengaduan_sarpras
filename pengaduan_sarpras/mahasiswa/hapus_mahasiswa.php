<?php
session_start();
include '../config/koneksi.php';
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) { header("Location: ../login.php"); exit; }
if ($_SESSION['role'] !== 'admin') { header("Location: ../dashboard.php?error=akses_ditolak"); exit; }

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['npm'])) {
    $npm = $_POST['npm'];
    $del = mysqli_prepare($conn, "DELETE FROM mahasiswa WHERE npm = ?");
    mysqli_stmt_bind_param($del, "s", $npm);
    mysqli_stmt_execute($del);
}
header("Location: data_mahasiswa.php");
exit;
?>
