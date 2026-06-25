<?php
session_start();
include '../config/koneksi.php';
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) { header("Location: ../login.php"); exit; }
if ($_SESSION['role'] !== 'admin') { header("Location: ../dashboard.php?error=akses_ditolak"); exit; }

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST['nama_kategori']);
    if ($nama === '') {
        $error = "Nama kategori wajib diisi.";
    } else {
        $q_max = mysqli_query($conn, "SELECT IFNULL(MAX(id_kategori),0) AS max_id FROM kategori");
        $id_baru = mysqli_fetch_assoc($q_max)['max_id'] + 1;
        $ins = mysqli_prepare($conn, "INSERT INTO kategori (id_kategori, nama_kategori) VALUES (?, ?)");
        mysqli_stmt_bind_param($ins, "is", $id_baru, $nama);
        $stmt = mysqli_stmt_execute($ins);
        if ($stmt) { header("Location: data_kategori.php"); exit; }
        else { $error = "Gagal menyimpan: " . mysqli_error($conn); }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Tambah Kategori</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{background:#f4f6f9;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;}
.card-form{max-width:480px;margin:8vh auto;border:none;border-radius:14px;}</style></head>
<body>
<div class="card card-form shadow p-4">
    <h4 class="fw-bold mb-3">Tambah Kategori</h4>
    <?php if ($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <form method="POST" action="">
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Kategori</label>
            <input type="text" name="nama_kategori" class="form-control" required>
        </div>
        <div class="d-flex justify-content-end gap-2">
            <a href="data_kategori.php" class="btn btn-light">Batal</a>
            <button class="btn btn-primary">Simpan</button>
        </div>
    </form>
</div>
</body>
</html>
