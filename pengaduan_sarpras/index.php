<?php
// Halaman utama - arahkan ke form login (sesuai 3.2 Struktur Folder Proyek)
session_start();
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header("Location: dashboard.php");
} else {
    header("Location: login.php");
}
exit;
?>
