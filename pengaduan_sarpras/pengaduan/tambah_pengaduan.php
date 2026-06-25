<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: ../login.php");
    exit;
}

$error = "";

// Ambil daftar kategori untuk dropdown
$kategori_list = mysqli_query($conn, "SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $npm        = $_SESSION['role'] === 'mahasiswa' ? $_SESSION['npm'] : trim($_POST['npm']);
    $id_kategori = $_POST['id_kategori'];
    $lokasi     = trim($_POST['lokasi']);
    $deskripsi  = trim($_POST['deskripsi']);
    $tanggal    = $_POST['tanggal'];

    if ($lokasi === '' || $deskripsi === '' || $tanggal === '') {
        $error = "Semua field wajib diisi.";
    } else {
        // Kategori baru ("Lainnya")
        if ($id_kategori === 'lainnya') {
            $kategori_manual = trim($_POST['kategori_manual']);
            $q_max = mysqli_query($conn, "SELECT IFNULL(MAX(id_kategori),0) AS max_id FROM kategori");
            $max_id = mysqli_fetch_assoc($q_max)['max_id'];
            $id_kategori = $max_id + 1;
            $ins_kat = mysqli_prepare($conn, "INSERT INTO kategori (id_kategori, nama_kategori) VALUES (?, ?)");
            mysqli_stmt_bind_param($ins_kat, "is", $id_kategori, $kategori_manual);
            mysqli_stmt_execute($ins_kat);
        }

        $sql = "INSERT INTO pengaduan (npm, id_kategori, lokasi, deskripsi, tanggal, status)
                VALUES (?, ?, ?, ?, ?, 'Menunggu')";
        $ins = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($ins, "sisss", $npm, $id_kategori, $lokasi, $deskripsi, $tanggal);
        $stmt = mysqli_stmt_execute($ins);

        if ($stmt) {
            header("Location: ../dashboard.php");
            exit;
        } else {
            $error = "Gagal menyimpan laporan: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pengaduan Sarpras</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .form-card { border: none; border-radius: 14px; background: white; }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card form-card shadow p-4 p-md-5">
                <div class="text-center mb-4">
                    <h3 class="fw-bold mb-1">Form Pengaduan Mandiri</h3>
                    <p class="text-muted small">Laporkan kondisi kerusakan fasilitas kampus</p>
                    <hr>
                </div>

                <?php if ($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

                <form method="POST" action="">
                    <div class="row g-3">
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                        <div class="col-12">
                            <label class="form-label fw-semibold">NPM Pelapor</label>
                            <input type="text" name="npm" class="form-control" required placeholder="NPM mahasiswa pelapor">
                        </div>
                        <?php endif; ?>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Kategori Fasilitas</label>
                            <select name="id_kategori" id="kategori_select" class="form-select" onchange="cekKategori(this.value)" required>
                                <option value="">-- Pilih Jenis Kerusakan --</option>
                                <?php while ($k = mysqli_fetch_assoc($kategori_list)): ?>
                                    <option value="<?php echo $k['id_kategori']; ?>"><?php echo htmlspecialchars($k['nama_kategori']); ?></option>
                                <?php endwhile; ?>
                                <option value="lainnya">Lainnya (Ketik Manual...)</option>
                            </select>
                            <div id="input-kategori-manual" class="mt-3 card card-body bg-light border-0" style="display:none;">
                                <label class="form-label small fw-semibold">Tulis Kategori Baru</label>
                                <input type="text" name="kategori_manual" id="kategori_manual" class="form-control">
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Lokasi Kejadian</label>
                            <input type="text" name="lokasi" class="form-control" required placeholder="Misal: Ruang Kuliah MI 2A">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Detail Deskripsi Kerusakan</label>
                            <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Tanggal Melapor</label>
                            <input type="date" name="tanggal" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>

                        <div class="col-12 d-flex justify-content-end gap-2 mt-4">
                            <a href="../dashboard.php" class="btn btn-light px-4">Batal</a>
                            <button type="submit" class="btn btn-primary px-4 shadow-sm">Kirim Laporan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function cekKategori(val) {
    var el = document.getElementById('input-kategori-manual');
    var inp = document.getElementById('kategori_manual');
    if (val === 'lainnya') { el.style.display = 'block'; inp.setAttribute('required','required'); }
    else { el.style.display = 'none'; inp.removeAttribute('required'); }
}
</script>
</body>
</html>
