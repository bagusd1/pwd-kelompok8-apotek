<?php
require_once "../config/cek_login.php";
require_once "../config/koneksi.php";

$tgl_awal  = isset($_GET["tgl_awal"]) ? trim($_GET["tgl_awal"]) : "";
$tgl_akhir = isset($_GET["tgl_akhir"]) ? trim($_GET["tgl_akhir"]) : "";

$pesan_db = "";
$jumlah   = 0;
$hasil    = false;

if ($tgl_awal !== "" && $tgl_akhir !== "") {
    $sql = "SELECT transaksi.id_transaksi, transaksi.tanggal, transaksi.total, user.nama_lengkap "
         . "FROM transaksi "
         . "INNER JOIN user ON transaksi.id_user = user.id_user "
         . "WHERE DATE(transaksi.tanggal) BETWEEN ? AND ? "
         . "ORDER BY transaksi.tanggal DESC";
    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ss", $tgl_awal, $tgl_akhir);
        if (mysqli_stmt_execute($stmt)) {
            $hasil = mysqli_stmt_get_result($stmt);
            $jumlah = mysqli_num_rows($hasil);
        } else {
            $pesan_db = mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    } else {
        $pesan_db = mysqli_error($koneksi);
    }
} else {
    // Tidak ada input pengguna -> pakai mysqli_query biasa
    $sql = "SELECT transaksi.id_transaksi, transaksi.tanggal, transaksi.total, user.nama_lengkap "
         . "FROM transaksi "
         . "INNER JOIN user ON transaksi.id_user = user.id_user "
         . "ORDER BY transaksi.tanggal DESC";
    $hasil = mysqli_query($koneksi, $sql);

    if ($hasil) {
        $jumlah = mysqli_num_rows($hasil);
    } else {
        $pesan_db = mysqli_error($koneksi);
    }
}

require_once "../includes/header.php";
?>

<div class="card">
    <h1>Riwayat Transaksi Apotek</h1>

    <form method="GET" action="index.php" style="margin: 15px 0; display: flex; gap: 10px; align-items: center;">
        <label for="tgl_awal">Dari:</label>
        <input type="date" id="tgl_awal" name="tgl_awal" value="<?php echo htmlspecialchars($tgl_awal); ?>">

        <label for="tgl_akhir">Sampai:</label>
        <input type="date" id="tgl_akhir" name="tgl_akhir" value="<?php echo htmlspecialchars($tgl_akhir); ?>">

        <button class="btn btn-primary" type="submit">Filter</button>
        <a class="btn" style="background-color: #e5e7eb; color: #1f2937" href="index.php">Reset</a>
    </form>

    <p><a href="tambah.php" class="btn btn-primary">+ Transaksi Baru</a></p>

    <?php if (!$hasil) { ?>
        <p class="alert alert-danger">Data riwayat transaksi gagal dibaca: <?php echo htmlspecialchars($pesan_db); ?></p>
    <?php } elseif ($jumlah === 0) { ?>
        <p>Belum ada data transaksi<?php echo ($tgl_awal !== "" && $tgl_akhir !== "") ? " pada rentang tanggal tersebut" : ""; ?>.</p>
    <?php } else { ?>
        <p>Jumlah transaksi: <?php echo $jumlah; ?></p>
        <table>
            <tr>
                <th>No</th>
                <th>ID Nota</th>
                <th>Tanggal</th>
                <th>Petugas</th>
                <th>Total Bayar</th>
                <th>Aksi</th>
            </tr>
            <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)) { ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td>#<?php echo (int) $baris["id_transaksi"]; ?></td>
                <td><?php echo htmlspecialchars(date("d-m-Y H:i", strtotime($baris["tanggal"]))); ?></td>
                <td><?php echo htmlspecialchars($baris["nama_lengkap"]); ?></td>
                <td>Rp <?php echo number_format($baris["total"], 0, ",", "."); ?></td>
                <td>
                    <a class="btn btn-primary" href="detail.php?id=<?php echo (int) $baris["id_transaksi"]; ?>">Lihat Detail / Cetak Struk</a>
                </td>
            </tr>
            <?php } ?>
        </table>
        <?php mysqli_free_result($hasil); ?>
    <?php } ?>
</div>

<?php
mysqli_close($koneksi);
require_once "../includes/footer.php";
?>