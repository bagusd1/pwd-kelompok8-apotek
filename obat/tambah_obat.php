<?php
require_once '../config/cek_login.php';
require_once '../config/koneksi.php';

$nama_obat = '';
$satuan    = '';
$harga     = '';
$stok      = '';
$error     = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_obat = trim($_POST['nama_obat'] ?? '');
    $satuan    = trim($_POST['satuan'] ?? '');
    $harga_raw = trim($_POST['harga'] ?? '');
    $stok_raw  = trim($_POST['stok'] ?? '');

    $harga = filter_var($harga_raw, FILTER_VALIDATE_INT);
    $stok  = filter_var($stok_raw, FILTER_VALIDATE_INT);

    if ($nama_obat === '' || $satuan === '') {
        $error = 'Nama obat dan satuan wajib diisi.';
    } elseif ($harga === false || $harga <= 0) {
        $error = 'Harga harus berupa angka bulat lebih dari 0.';
    } elseif ($stok === false || $stok < 0) {
        $error = 'Stok harus berupa angka bulat minimal 0.';
    } else {
        $sql  = "INSERT INTO obat (nama_obat, satuan, harga, stok) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssii", $nama_obat, $satuan, $harga, $stok);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                mysqli_close($koneksi);
                header('Location: index.php?status=tersimpan');
                exit;
            }
            $error = 'Gagal menyimpan data obat: ' . mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
        } else {
            $error = 'Gagal menyiapkan query: ' . mysqli_error($koneksi);
        }
    }

    $harga = $harga_raw;
    $stok  = $stok_raw;
}
require_once '../includes/header.php';
?>

<div class="card">
    <h1>Tambah Data Obat</h1>
    <p style="margin-bottom: 14px;">
        <a href="index.php">Kembali ke Data Obat</a>
    </p>

    <?php if ($error !== '') { ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php } ?>

    <form action="tambah_obat.php" method="post">

    <div class="form-group">
        <label for="nama_obat">Nama Obat</label>
        <input type="text" id="nama_obat" name="nama_obat" value="<?php echo htmlspecialchars($nama_obat); ?>" required>
    </div>

    <div class="form-group">
        <label for="satuan">Satuan</label>
        <input type="text" id="satuan" name="satuan" value="<?php echo htmlspecialchars($satuan); ?>" placeholder="Contoh: Strip, Botol, Kaplet" required>
    </div>

    <div class="form-group">
        <label for="harga">Harga</label>
        <input type="number" id="harga" name="harga" min="1" value="<?php echo htmlspecialchars($harga); ?>" required>
    </div>

    <div class="form-group">
        <label for="stok">Stok</label>
        <input type="number" id="stok" name="stok" min="0" value="<?php echo htmlspecialchars($stok); ?>" required>
    </div>

        <button class="btn btn-primary" type="submit">Simpan</button>
    </form>
</div>

<?php mysqli_close($koneksi); ?>

<?php require_once '../includes/footer.php'; ?>