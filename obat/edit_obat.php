<?php
require_once __DIR__ . '/../config/cek_login.php';
require_once __DIR__ . '/../config/koneksi.php';

$id = (int) ($_GET['id'] ?? $_POST['id_obat'] ?? 0);
if ($id <= 0) {
    header('Location: index.php?status=id_tidak_valid');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_obat = mysqli_real_escape_string($koneksi, trim($_POST['nama_obat'] ?? ''));
    $satuan    = mysqli_real_escape_string($koneksi, trim($_POST['satuan'] ?? ''));
    $harga     = (int) ($_POST['harga'] ?? 0);
    $stok      = (int) ($_POST['stok'] ?? 0);

    if ($nama_obat === '' || $satuan === '' || $harga <= 0 || $stok < 0) {
        $error = 'Lengkapi semua data dengan benar.';
    } else {
        $query = "UPDATE obat
                  SET nama_obat = '$nama_obat', satuan = '$satuan', harga = $harga, stok = $stok
                  WHERE id_obat = $id";

        if (mysqli_query($koneksi, $query)) {
            header('Location: index.php?status=terupdate');
            exit;
        } else {
            $error = 'Gagal mengubah data: ' . mysqli_error($koneksi);
        }
    }
}

$hasil = mysqli_query($koneksi, "SELECT id_obat, nama_obat, satuan, harga, stok FROM obat WHERE id_obat = $id");
$data  = mysqli_fetch_assoc($hasil);

if (!$data) {
    header('Location: index.php?status=tidak_ditemukan');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Obat</title>
</head>
<body>
    <h2>Edit Data Obat</h2>
    <a href="index.php">Kembali</a>

    <?php if ($error !== '') { ?>
        <p style="color: red;"><?= htmlspecialchars($error); ?></p>
    <?php } ?>

    <form action="edit_obat.php?id=<?= (int) $data['id_obat']; ?>" method="POST">
        <input type="hidden" name="id_obat" value="<?= (int) $data['id_obat']; ?>">

        <label>Nama Obat</label><br>
        <input type="text" name="nama_obat" value="<?= htmlspecialchars($data['nama_obat']); ?>" maxlength="100" required>
        <br><br>

        <label>Satuan</label><br>
        <input type="text" name="satuan" value="<?= htmlspecialchars($data['satuan']); ?>" maxlength="30" required>
        <br><br>

        <label>Harga</label><br>
        <input type="number" name="harga" value="<?= (int) $data['harga']; ?>" min="1" required>
        <br><br>

        <label>Stok</label><br>
        <input type="number" name="stok" value="<?= (int) $data['stok']; ?>" min="0" required>
        <br><br>

        <button type="submit" name="update">Update</button>
        <a href="index.php"><button type="button">Kembali</button></a>
    </form>
</body>
</html>