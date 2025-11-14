<?php 

// Silakan lihat komentar di file data-edit.php untuk penjelasan kode ini, karena struktur dan logikanya serupa.
include_once 'config/class-master.php';
$master = new MasterData();
$dataPelanggan = $master->getUpdatePelanggan($_GET['id']);
if(isset($_GET['status'])){
    if($_GET['status'] == 'failed'){
        echo "<script>alert('Gagal mengubah data program studi. Silakan coba lagi.');</script>";
    }
}

?>
<!doctype html>
<html lang="en">
	<head>
		<?php include 'template/navbar.php'; ?>
         <link rel="stylesheet" href="custom.css">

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
										<h3 class="card-title">Formulir Data Pelanggan</h3>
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
                                    <form action="proses/proses-pelanggan.php?aksi=updatepelanggan" method="POST">
										    <input type="hidden" name="id_pelanggan" value="<?php echo $dataPelanggan['id_pelanggan']; ?>">

									    <div class="card-body">
                                            <div class="mb-3">
                                                <label for="nama" class="form-label">Nama Pelanggan</label>
                                                <input type="text" class="form-control" id="nm_pelanggan" name="nm_pelanggan" placeholder="Masukkan Nama Pelanggan" value="<?php echo $dataPelanggan['nm_pelanggan']; ?>" required >
                                            </div>
											<div class="mb-3">
												<label for="telp" class="form-label">Nomor Telp</label>
												<input type="text" class="form-control" id="telp" name="telp" placeholder="Masukkan Nomor Telp" value="<?php echo $dataPelanggan['telp']; ?>" required>
											</div>
											<div class="mb-3">
												<label for="email" class="form-label">Email</label>
												<input type="email" class="form-control" id="email" name="email" placeholder="Masukkan Email Pelanggan" value="<?php echo $dataPelanggan['email']; ?>" required>
											</div>
                                        </div>
									    <div class="card-footer">
                                            <button type="button" class="btn btn-danger me-2 float-start" onclick="window.location.href='master-pelanggan-list.php'">Batal</button>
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