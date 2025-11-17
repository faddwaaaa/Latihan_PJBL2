<?php
require "koneksi.php";
$barang_id = $_POST['barang_id'];
$supplier_id = $_POST['supplier_id'];
$kategori_id = $_POST['kategori_id'];

$nama_barang = $_POST['nama_barang'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];

$sql = "UPDATE barang SET
        supplier_id = '$supplier_id',
        kategori_id = '$kategori_id',
        nama_barang = '$nama_barang',
        harga = '$harga',
        stok = '$stok' WHERE barang_id = '$barang_id' ";

$query = mysqli_query($koneksi, $sql);

if ($query) {
    header('location:index.php?edit=sukses');
} else {
    header('location:index.php?edit=gagal');
}
?>