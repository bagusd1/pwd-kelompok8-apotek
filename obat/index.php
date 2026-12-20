<?php
session_start();
require_once "../config/koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Obat</title>
</head>
<body>
    <h1>Data Obat</h1>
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
            <td>1</td>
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