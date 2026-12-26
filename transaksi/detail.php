<?php
require_once "../config/cek_login.php";
require_once "../config/koneksi.php";

$id = isset($_GET["id"]) ? trim($_GET["id"]) : "";
$obat = null;

if ($id !== "" && ctype_digit($id)) {
    $id_angka = (int) $id;

    $sql = "SELECT id_obat, nama_obat, satuan, harga, stok "
         . "FROM obat WHERE id_obat = ?";
    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id_angka);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);
        $obat = mysqli_fetch_assoc($hasil); 
        mysqli_stmt_close($stmt);
    }
}
mysqli_close($koneksi);

require_once "../includes/header.php";
?>

<div class="card">
    <h1>Detail Obat</h1>

    <?php if ($obat) { ?>
        <table>
            <tr>
                <td>ID Obat</td>
                <td>: <?php echo (int) $obat["id_obat"]; ?></td>
            </tr>
            <tr>
                <td>Nama Obat</td>
                <td>: <?php echo htmlspecialchars($obat["nama_obat"]); ?></td>
            </tr>
            <tr>
                <td>Satuan</td>
                <td>: <?php echo htmlspecialchars($obat["satuan"]); ?></td>
            </tr>
            <tr>
                <td>Harga</td>
                <td>: Rp <?php echo number_format($obat["harga"], 0, ",", "."); ?></td>
            </tr>
            <tr>
                <td>Stok</td>
                <td>: <?php echo (int) $obat["stok"]; ?></td>
            </tr>
        </table>
    <?php } else { ?>
        <p class="gagal">Data obat tidak ditemukan.</p>
    <?php } ?>

    <p><a href="index.php">&laquo; Kembali ke daftar obat</a></p>
</div>

<?php require_once "../includes/footer.php"; ?>