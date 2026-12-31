<?php
require_once "../config/cek_login.php";
require_once "../config/koneksi.php";

$errors = array();
$pesan_db = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["simpan_transaksi"])) {
    $array_id_obat = isset($_POST["id_obat"]) ? $_POST["id_obat"] : array();
    $array_jumlah  = isset($_POST["jumlah"]) ? $_POST["jumlah"] : array();
    $id_user       = (int) $_SESSION["id_user"];
    $tanggal       = date("Y-m-d H:i:s");

    $total_bayar = 0;
    $item_valid  = array();

    for ($i = 0; $i < count($array_id_obat); $i++) {
        $id_ob_str = isset($array_id_obat[$i]) ? trim($array_id_obat[$i]) : "";
        $jml_str   = isset($array_jumlah[$i]) ? trim($array_jumlah[$i]) : "";

        if ($id_ob_str !== "" && ctype_digit($id_ob_str) && $jml_str !== "" && ctype_digit($jml_str) && (int) $jml_str > 0) {
            $id_ob = (int) $id_ob_str;
            $jml   = (int) $jml_str;

            $stmt_cek = mysqli_prepare($koneksi, "SELECT harga, stok FROM obat WHERE id_obat = ?");
            if ($stmt_cek) {
                mysqli_stmt_bind_param($stmt_cek, "i", $id_ob);
                mysqli_stmt_execute($stmt_cek);
                $res_cek = mysqli_stmt_get_result($stmt_cek);
                $obat_db = mysqli_fetch_assoc($res_cek);
                mysqli_stmt_close($stmt_cek);

                if ($obat_db && $jml <= (int) $obat_db["stok"]) {
                    $subtotal = (int) $obat_db["harga"] * $jml;
                    $total_bayar += $subtotal;
                    $item_valid[] = array(
                        "id_ob"    => $id_ob,
                        "jml"      => $jml,
                        "subtotal" => $subtotal
                    );
                }
            }
        }
    }

    if (count($item_valid) > 0) {
        $stmt_tr = mysqli_prepare($koneksi, "INSERT INTO transaksi (tanggal, id_user, total) VALUES (?, ?, ?)");
        if ($stmt_tr) {
            mysqli_stmt_bind_param($stmt_tr, "sii", $tanggal, $id_user, $total_bayar);
            if (mysqli_stmt_execute($stmt_tr)) {
                $id_transaksi_baru = mysqli_insert_id($koneksi);
                mysqli_stmt_close($stmt_tr);

                foreach ($item_valid as $item) {
                    $stmt_dt = mysqli_prepare($koneksi, "INSERT INTO detail_transaksi (id_transaksi, id_obat, jumlah, subtotal) VALUES (?, ?, ?, ?)");
                    if ($stmt_dt) {
                        mysqli_stmt_bind_param($stmt_dt, "iiii", $id_transaksi_baru, $item["id_ob"], $item["jml"], $item["subtotal"]);
                        mysqli_stmt_execute($stmt_dt);
                        mysqli_stmt_close($stmt_dt);
                    }

                    // Commit 6: Pengurangan stok obat otomatis
                    $stmt_stok = mysqli_prepare($koneksi, "UPDATE obat SET stok = stok - ? WHERE id_obat = ?");
                    if ($stmt_stok) {
                        mysqli_stmt_bind_param($stmt_stok, "ii", $item["jml"], $item["id_ob"]);
                        mysqli_stmt_execute($stmt_stok);
                        mysqli_stmt_close($stmt_stok);
                    }
                }

                mysqli_close($koneksi);
                header("Location: detail.php?id=" . $id_transaksi_baru);
                exit;
            } else {
                $pesan_db = mysqli_stmt_error($stmt_tr);
                mysqli_stmt_close($stmt_tr);
            }
        } else {
            $pesan_db = mysqli_error($koneksi);
        }
    }
}

$sql_obat = "SELECT id_obat, nama_obat, satuan, harga, stok FROM obat WHERE stok > 0 ORDER BY nama_obat ASC";
$hasil_obat = mysqli_query($koneksi, $sql_obat);

$daftar_obat = array();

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

<div class="card">
    <h1>Kasir — Input Transaksi Baru</h1>

    <?php if ($pesan_db !== "") { ?>
        <p class="alert alert-danger">Data obat gagal dibaca: <?php echo htmlspecialchars($pesan_db); ?></p>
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
                <button type="button" class="btn btn-danger btn-hapus-baris">Hapus Baris</button>
            </div>
        </div>

        <button class="btn" style="background-color: #e5e7eb; color:#1f2937;" type="button" id="btnTambahBaris">+ Tambah Item Obat</button>

        <div style="margin-top: 20px;">
            <h4>Total Keseluruhan: <span id="tampilan-total">Rp 0</span></h4>
        </div>

        <button class="btn btn-primary" type="submit" name="simpan_transaksi" style="margin-top: 10px;">Simpan Transaksi</button>
    </form>
</div>

<?php 
mysqli_close($koneksi);
require_once "../includes/footer.php"; 
?>