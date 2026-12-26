<?php
require_once __DIR__ . '/../config/cek_login.php';
require_once __DIR__ . '/../config/koneksi.php';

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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Obat</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input[type="text"], input[type="number"] { width: 320px; padding: 6px; }
        button { margin-top: 16px; padding: 8px 18px; }
        .error { color: #b71c1c; background: #fdecea; padding: 10px; width: 320px; }
    </style>
</head>
<body>
    <h1>Tambah Data Obat</h1>
    <p><a href="index.php">Kembali ke Data Obat</a></p>

    <?php if ($error !== '') { ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php } ?>

    <form action="tambah_obat.php" method="post">
        <label for="nama_obat">Nama Obat</label>
        <input type="text" id="nama_obat" name="nama_obat" value="<?php echo htmlspecialchars($nama_obat); ?>" required>

        <label for="satuan">Satuan</label>
        <input type="text" id="satuan" name="satuan" value="<?php echo htmlspecialchars($satuan); ?>" placeholder="Contoh: Strip, Botol, Kaplet" required>

        <label for="harga">Harga</label>
        <input type="number" id="harga" name="harga" min="1" value="<?php echo htmlspecialchars($harga); ?>" required>

        <label for="stok">Stok</label>
        <input type="number" id="stok" name="stok" min="0" value="<?php echo htmlspecialchars($stok); ?>" required>

        <button type="submit">Simpan</button>
    </form>

    <?php mysqli_close($koneksi); ?>
</body>
</html>