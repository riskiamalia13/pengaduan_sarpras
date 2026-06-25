<?php
session_start();
include '../config/koneksi.php';
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) { header("Location: ../login.php"); exit; }
if ($_SESSION['role'] !== 'admin') { header("Location: ../dashboard.php?error=akses_ditolak"); exit; }

$id = intval($_GET['id'] ?? 0);
$q_prep = mysqli_prepare($conn, "SELECT * FROM users WHERE id_users = ?");
mysqli_stmt_bind_param($q_prep, "i", $id);
mysqli_stmt_execute($q_prep);
$q = mysqli_stmt_get_result($q_prep);
$d = $q ? mysqli_fetch_assoc($q) : null;
if (!$d) { header("Location: data_users.php"); exit; }

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = $_POST['role'];
    $password_baru = $_POST['password'];

    if ($password_baru !== '') {
        $hash = password_hash($password_baru, PASSWORD_BCRYPT);
        $up = mysqli_prepare($conn, "UPDATE users SET role = ?, password = ? WHERE id_users = ?");
        mysqli_stmt_bind_param($up, "ssi", $role, $hash, $id);
        $stmt = mysqli_stmt_execute($up);
    } else {
        $up = mysqli_prepare($conn, "UPDATE users SET role = ? WHERE id_users = ?");
        mysqli_stmt_bind_param($up, "si", $role, $id);
        $stmt = mysqli_stmt_execute($up);
    }

    if ($stmt) { header("Location: data_users.php"); exit; }
    else { $error = "Gagal memperbarui: " . mysqli_error($conn); }
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Ubah Akun</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{background:#f4f6f9;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;}
.card-form{max-width:480px;margin:8vh auto;border:none;border-radius:14px;}</style></head>
<body>
<div class="card card-form shadow p-4">
    <h4 class="fw-bold mb-3">Ubah Akun: <?php echo htmlspecialchars($d['username']); ?></h4>
    <?php if ($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <form method="POST" action="">
        <div class="mb-3">
            <label class="form-label fw-semibold">Role</label>
            <select name="role" class="form-select">
                <option value="mahasiswa" <?php if ($d['role']=='mahasiswa') echo 'selected'; ?>>mahasiswa</option>
                <option value="admin" <?php if ($d['role']=='admin') echo 'selected'; ?>>admin</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Password Baru (opsional)</label>
            <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah">
        </div>
        <div class="d-flex justify-content-end gap-2">
            <a href="data_users.php" class="btn btn-light">Batal</a>
            <button class="btn btn-warning fw-semibold">Simpan</button>
        </div>
    </form>
</div>
</body>
</html>
