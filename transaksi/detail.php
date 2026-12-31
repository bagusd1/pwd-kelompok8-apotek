<?php
require_once "../config/cek_login.php";
require_once "../config/koneksi.php";

$id = isset($_GET["id"]) ? trim($_GET["id"]) : "";
$header = null;
$rincian = array();

if ($id !== "" && ctype_digit($id)) {
    $id_transaksi = (int) $id;

    // Data utama transaksi + nama kasir
    $sql_header = "SELECT transaksi.id_transaksi, transaksi.tanggal, transaksi.total, user.nama_lengkap "
                . "FROM transaksi "
                . "INNER JOIN user ON transaksi.id_user = user.id_user "
                . "WHERE transaksi.id_transaksi = ?";
    $stmt_h = mysqli_prepare($koneksi, $sql_header);

    if ($stmt_h) {
        mysqli_stmt_bind_param($stmt_h, "i", $id_transaksi);
        mysqli_stmt_execute($stmt_h);
        $hasil_h = mysqli_stmt_get_result($stmt_h);
        $header = mysqli_fetch_assoc($hasil_h);
        mysqli_stmt_close($stmt_h);
    }

    // Daftar item obat pada transaksi
    if ($header) {
        $sql_rincian = "SELECT detail_transaksi.jumlah, detail_transaksi.subtotal, obat.nama_obat, obat.satuan, obat.harga "
                     . "FROM detail_transaksi "
                     . "INNER JOIN obat ON detail_transaksi.id_obat = obat.id_obat "
                     . "WHERE detail_transaksi.id_transaksi = ?";
        $stmt_r = mysqli_prepare($koneksi, $sql_rincian);

        if ($stmt_r) {
            mysqli_stmt_bind_param($stmt_r, "i", $id_transaksi);
            mysqli_stmt_execute($stmt_r);
            $hasil_r = mysqli_stmt_get_result($stmt_r);
            while ($baris = mysqli_fetch_assoc($hasil_r)) {
                $rincian[] = $baris;
            }
            mysqli_free_result($hasil_r);
            mysqli_stmt_close($stmt_r);
        }
    }
}
mysqli_close($koneksi);

require_once "../includes/header.php";
?>

<div class="card struk-box">
    <?php if ($header) { ?>
        <h2>APOTEK KELOMPOK 8</h2>
        <p>
            No Nota: #<?php echo (int) $header["id_transaksi"]; ?><br>
            Tanggal: <?php echo htmlspecialchars(date("d-m-Y H:i", strtotime($header["tanggal"]))); ?><br>
            Kasir: <?php echo htmlspecialchars($header["nama_lengkap"]); ?>
        </p>

        <table>
            <tr>
                <th>Nama Obat</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>
            <?php foreach ($rincian as $item) { ?>
            <tr>
                <td><?php echo htmlspecialchars($item["nama_obat"]); ?> (<?php echo htmlspecialchars($item["satuan"]); ?>)</td>
                <td>Rp <?php echo number_format($item["harga"], 0, ",", "."); ?></td>
                <td><?php echo (int) $item["jumlah"]; ?></td>
                <td>Rp <?php echo number_format($item["subtotal"], 0, ",", "."); ?></td>
            </tr>
            <?php } ?>
        </table>

        <h3>Total Keseluruhan: Rp <?php echo number_format($header["total"], 0, ",", "."); ?></h3>
        <p>Terima kasih, semoga lekas sembuh.</p>
    <?php } else { ?>
        <p class="alert alert-danger">Data transaksi tidak ditemukan.</p>
    <?php } ?>

    <div class="no-print" style="margin-top: 20px;">
        <a href="index.php" class="btn" style="background-color: #e5e7eb; color: #1f2937;">&laquo; Kembali ke Riwayat</a>
        <?php if ($header) { ?>
            <button class="btn btn-primary" type="button" onclick="window.print()">Cetak Struk</button>
        <?php } ?>
    </div>
</div>

<?php require_once "../includes/footer.php"; ?>