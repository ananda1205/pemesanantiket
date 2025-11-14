<?php

// Memasukkan file class-pesanan.php untuk mengakses class pesanan
include_once '../config/class-pesanan.php';
// Membuat objek dari class Pesanan
$pesanan = new Pesanan();
// Mengambil data pesanan dari form edit menggunakan metode POST dan menyimpannya dalam array
$dataPesanan = [
    'id_pesanan' => $_POST['id_pesanan'], 
    'id_pelanggan' => $_POST['id_pelanggan'],
    'id_konser' => $_POST['id_konser'],
    'qty_tiket' => $_POST['qty_tiket']
];
// Memanggil method editPesanan untuk mengupdate data pesanan dengan parameter array $dataPesanan
$edit = $pesanan->editPesanan($dataPesanan);
// Mengecek apakah proses edit berhasil atau tidak - true/false
if($edit){
    // Jika berhasil, redirect ke halaman data-list.php dengan status editsuccess
    header("Location: ../data-list.php?status=editsuccess");
} else {
    // Jika gagal, redirect ke halaman data-edit.php dengan status failed dan membawa id pesanan
    header("Location: ../data-edit.php?id=".$dataPesanan['id']."&status=failed");
}

?>