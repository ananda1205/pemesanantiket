<?php

// Memasukkan file class-pesanan.php untuk mengakses class pesanan
include '../config/class-pesanan.php';
// Membuat objek dari class pesanan
$pesanan = new Pesanan();
// Mengambil data pesanan dari form input menggunakan metode POST dan menyimpannya dalam array
$dataPesanan = [
    'id_pelanggan' => $_POST['id_pelanggan'],
    'id_konser' => $_POST['id_konser'],
    'qty_tiket' => $_POST['qty_tiket']
];
// Memanggil method inputPesanan untuk memasukkan data pesanan dengan parameter array $dataPesanan
$input = $pesanan->inputPesanan($dataPesanan);
// Mengecek apakah proses input berhasil atau tidak - true/false
if($input){
    // Jika berhasil, redirect ke halaman data-list.php dengan status inputsuccess
    header("Location: ../data-list.php?status=inputsuccess");
} else {
    // Jika gagal, redirect ke halaman data-input.php dengan status failed
    header("Location: ../data-input.php?status=failed");
}

?>