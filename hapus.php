<?php
require "koneksi.php";
$barang_id = $_GET['barang_id'];

$sql = "DELETE FROM barang WHERE barang_id = '$barang_id' ";
$query = mysqli_query($koneksi,$sql);

if ($query) {
    header('location:index.php?hapus=sukses');
} else {
    header('location:index.php?hapus=gagal');
}
?>