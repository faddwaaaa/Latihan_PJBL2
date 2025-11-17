<?php
require "koneksi.php";
$supplier_id = $_POST['supplier_id'];
$kategori_id = $_POST['kategori_id'];

$nama_barang = $_POST['nama_barang'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];

$sql = "INSERT INTO barang (supplier_id, kategori_id, nama_barang, harga, stok)
        VALUES
        ('$supplier_id','$kategori_id','$nama_barang','$harga','$stok')";

$query = mysqli_query($koneksi, $sql);

if ($query) {
    header('location:index.php?tambah=sukses');
} else {
    header('location:index.php?tambah=gagal');
}
?>