<?php
require "koneksi.php";

$kategori = "SELECT * FROM kategori";
$supplier = "SELECT * FROM supplier";

$qkategori = mysqli_query($koneksi, $kategori);
$qsupplier = mysqli_query($koneksi, $supplier);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Barang</title>
</head>
<body>
    <form action="proses_tambah.php" method="POST">
        <label>Nama Barang :</label><br>
        <input type="text" name="nama_barang"><br>

        <label>Nama Supplier :</label><br>
        <select name="supplier_id">
            <?php while($s = mysqli_fetch_assoc($qsupplier)) { ?>
                <option value="<?= $s['supplier_id'] ?>"><?= $s['nama_supplier'] ?></option>
            <?php } ?>
        </select><br>

        <label>Nama Kategori :</label><br>
        <select name="kategori_id">
            <?php while($k = mysqli_fetch_assoc($qkategori)) { ?>
                <option value="<?= $k['kategori_id'] ?>"><?= $k['nama_kategori'] ?></option>
            <?php } ?>
        </select><br>

        <label>Harga :</label><br>
        <input type="number" name="harga"><br>

        <label>Stok :</label><br>
        <input type="number" name="stok"><br>

        <br>
        <input type="submit" value="Tambah">
    </form>
</body>
</html>