<?php

// Memasukkan file class-pesanan.php untuk mengakses class pesanan
include_once '../config/class-pesanan.php';
// Membuat objek dari class Pesanan
$pesanan = new Pesanan();
// Mengambil id pesanan dari parameter GET
$id = $_GET['id'];
// Memanggil method deletePesanan untuk menghapus data pesanan berdasarkan id
$delete = $pesanan->deletePesanan($id);
// Mengecek apakah proses delete berhasil atau tidak - true/false
if($delete){
    // Jika berhasil, redirect ke halaman data-list.php dengan status deletesuccess
    header("Location: ../data-list.php?status=deletesuccess");
} else {
    // Jika gagal, redirect ke halaman data-list.php dengan status deletefailed
    header("Location: ../data-list.php?status=deletefailed");
}

?>