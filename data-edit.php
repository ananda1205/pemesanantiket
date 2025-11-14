<?php 

include_once 'config/class-master.php';
include_once 'config/class-pesanan.php';

$master = new MasterData();
$pesanan = new Pesanan();
// Mengambil daftar program studi, konser, dan status pesanan
$listPelanggan = $master->getPelanggan();
// Mengambil daftar konser
$listKonser = $master->getKonser();

// Mengambil data pesanan yang akan diedit berdasarkan id dari parameter GET
$dataPesanan = $pesanan->getUpdatePesanan($_GET['id']);
if(isset($_GET['status'])){
    if($_GET['status'] == 'failed'){
        echo "<script>alert('Gagal mengubah data pesanan. Silakan coba lagi.');</script>";
    }
}
?>
<!doctype html>
<html lang="en">

	<head>
              <link rel="stylesheet" href="custom.css" />

		<?php include 'template/navbar.php'; ?>
	</head>

	<body class="layout-fixed fixed-header fixed-footer sidebar-expand-lg sidebar-open bg-body-tertiary">

		<div class="app-wrapper">

		

			<main class="app-main">


				<div class="app-content">
					<div class="container-fluid">
						<div class="row">
							<div class="col-12">
								<div class="card">
									<div class="card-header">
										<h3 class="card-title">Edit Data Pesanan</h3>
										<div class="card-tools">
											<button type="button" class="btn btn-tool" data-lte-toggle="card-collapse" title="Collapse">
												<i data-lte-icon="expand" class="bi bi-plus-lg"></i>
												<i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
											</button>
											<button type="button" class="btn btn-tool" data-lte-toggle="card-remove" title="Remove">
												<i class="bi bi-x-lg"></i>
											</button>
										</div>
									</div>
                                    <form action="proses/proses-edit.php" method="POST">
	<div class="card-body">

	<input type="hidden" name="id_pesanan" value="<?= $dataPesanan['id_pesanan']; ?>">


        <!-- Nama Pelanggan -->
       <!-- Nama Pelanggan -->
<div class="mb-3">
    <label for="id_pelanggan" class="form-label">Nama Pelanggan</label>
    <select class="form-select" id="id_pelanggan" name="id_pelanggan" required>
        <?php 
        foreach ($listPelanggan as $pelanggan){
            $selected = ($pelanggan['id_pelanggan'] == $dataPesanan['id_pelanggan']) ? "selected" : "";
            echo '<option value="'.$pelanggan['id_pelanggan'].'" '.$selected.'>'.$pelanggan['nm_pelanggan'].'</option>';
        }
        ?>
    </select>
</div>

<!-- Nama Konser -->
<div class="mb-3">
    <label for="id_konser" class="form-label">Nama Konser</label>
    <select class="form-select" id="id_konser" name="id_konser" required>
        <?php 
        foreach ($listKonser as $konser){
            $selected = ($konser['id_konser'] == $dataPesanan['id_konser']) ? "selected" : "";
            echo '<option value="'.$konser['id_konser'].'" '.$selected.'>'.$konser['nm_konser'].'</option>';
        }
        ?>
    </select>
</div>

<!-- Jumlah Tiket -->
<div class="mb-3">
    <label for="qty_tiket" class="form-label">Jumlah Tiket</label>
    <input type="number" class="form-control" id="qty_tiket" name="qty_tiket" 
           value="<?= $dataPesanan['qty_tiket']; ?>" required>
</div>

									    <div class="card-footer">
                                            <button type="button" class="btn btn-danger me-2 float-start" onclick="window.location.href='data-list.php'">Batal</button>
                                            <button type="submit" class="btn btn-warning float-end">Update Data</button>
                                        </div>
                                    </form>
								</div>
							</div>
						</div>
					</div>
				</div>

			</main>


		</div>
		

	    </body>
</html>