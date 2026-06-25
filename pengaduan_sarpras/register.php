<?php
session_start();
include 'config/koneksi.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $npm   = trim($_POST['npm']);
    $nama  = trim($_POST['nama_mahasiswa']);
    $prodi = trim($_POST['prodi']);
    $password = $_POST['password'];

    if ($npm === '' || $nama === '' || $prodi === '' || $password === '') {
        $error = "Semua field wajib diisi.";
    } else {
        // Cek apakah username/NPM sudah dipakai
        $cek = mysqli_prepare($conn, "SELECT id_users FROM users WHERE username = ?");
        mysqli_stmt_bind_param($cek, "s", $npm);
        mysqli_stmt_execute($cek);
        $cek_result = mysqli_stmt_get_result($cek);
        if ($cek_result && mysqli_fetch_array($cek_result)) {
            $error = "NPM ini sudah terdaftar. Silakan login.";
        } else {
            // ID users baru = MAX(id_users) + 1
            $q_id = mysqli_query($conn, "SELECT IFNULL(MAX(id_users),0) AS max_id FROM users");
            $row_id = mysqli_fetch_assoc($q_id);
            $id_baru = $row_id['max_id'] + 1;

            $hash = password_hash($password, PASSWORD_BCRYPT);

            mysqli_begin_transaction($conn);

            $sql_user = "INSERT INTO users (id_users, username, password, role) VALUES (?, ?, ?, 'mahasiswa')";
            $st1_stmt = mysqli_prepare($conn, $sql_user);
            mysqli_stmt_bind_param($st1_stmt, "iss", $id_baru, $npm, $hash);
            $st1 = mysqli_stmt_execute($st1_stmt);

            $sql_mhs = "INSERT INTO mahasiswa (npm, nama_mahasiswa, prodi) VALUES (?, ?, ?)";
            $st2_stmt = mysqli_prepare($conn, $sql_mhs);
            mysqli_stmt_bind_param($st2_stmt, "sss", $npm, $nama, $prodi);
            $st2 = mysqli_stmt_execute($st2_stmt);

            if ($st1 && $st2) {
                mysqli_commit($conn);
                $success = "Registrasi berhasil! Silakan login.";
            } else {
                mysqli_rollback($conn);
                $error = "Gagal mendaftar: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | Sarpras Polinela</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .reg-card { max-width: 460px; margin: 6vh auto; border: none; border-radius: 14px; }
    </style>
</head>
<body>
    <div class="card reg-card shadow p-4">
        <div class="text-center mb-4">
            <h4 class="fw-bold text-primary">Daftar Akun Mahasiswa</h4>
            <p class="text-muted small mb-0">Sistem Pengaduan Sarpras Polinela</p>
        </div>

        <?php if ($error): ?><div class="alert alert-danger py-2"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert alert-success py-2"><?php echo htmlspecialchars($success); ?> <a href="login.php">Login sekarang</a></div><?php endif; ?>

        <?php if (!$success): ?>
        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label fw-semibold">NPM</label>
                <input type="text" name="npm" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Lengkap</label>
                <input type="text" name="nama_mahasiswa" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Program Studi</label>
                <input type="text" name="prodi" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Daftar</button>
        </form>
        <?php endif; ?>

        <p class="text-center text-muted small mt-3 mb-0">
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </p>
    </div>
</body>
</html>
