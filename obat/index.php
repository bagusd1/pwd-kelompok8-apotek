<?php
$status = isset($_GET["status"]) ? $_GET["status"] : "";
$cari   = isset($_GET["cari"]) ? trim($_GET["cari"]) : "";

$no = 1;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Obat</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #1f3864; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        label.pilihan { display: inline; font-weight: normal; margin-right: 16px; }
        input[type="text"], select, textarea { width: 320px; padding: 6px; }
        button { margin-top: 16px; padding: 8px 20px; }
        .sukses { background: #e6f4ea; border-left: 5px solid #2e7d32; padding: 10px; width: 320px; }
        .gagal { background: #fdecea; border-left: 5px solid #c0392b; padding: 10px; width: 320px; }
        table { border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #ccc; padding: 8px 12px; }
    </style>
</head>
<body>
    <h1>Data Obat</h1>

    <?php if ($status === "sukses") { ?>
        <p class="sukses">Data obat berhasil disimpan.</p>
    <?php } elseif ($status === "edit_sukses") { ?>
        <p class="sukses">Data obat berhasil diperbarui.</p>
    <?php } elseif ($status === "hapus_sukses") { ?>
        <p class="sukses">Data obat berhasil dihapus.</p>
    <?php } elseif ($status === "hapus_gagal") { ?>
        <p class="gagal">Data obat gagal dihapus karena sudah dipakai di transaksi.</p>
    <?php } ?>

    <a href="tambah_obat.php">+ Tambah Obat</a>

    <form action="index.php" method="get" style="margin-top: 12px;">
        <input type="text" name="cari" value="<?php echo htmlspecialchars($cari); ?>" placeholder="Cari nama obat">
        <button type="submit">Cari</button>
        <a href="index.php">Reset</a>
    </form>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Obat</th>
            <th>Satuan</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        <tr>
            <td><?php echo $no++; ?></td>
            <td>Contoh Obat</td>
            <td>Strip</td>
            <td>Rp 10.000</td>
            <td>20</td>
            <td>
                <a href="edit_obat.php?id=1">Edit</a> |
                <a href="hapus_obat.php?id=1" onclick="return confirm('Yakin ingin menghapus data obat ini?')">Hapus</a>
            </td>
        </tr>
    </table>
</body>
</html>