<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];

// Statistik pengaduan
$total_q    = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pengaduan");
$total      = mysqli_fetch_assoc($total_q)['total'];

$menunggu_q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pengaduan WHERE status='Menunggu'");
$menunggu   = mysqli_fetch_assoc($menunggu_q)['total'];

$diproses_q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pengaduan WHERE status='Diproses'");
$diproses   = mysqli_fetch_assoc($diproses_q)['total'];

$selesai_q  = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pengaduan WHERE status='Selesai'");
$selesai    = mysqli_fetch_assoc($selesai_q)['total'];

// Daftar pengaduan - admin lihat semua, mahasiswa lihat milik sendiri
if ($role === 'admin') {
    $sql = "SELECT p.id_pengaduan, p.npm, m.nama_mahasiswa, k.nama_kategori, p.lokasi, p.deskripsi, p.tanggal, p.status
            FROM pengaduan p
            JOIN mahasiswa m ON p.npm = m.npm
            JOIN kategori k ON p.id_kategori = k.id_kategori
            ORDER BY p.id_pengaduan DESC";
    $stmt = mysqli_query($conn, $sql);
} else {
    $sql = "SELECT p.id_pengaduan, p.npm, m.nama_mahasiswa, k.nama_kategori, p.lokasi, p.deskripsi, p.tanggal, p.status
            FROM pengaduan p
            JOIN mahasiswa m ON p.npm = m.npm
            JOIN kategori k ON p.id_kategori = k.id_kategori
            WHERE p.npm = ?
            ORDER BY p.id_pengaduan DESC";
    $stmt_prep = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt_prep, "s", $_SESSION['npm']);
    mysqli_stmt_execute($stmt_prep);
    $stmt = mysqli_stmt_get_result($stmt_prep);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dasbor Pengaduan Sarpras | POLINELA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar-brand-custom { font-weight: 700; color: #1e3a8a !important; }
        .card-counter { border: none; border-radius: 12px; transition: transform 0.2s; }
        .card-counter:hover { transform: translateY(-3px); }
        .table-container { background: white; border-radius: 12px; border: none; }
        .badge-status { padding: 6px 12px; border-radius: 30px; font-weight: 600; font-size: 0.85rem; }
        .admin-link { color: #6c757d; text-decoration: none; font-size: .8rem; }
        .admin-link:hover { color: #1e3a8a; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand navbar-brand-custom" href="dashboard.php">
            <i class="bi bi-building-gear me-2 text-primary"></i>SARPRAS POLINELA
        </a>
        <span class="navbar-text ms-auto d-none d-sm-inline-block text-muted">
            <small>Sistem Pengaduan Relasional (db_pengaduan_sarpras)</small>
        </span>
        <span class="ms-3 d-flex align-items-center gap-2">
            <small class="text-muted"><?php echo htmlspecialchars($_SESSION['username']); ?></small>
            <a href="logout.php" class="admin-link"><i class="bi bi-box-arrow-right"></i></a>
        </span>
    </div>
</nav>

<div class="container mb-5">

    <?php if (isset($_GET['error']) && $_GET['error'] === 'akses_ditolak'): ?>
        <div class="alert alert-warning">Anda tidak memiliki akses ke halaman tersebut.</div>
    <?php endif; ?>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold text-gray-800 m-0">Daftar Laporan Pengaduan</h1>
            <p class="text-muted m-0">Pantau dan kelola laporan kerusakan fasilitas sarana prasarana kampus</p>
        </div>
        <a href="pengaduan/tambah_pengaduan.php" class="btn btn-primary btn-lg shadow-sm rounded-pill px-4" style="font-size: 0.95rem;">
            <i class="bi bi-plus-circle me-2"></i>Buat Pengaduan Mandiri
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card card-counter shadow-sm bg-white p-3 border-start border-primary border-4">
                <div class="text-muted small fw-bold text-uppercase">Total Laporan</div>
                <div class="h2 fw-bold text-dark m-0"><?php echo $total; ?></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-counter shadow-sm bg-white p-3 border-start border-warning border-4">
                <div class="text-muted small fw-bold text-uppercase">Menunggu</div>
                <div class="h2 fw-bold text-warning m-0"><?php echo $menunggu; ?></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-counter shadow-sm bg-white p-3 border-start border-info border-4">
                <div class="text-muted small fw-bold text-uppercase">Diproses</div>
                <div class="h2 fw-bold text-info m-0"><?php echo $diproses; ?></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-counter shadow-sm bg-white p-3 border-start border-success border-4">
                <div class="text-muted small fw-bold text-uppercase">Selesai</div>
                <div class="h2 fw-bold text-success m-0"><?php echo $selesai; ?></div>
            </div>
        </div>
    </div>

    <div class="card table-container shadow-sm p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle m-0">
                <thead class="table-light text-secondary text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                    <tr>
                        <th class="py-3">No. Tiket</th>
                        <th class="py-3">Pelapor (NPM)</th>
                        <th class="py-3">Kategori</th>
                        <th class="py-3">Lokasi</th>
                        <th class="py-3">Deskripsi Kerusakan</th>
                        <th class="py-3">Tanggal</th>
                        <th class="py-3 text-center">Status</th>
                        <th class="py-3 text-end">Aksi Kontrol</th>
                    </tr>
                </thead>
                <tbody style="font-size: 0.9rem;">
                <?php
                $ada_data = false;
                if ($stmt) {
                    while ($row = mysqli_fetch_assoc($stmt)) {
                        $ada_data = true;
                        $badge_color = "bg-warning text-dark";
                        if ($row['status'] == 'Diproses') $badge_color = "bg-info text-white";
                        if ($row['status'] == 'Selesai')  $badge_color = "bg-success text-white";
                        ?>
                        <tr>
                            <td class="fw-bold text-secondary">#<?php echo $row['id_pengaduan']; ?></td>
                            <td><span class="fw-bold d-block"><?php echo htmlspecialchars($row['nama_mahasiswa']); ?></span>
                                <small class="text-muted"><?php echo htmlspecialchars($row['npm']); ?></small></td>
                            <td><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($row['nama_kategori']); ?></span></td>
                            <td><i class="bi bi-geo-alt text-danger me-1"></i><?php echo htmlspecialchars($row['lokasi']); ?></td>
                            <td><p class="m-0 text-truncate" style="max-width: 250px;" title="<?php echo htmlspecialchars($row['deskripsi']); ?>"><?php echo htmlspecialchars($row['deskripsi']); ?></p></td>
                            <td><?php echo date('d M Y', strtotime($row['tanggal'])); ?></td>
                            <td class="text-center"><span class="badge-status <?php echo $badge_color; ?>"><?php echo $row['status']; ?></span></td>
                            <td class="text-end">
                                <div class="btn-group" role="group">
                                    <?php if ($role === 'admin' || ($role === 'mahasiswa' && $row['npm'] == $_SESSION['npm'])): ?>
                                        <a href="pengaduan/edit_pengaduan.php?id=<?php echo $row['id_pengaduan']; ?>" class="btn btn-sm btn-outline-warning" title="Ubah Status"><i class="bi bi-pencil-square"></i></a>
                                    <?php endif; ?>
                                    <?php if ($role === 'admin'): ?>
                                        <form method="POST" action="pengaduan/hapus_pengaduan.php" class="d-inline" onsubmit="return confirm('Hapus permanen laporan ini?');">
                                            <input type="hidden" name="id_pengaduan" value="<?php echo $row['id_pengaduan']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php
                    }
                }
                if (!$ada_data) {
                    echo "<tr><td colspan='8' class='text-center py-5 text-muted'><i class='bi bi-inbox h1 d-block mb-2 text-secondary'></i>Belum ada laporan pengaduan masuk.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if ($role === 'admin'): ?>
    <div class="mt-3 d-flex gap-3">
        <a href="mahasiswa/data_mahasiswa.php" class="admin-link"><i class="bi bi-people me-1"></i>Kelola Mahasiswa</a>
        <a href="kategori/data_kategori.php" class="admin-link"><i class="bi bi-tags me-1"></i>Kelola Kategori</a>
        <a href="users/data_users.php" class="admin-link"><i class="bi bi-shield-lock me-1"></i>Kelola Akun</a>
    </div>
    <?php endif; ?>

</div>

</body>
</html>
