<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: ../login.php");
    exit;
}

// Hanya admin yang boleh menghapus
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../dashboard.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_pengaduan'])) {
    $id_pengaduan = intval($_POST['id_pengaduan']);

    $sql = "DELETE FROM pengaduan WHERE id_pengaduan = ?";
    $del = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($del, "i", $id_pengaduan);
    $stmt = mysqli_stmt_execute($del);

    if ($stmt) {
        header("Location: ../dashboard.php");
        exit;
    } else {
        echo "Gagal menghapus data pengaduan: " . mysqli_error($conn);
    }
} else {
    header("Location: ../dashboard.php");
    exit;
}
?>
