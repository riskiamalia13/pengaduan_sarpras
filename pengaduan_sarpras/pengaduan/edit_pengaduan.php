<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: ../login.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);

// Ambil data lama
$data_lama_prep = mysqli_prepare($conn, "SELECT * FROM pengaduan WHERE id_pengaduan = ?");
mysqli_stmt_bind_param($data_lama_prep, "i", $id);
mysqli_stmt_execute($data_lama_prep);
$data_lama = mysqli_stmt_get_result($data_lama_prep);
$d = $data_lama ? mysqli_fetch_assoc($data_lama) : null;

if (!$d) {
    header("Location: ../dashboard.php");
    exit;
}

// Mahasiswa hanya boleh mengedit laporan miliknya sendiri
if ($_SESSION['role'] === 'mahasiswa' && $d['npm'] != $_SESSION['npm']) {
    header("Location: ../dashboard.php");
    exit;
}

$kategori_list = mysqli_query($conn, "SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori");
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sesuai Bab 4.3: Admin ubah status, Mahasiswa ubah isi laporan miliknya sendiri
    if ($_SESSION['role'] == 'admin') {
        $status = $_POST['status'];
        $up = mysqli_prepare($conn, "UPDATE pengaduan SET status = ? WHERE id_pengaduan = ?");
        mysqli_stmt_bind_param($up, "si", $status, $id);
        $stmt = mysqli_stmt_execute($up);
    } else {
        $lokasi      = trim($_POST['lokasi']);
        $deskripsi   = trim($_POST['deskripsi']);
        $id_kategori = $_POST['id_kategori'];
        $up = mysqli_prepare($conn, "UPDATE pengaduan SET lokasi = ?, deskripsi = ?, id_kategori = ?
                WHERE id_pengaduan = ? AND npm = ?");
        mysqli_stmt_bind_param($up, "ssiis", $lokasi, $deskripsi, $id_kategori, $id, $_SESSION['npm']);
        $stmt = mysqli_stmt_execute($up);
    }

    if ($stmt) {
        header("Location: ../dashboard.php");
        exit;
    } else {
        $error = "Gagal memperbarui data: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Pengaduan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body{background:#f4f6f9;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;}
    .form-card{max-width:560px;margin:6vh auto;border:none;border-radius:14px;}</style>
</head>
<body>
<div class="card form-card shadow p-4">
    <h4 class="fw-bold mb-1">Ubah Pengaduan #<?php echo $d['id_pengaduan']; ?></h4>
    <p class="text-muted small">Lokasi: <?php echo htmlspecialchars($d['lokasi']); ?></p>
    <hr>

    <?php if ($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

    <form method="POST" action="">
        <?php if ($_SESSION['role'] === 'admin'): ?>
            <div class="mb-3">
                <label class="form-label fw-semibold">Status Penanganan</label>
                <select name="status" class="form-select">
                    <option value="Menunggu" <?php if ($d['status']=='Menunggu') echo 'selected'; ?>>Menunggu</option>
                    <option value="Diproses" <?php if ($d['status']=='Diproses') echo 'selected'; ?>>Diproses</option>
                    <option value="Selesai"  <?php if ($d['status']=='Selesai')  echo 'selected'; ?>>Selesai</option>
                </select>
            </div>
        <?php else: ?>
            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori</label>
                <select name="id_kategori" class="form-select" required>
                    <?php while ($k = mysqli_fetch_assoc($kategori_list)): ?>
                        <option value="<?php echo $k['id_kategori']; ?>" <?php if ($k['id_kategori']==$d['id_kategori']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($k['nama_kategori']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Lokasi</label>
                <input type="text" name="lokasi" class="form-control" value="<?php echo htmlspecialchars($d['lokasi']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4" required><?php echo htmlspecialchars($d['deskripsi']); ?></textarea>
            </div>
        <?php endif; ?>

        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="../dashboard.php" class="btn btn-light px-4">Batal</a>
            <button type="submit" class="btn btn-warning px-4 fw-semibold">Simpan Perubahan</button>
        </div>
    </form>
</div>
</body>
</html>
