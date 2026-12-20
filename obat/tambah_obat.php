<?php
require_once '../config/cek_login.php';
require_once '../config/koneksi.php';

$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Obat</title>
</head>
<body>
    <h1>Tambah Data Obat</h1>
    <a href="tambah_obat.php">
        <button type="button">Tambah Data</button>
    </a>

    <?php if ($status === "sukses") { ?>
        <p>Obat berhasil ditambahkan.</p>
    <?php } elseif ($status === "gagal") { ?>
        <p>Obat gagal ditambahkan.</p>
    <?php } ?>

    <table>
        <thead>
            <tr>
                <th>No Obat</th>
                <th>Kode Obat</th>
                <th>Nama Obat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="4">Belum ada data</td>
            </tr>
        </tbody>
    </table>
</body>
</html>