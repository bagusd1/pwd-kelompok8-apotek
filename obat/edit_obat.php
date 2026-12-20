<?php
require_once '../config/cek_login.php';
require_once '../config/koneksi.php';

$id = $_GET['id'];
echo $id;

$query = "SELECT * FROM obat WHERE id = ?";

$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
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

    <form action="" method="POST">

        <input type="hidden" name="id" value="<?= htmlspecialchars($row['id'] ?? ''); ?>">

        <label>Kode Obat</label><br>
        <input type="text" name="kode_obat" value="<?= htmlspecialchars($row['kode_obat'] ?? ''); ?>" maxlength="20" required>
        <br><br>

        <label>Nama Obat</label><br>
        <input type="text" name="nama_obat" value="<?= htmlspecialchars($row['nama_obat'] ?? ''); ?>" maxlength="100" required>
        <br><br>

        <label>Kategori</label><br>
        <select name="kategori" required>
            <option value="Tablet" <?= ($row['kategori'] ?? '') == "Tablet" ? "selected" : ""; ?>>Tablet</option>
            <option value="Kapsul" <?= ($row['kategori'] ?? '') == "Kapsul" ? "selected" : ""; ?>>Kapsul</option>
            <option value="Sirup" <?= ($row['kategori'] ?? '') == "Sirup" ? "selected" : ""; ?>>Sirup</option>
            <option value="Salep" <?= ($row['kategori'] ?? '') == "Salep" ? "selected" : ""; ?>>Salep</option>
        </select><br><br>

        <label>Stok</label><br>
        <input type="number" name="stok" value="<?= htmlspecialchars($row['stok'] ?? ''); ?>" min="0" required>
        <br><br>

        <label>Harga</label><br>
        <input type="number" name="harga" value="<?= htmlspecialchars($row['harga'] ?? ''); ?>" min="0" required>
        <br><br>

        <label>Keterangan</label><br>
        <textarea name="keterangan" rows="4" cols="40"><?= htmlspecialchars($row['keterangan'] ?? ''); ?></textarea>
        <br><br>

        <button type="submit" name="update">Update</button>
        <a href="index.php"><button type="button">Kembali</button></a>
    </form>
</body>
</html>