<?php
require_once "../config/cek_login.php";
require_once "../config/koneksi.php";

$sql_obat = "SELECT id_obat, nama_obat, satuan, harga, stok FROM obat WHERE stok > 0 ORDER BY nama_obat ASC";
$hasil_obat = mysqli_query($koneksi, $sql_obat);

$pesan_db = "";
$daftar_obat = [];

if ($hasil_obat) {
    if (mysqli_num_rows($hasil_obat) > 0) {
        while ($baris = mysqli_fetch_assoc($hasil_obat)) {
            $daftar_obat[] = $baris;
        }
    }
    mysqli_free_result($hasil_obat);
} else {
    $pesan_db = mysqli_error($koneksi);
}

require_once "../includes/header.php";
?>

<div class="container mt-4">
    <h2>Kasir — Input Transaksi Baru</h2>

    <?php if ($pesan_db !== "") { ?>
        <p class="gagal">Data obat gagal dibaca: <?php echo htmlspecialchars($pesan_db); ?></p>
    <?php } elseif (count($daftar_obat) === 0) { ?>
        <p>Belum ada data obat yang tersedia (stok kosong).</p>
    <?php } ?>

    <form action="" method="POST" id="formTransaksi" onsubmit="return validasiTransaksi()">
        <div id="wadah-item">
            <div class="baris-item" style="display: flex; gap: 10px; margin-bottom: 10px;">
                <select name="id_obat[]" class="pilih-obat" required>
                    <option value="">-- Pilih Obat --</option>
                    <?php foreach ($daftar_obat as $obat) { ?>
                        <option value="<?php echo (int) $obat['id_obat']; ?>" 
                                data-harga="<?php echo (int) $obat['harga']; ?>" 
                                data-stok="<?php echo (int) $obat['stok']; ?>">
                            <?php echo htmlspecialchars($obat['nama_obat']); ?> (Stok: <?php echo (int) $obat['stok']; ?>) - Rp <?php echo number_format($obat['harga'], 0, ',', '.'); ?>
                        </option>
                    <?php } ?>
                </select>

                <input type="number" name="jumlah[]" class="input-jumlah" value="1" min="1" required>
                <input type="text" class="input-subtotal" readonly value="0">
                <button type="button" class="btn-hapus-baris">Hapus Baris</button>
            </div>
        </div>

        <button type="button" id="btnTambahBaris">+ Tambah Item Obat</button>

        <div style="margin-top: 20px;">
            <h4>Total Keseluruhan: <span id="tampilan-total">Rp 0</span></h4>
        </div>

        <button type="submit" name="simpan_transaksi" style="margin-top: 10px;">Simpan Transaksi</button>
    </form>
</div>

<?php 
mysqli_close($koneksi);
require_once "../includes/footer.php"; 
?>