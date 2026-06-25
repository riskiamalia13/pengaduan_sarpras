<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) { header("Location: ../login.php"); exit; }
if ($_SESSION['role'] !== 'admin') { header("Location: ../dashboard.php?error=akses_ditolak"); exit; }

$stmt = mysqli_query($conn, "SELECT id_kategori, nama_kategori FROM kategori ORDER BY id_kategori");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Kategori</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{background:#f8f9fa;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;}</style>
</head>
<body>
<nav class="navbar navbar-light bg-white shadow-sm mb-4">
    <div class="container"><a class="navbar-brand fw-bold text-primary" href="../dashboard.php"><i class="bi bi-arrow-left"></i> Dasbor</a></div>
</nav>
<div class="container mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-bold m-0">Kategori Sarpras</h1>
        <a href="tambah_kategori.php" class="btn btn-primary rounded-pill px-4">+ Tambah Kategori</a>
    </div>
    <div class="card shadow-sm p-4" style="border-radius:12px;">
        <table class="table table-hover align-middle m-0">
            <thead class="table-light"><tr><th>ID</th><th>Nama Kategori</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($stmt)): ?>
                <tr>
                    <td>#<?php echo $row['id_kategori']; ?></td>
                    <td><?php echo htmlspecialchars($row['nama_kategori']); ?></td>
                    <td class="text-end">
                        <a href="edit_kategori.php?id=<?php echo $row['id_kategori']; ?>" class="btn btn-sm btn-outline-warning">Ubah</a>
                        <form method="POST" action="hapus_kategori.php" class="d-inline" onsubmit="return confirm('Hapus kategori ini?');">
                            <input type="hidden" name="id_kategori" value="<?php echo $row['id_kategori']; ?>">
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
