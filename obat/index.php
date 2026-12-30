<?php
require_once '../config/cek_login.php';
require_once '../config/koneksi.php';

$status = isset($_GET['status']) ? trim($_GET['status']) : '';
$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';

$hasil = null;
$stmt = null;
$pesan_db = '';
$jumlah = 0;

if ($keyword !== '') {
    $like = '%' . $keyword . '%';
    $sql = "SELECT id_obat, nama_obat, satuan, harga, stok FROM obat WHERE nama_obat LIKE ? OR satuan LIKE ? ORDER BY id_obat DESC";
    $stmt = mysqli_prepare($koneksi, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ss", $like, $like);
        if (mysqli_stmt_execute($stmt)) {
            $hasil = mysqli_stmt_get_result($stmt);
        } else {
            $pesan_db = mysqli_stmt_error($stmt);
        }
    } else {
        $pesan_db = mysqli_error($koneksi);
    }
} else {
    $sql = "SELECT id_obat, nama_obat, satuan, harga, stok FROM obat ORDER BY id_obat DESC";
    $hasil = mysqli_query($koneksi, $sql);
    if (!$hasil) {
        $pesan_db = mysqli_error($koneksi);
    }
}

if ($hasil) {
    $jumlah = mysqli_num_rows($hasil);
}

require_once '../includes/header.php';
?>

<div class="card">
    <h1>Data Obat</h1>
    <p><a href="tambah_obat.php" class="btn btn-primary">+ Tambah Obat</a></p>

    <form action="" method="get">
        <label for="q">Cari:</label>
        <input type="text" id="q" name="q" value="<?php echo htmlspecialchars($keyword); ?>" placeholder="Nama obat atau satuan">
        <button type="submit" class="btn btn-primary" >Cari</button>
        <?php if ($keyword !== '') { ?>
            <a href="index.php">Reset</a>
        <?php } ?>
    </form>

        <?php if ($status === 'tersimpan') { ?>
        <p class="alert alert-success">Data obat berhasil disimpan.</p>
    <?php } elseif ($status === 'terupdate') { ?>
        <p class="alert alert-success">Data obat berhasil diperbarui.</p>
    <?php } elseif ($status === 'terhapus') { ?>
        <p class="alert alert-success">Data obat berhasil dihapus.</p>
    <?php } elseif ($status === 'tidak_ditemukan') { ?>
        <p class="alert alert-danger">Data tidak ditemukan atau sudah dihapus.</p>
    <?php } elseif ($status === 'id_tidak_valid') { ?>
        <p class="alert alert-danger">ID data tidak valid.</p>
    <?php } ?>

    <?php if (!$hasil && $pesan_db !== '') { ?>
        <p class="alert alert-danger">Data gagal dibaca: <?php echo htmlspecialchars($pesan_db); ?></p>
    <?php } elseif ($jumlah === 0) { ?>
        <p>Belum ada data obat.</p>
    <?php } else { ?>
        <p>Jumlah data: <?php echo $jumlah; ?></p>
    
    <table>
        <tr>
            <th>No</th>
            <th>Nama Obat</th>
            <th>Satuan</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)) { ?>
        <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($baris['nama_obat']); ?></td>
                    <td><?php echo htmlspecialchars($baris['satuan']); ?></td>
                    <td>Rp <?php echo number_format((int) $baris['harga'], 0, ',', '.'); ?></td>
                    <td><?php echo (int) $baris['stok']; ?></td>
                    <td>
                        <a class="btn btn-primary" href="edit_obat.php?id=<?php echo (int) $baris['id_obat']; ?>">Edit</a>
                        <form style="display: inline;" class="inline" action="hapus_obat.php" method="post" onsubmit="return confirm('Yakin ingin menghapus data obat ini?');">
                            <input type="hidden" name="id" value="<?php echo (int) $baris['id_obat']; ?>">
                            <button class="btn btn-danger" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </table>
        <?php mysqli_free_result($hasil); ?>
    <?php } ?>
</div>

    <?php
    if ($stmt) {
        mysqli_stmt_close($stmt);
    }
    mysqli_close($koneksi);
    ?>
<?php require_once '../includes/footer.php'; ?>