<?php
require "koneksi.php";
$sql = "SELECT barang.*, supplier.nama_supplier, kategori.nama_kategori
        FROM barang
        JOIN supplier ON supplier.supplier_id = barang.supplier_id
        JOIN kategori ON kategori.kategori_id = barang.kategori_id";
$query = mysqli_query($koneksi, $sql);
$no = 1
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang</title>
</head>
<body>
    <h2>Data Barang IndoApril</h2>
    <button><a href="tambah.php">Tambah Data</a></button>
    <table border="1">
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Nama Supplier</th>
            <th>Harga</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        <?php while($barang = mysqli_fetch_assoc($query)) { ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $barang['nama_barang'] ?></td>
            <td><?= $barang['nama_supplier'] ?></td>
            <td><?= $barang['nama_kategori'] ?></td>
            <td><?= $barang['harga'] ?></td>
            <td><?= $barang['stok'] ?></td>
            <td>
                <a href="edit.php?barang_id=<?= $barang['barang_id'] ?>">Edit</a> | 
                <a href="hapus.php?barang_id=<?= $barang['barang_id'] ?>">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>