<?php
session_start();
include '../config/koneksi.php';
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) { header("Location: ../login.php"); exit; }
if ($_SESSION['role'] !== 'admin') { header("Location: ../dashboard.php?error=akses_ditolak"); exit; }

$id = intval($_GET['id'] ?? 0);
$q_prep = mysqli_prepare($conn, "SELECT * FROM kategori WHERE id_kategori = ?");
mysqli_stmt_bind_param($q_prep, "i", $id);
mysqli_stmt_execute($q_prep);
$q = mysqli_stmt_get_result($q_prep);
$d = $q ? mysqli_fetch_assoc($q) : null;
if (!$d) { header("Location: data_kategori.php"); exit; }

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST['nama_kategori']);
    $up = mysqli_prepare($conn, "UPDATE kategori SET nama_kategori = ? WHERE id_kategori = ?");
    mysqli_stmt_bind_param($up, "si", $nama, $id);
    $stmt = mysqli_stmt_execute($up);
    if ($stmt) { header("Location: data_kategori.php"); exit; }
    else { $error = "Gagal memperbarui: " . mysqli_error($conn); }
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Ubah Kategori</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{background:#f4f6f9;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;}
.card-form{max-width:480px;margin:8vh auto;border:none;border-radius:14px;}</style></head>
<body>
<div class="card card-form shadow p-4">
    <h4 class="fw-bold mb-3">Ubah Kategori #<?php echo $d['id_kategori']; ?></h4>
    <?php if ($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <form method="POST" action="">
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Kategori</label>
            <input type="text" name="nama_kategori" class="form-control" value="<?php echo htmlspecialchars($d['nama_kategori']); ?>" required>
        </div>
        <div class="d-flex justify-content-end gap-2">
            <a href="data_kategori.php" class="btn btn-light">Batal</a>
            <button class="btn btn-warning fw-semibold">Simpan</button>
        </div>
    </form>
</div>
</body>
</html>
