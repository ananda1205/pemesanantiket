<?php

// Memasukkan file class-master.php untuk mengakses class MasterData
include '../config/class-master.php';
// Membuat objek dari class MasterData
$master = new MasterData();
// Mengecek aksi yang dilakukan berdasarkan parameter GET 'aksi'
if($_GET['aksi'] == 'inputkonser'){
    // Mengambil data konser dari form input menggunakan metode POST dan menyimpannya dalam array
    $dataKonser = [
        'nm_konser' => $_POST['nm_konser'],
        'artis' => $_POST['artis'],
        'lokasi' => $_POST['lokasi'],
        'tanggal' => $_POST['tanggal']
    ];
    // Memanggil method input konser untuk memasukkan data konser dengan parameter array $dataKonser
    $input = $master->inputKonser($dataKonser);
    if($input){
        header("Location: ../master-konser-list.php?status=inputsuccess");
    } else {
        header("Location: ../master-konser-input.php?status=failed");
    }
} elseif($_GET['aksi'] == 'updatekonser'){
    // Mengambil data konser dari form edit menggunakan metode POST dan menyimpannya dalam array
    $dataKonser = [
        'id' => $_POST['id'],
        'nm_konser' => $_POST['nm_konser'],
        'artis' => $_POST['artis'],
        'lokasi' => $_POST['lokasi'],
        'tanggal' => $_POST['tanggal']
    ];
    // Memanggil method updateKonser untuk mengupdate data konser dengan parameter array $dataKonser
    $update = $master->updateKonser($dataKonser);
    if($update){
        header("Location: ../master-konser-list.php?status=editsuccess");
    } else {
        header("Location: ../master-konser-edit.php?id=".$dataKonser['id_konser']."&status=failed");
    }
} elseif($_GET['aksi'] == 'deletekonser'){
    // Mengambil id konser dari parameter GET
    $id = $_GET['id'];
    // Memanggil method deleteKonser untuk menghapus data konser berdasarkan id
    $delete = $master->deleteKonser($id);
    if($delete){
        header("Location: ../master-konser-list.php?status=deletesuccess");
    } else {
        header("Location: ../master-konser-list.php?status=deletefailed");
    }
}

?>