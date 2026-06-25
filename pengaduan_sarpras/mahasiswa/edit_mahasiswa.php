<?php
session_start();
include '../config/koneksi.php';
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) { header("Location: ../login.php"); exit; }
if ($_SESSION['role'] !== 'admin') { header("Location: ../dashboard.php?error=akses_ditolak"); exit; }

$npm = $_GET['npm'] ?? '';
$q_prep = mysqli_prepare($conn, "SELECT * FROM mahasiswa WHERE npm = ?");
mysqli_stmt_bind_param($q_prep, "s", $npm);
mysqli_stmt_execute($q_prep);
$q = mysqli_stmt_get_result($q_prep);
$d = $q ? mysqli_fetch_assoc($q) : null;
if (!$d) { header("Location: data_mahasiswa.php"); exit; }

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama  = trim($_POST['nama_mahasiswa']);
    $prodi = trim($_POST['prodi']);
    $up = mysqli_prepare($conn, "UPDATE mahasiswa SET nama_mahasiswa = ?, prodi = ? WHERE npm = ?");
    mysqli_stmt_bind_param($up, "sss", $nama, $prodi, $npm);
    $stmt = mysqli_stmt_execute($up);
    if ($stmt) { header("Location: data_mahasiswa.php"); exit; }
    else { $error = "Gagal memperbarui: " . mysqli_error($conn); }
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Ubah Mahasiswa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{background:#f4f6f9;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;}
.card-form{max-width:480px;margin:8vh auto;border:none;border-radius:14px;}</style></head>
<body>
<div class="card card-form shadow p-4">
    <h4 class="fw-bold mb-3">Ubah Mahasiswa - NPM <?php echo htmlspecialchars($d['npm']); ?></h4>
    <?php if ($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <form method="POST" action="">
        <div class="mb-3"><label class="form-label fw-semibold">Nama</label><input type="text" name="nama_mahasiswa" class="form-control" value="<?php echo htmlspecialchars($d['nama_mahasiswa']); ?>" required></div>
        <div class="mb-3"><label class="form-label fw-semibold">Prodi</label><input type="text" name="prodi" class="form-control" value="<?php echo htmlspecialchars($d['prodi']); ?>" required></div>
        <div class="d-flex justify-content-end gap-2">
            <a href="data_mahasiswa.php" class="btn btn-light">Batal</a>
            <button class="btn btn-warning fw-semibold">Simpan</button>
        </div>
    </form>
</div>
</body>
</html>
