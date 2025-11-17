<?php
require "koneksi.php";
$barang_id = $_GET['barang_id'];
$sql = "SELECT * FROM barang WHERE barang_id = '$barang_id' ";
$query = mysqli_query($koneksi,$sql);

$kategori = "SELECT * FROM kategori";
$supplier = "SELECT * FROM supplier";
$qkategori = mysqli_query($koneksi, $kategori);
$qsupplier = mysqli_query($koneksi, $supplier);

while($barang = mysqli_fetch_assoc($query)) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Barang</title>
</head>
<body>
    <form action="proses_edit.php" method="POST">
        <input type="hidden" name="barang_id" value="<?= $barang['barang_id'] ?>">
        <label>Nama Barang :</label><br>
        <input type="text" name="nama_barang" value="<?= $barang['nama_barang'] ?>"><br>

        <label>Nama Supplier :</label><br>
        <select name="supplier_id">
            <?php while($s = mysqli_fetch_assoc($qsupplier)) { ?>
                <option value="<?= $s['supplier_id'] ?>"
                <?= $barang['supplier_id'] == $s['supplier_id'] ? 'selected' : ''?>>
                <?= $s['nama_supplier'] ?></option>
            <?php } ?>
        </select><br>

        <label>Nama Kategori :</label><br>
        <select name="kategori_id">
            <?php while($k = mysqli_fetch_assoc($qkategori)) { ?>
                <option value="<?= $k['kategori_id'] ?>"
                <?= $barang['kategori_id'] == $k['kategori_id'] ? 'selected' : '' ?>>
                <?= $k['nama_kategori'] ?></option>
            <?php } ?>
        </select><br>

        <label>Harga :</label><br>
        <input type="number" name="harga" value="<?= $barang['harga'] ?>"><br>

        <label>Stok :</label><br>
        <input type="number" name="stok" value="<?= $barang['stok'] ?>"><br>

        <br>
        <input type="submit" value="Edit">
    </form>
</body>
</html>
<?php } ?>