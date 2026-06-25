<?php
session_start();
include 'config/koneksi.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = $result ? mysqli_fetch_assoc($result) : false;

    if ($user) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['login']    = true;
            $_SESSION['id_users'] = $user['id_users'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];

            // Jika role mahasiswa, simpan juga NPM-nya untuk validasi data milik sendiri
            // (asumsi: username akun mahasiswa = NPM mahasiswa, sesuai data awal di database.sql)
            if ($user['role'] === 'mahasiswa') {
                $_SESSION['npm'] = $username;
            }

            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Username atau password salah.";
        }
    } else {
        $error = "Username atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sistem Pengaduan Sarpras Polinela</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .login-card { max-width: 420px; margin: 8vh auto; border: none; border-radius: 14px; }
    </style>
</head>
<body>
    <div class="card login-card shadow p-4">
        <div class="text-center mb-4">
            <h4 class="fw-bold text-primary">SARPRAS POLINELA</h4>
            <p class="text-muted small mb-0">Sistem Informasi Pengaduan Sarana &amp; Prasarana</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label fw-semibold">Username / NPM</label>
                <input type="text" name="username" class="form-control" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Masuk</button>
        </form>

        <p class="text-center text-muted small mt-3 mb-0">
            Belum punya akun? <a href="register.php">Daftar di sini</a>
        </p>
    </div>
</body>
</html>
