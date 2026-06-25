<?php
session_start();
include '../config/koneksi.php';
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) { header("Location: ../login.php"); exit; }
if ($_SESSION['role'] !== 'admin') { header("Location: ../dashboard.php?error=akses_ditolak"); exit; }

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $npm   = trim($_POST['npm']);
    $nama  = trim($_POST['nama_mahasiswa']);
    $prodi = trim($_POST['prodi']);

    if ($npm === '' || $nama === '' || $prodi === '') {
        $error = "Semua field wajib diisi.";
    } else {
        $ins = mysqli_prepare($conn, "INSERT INTO mahasiswa (npm, nama_mahasiswa, prodi) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($ins, "sss", $npm, $nama, $prodi);
        $stmt = mysqli_stmt_execute($ins);
        if ($stmt) { header("Location: data_mahasiswa.php"); exit; }
        else { $error = "Gagal menyimpan (mungkin NPM sudah terdaftar): " . mysqli_error($conn); }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Tambah Mahasiswa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{background:#f4f6f9;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;}
.card-form{max-width:480px;margin:8vh auto;border:none;border-radius:14px;}</style></head>
<body>
<div class="card card-form shadow p-4">
    <h4 class="fw-bold mb-3">Tambah Mahasiswa</h4>
    <?php if ($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <form method="POST" action="">
        <div class="mb-3"><label class="form-label fw-semibold">NPM</label><input type="text" name="npm" class="form-control" required></div>
        <div class="mb-3"><label class="form-label fw-semibold">Nama</label><input type="text" name="nama_mahasiswa" class="form-control" required></div>
        <div class="mb-3"><label class="form-label fw-semibold">Prodi</label><input type="text" name="prodi" class="form-control" required></div>
        <div class="d-flex justify-content-end gap-2">
            <a href="data_mahasiswa.php" class="btn btn-light">Batal</a>
            <button class="btn btn-primary">Simpan</button>
        </div>
    </form>
</div>
</body>
</html>
