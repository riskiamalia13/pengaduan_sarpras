<?php
session_start();
include '../config/koneksi.php';
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) { header("Location: ../login.php"); exit; }
if ($_SESSION['role'] !== 'admin') { header("Location: ../dashboard.php?error=akses_ditolak"); exit; }

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role     = $_POST['role'];

    $cek_prep = mysqli_prepare($conn, "SELECT id_users FROM users WHERE username = ?");
    mysqli_stmt_bind_param($cek_prep, "s", $username);
    mysqli_stmt_execute($cek_prep);
    $cek = mysqli_stmt_get_result($cek_prep);
    if ($cek && mysqli_fetch_array($cek)) {
        $error = "Username sudah digunakan.";
    } else {
        $q_max = mysqli_query($conn, "SELECT IFNULL(MAX(id_users),0) AS max_id FROM users");
        $id_baru = mysqli_fetch_assoc($q_max)['max_id'] + 1;
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $ins = mysqli_prepare($conn, "INSERT INTO users (id_users, username, password, role) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($ins, "isss", $id_baru, $username, $hash, $role);
        $stmt = mysqli_stmt_execute($ins);
        if ($stmt) { header("Location: data_users.php"); exit; }
        else { $error = "Gagal menyimpan: " . mysqli_error($conn); }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Tambah Akun</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{background:#f4f6f9;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;}
.card-form{max-width:480px;margin:8vh auto;border:none;border-radius:14px;}</style></head>
<body>
<div class="card card-form shadow p-4">
    <h4 class="fw-bold mb-3">Tambah Akun Users</h4>
    <?php if ($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <form method="POST" action="">
        <div class="mb-3"><label class="form-label fw-semibold">Username</label><input type="text" name="username" class="form-control" required></div>
        <div class="mb-3"><label class="form-label fw-semibold">Password</label><input type="password" name="password" class="form-control" required></div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Role</label>
            <select name="role" class="form-select">
                <option value="mahasiswa">mahasiswa</option>
                <option value="admin">admin</option>
            </select>
        </div>
        <div class="d-flex justify-content-end gap-2">
            <a href="data_users.php" class="btn btn-light">Batal</a>
            <button class="btn btn-primary">Simpan</button>
        </div>
    </form>
</div>
</body>
</html>
