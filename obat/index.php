<?php
require_once 'koneksi.php';

$sql = "SELECT * FROM obat ORDER BY id DESC";
$result = mysqli_query($koneksi, $sql);

if (!$result) {
    die("Query gagal dijalankan: " . mysqli_error($koneksi));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Obat</title>
</head>
<body>

    <h1>Daftar Data Obat</h1>
    <p><a href="tambah.php">+ Tambah Data Obat</a></p>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Obat</th>
                <th>Nama Obat</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            if (mysqli_num_rows($result) > 0) :
                while ($row = mysqli_fetch_assoc($result)) :
            ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['kode_obat'] ?? ''); ?></td>
                    <td><?= htmlspecialchars($row['nama_obat'] ?? ''); ?></td>
                    <td><?= htmlspecialchars($row['kategori'] ?? ''); ?></td>
                    <td><?= htmlspecialchars($row['stok'] ?? 0); ?></td>
                    <td>Rp <?= number_format((float)($row['harga'] ?? 0), 0, ',', '.'); ?></td>
                    <td>
                        <a href="edit.php?id=<?= urlencode($row['id'] ?? ''); ?>">Edit</a> |
                        <a href="hapus.php?id=<?= urlencode($row['id'] ?? ''); ?>" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
                    </td>
                </tr>
            <?php
                endwhile;
            else :
            ?>
                <tr>
                    <td colspan="7" align="center">Belum ada data obat.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>
<?php
mysqli_free_result($result);
mysqli_close($koneksi);
?>