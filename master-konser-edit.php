<?php 

// Silakan lihat komentar di file data-edit.php untuk penjelasan kode ini, karena struktur dan logikanya serupa.
include_once 'config/class-master.php';
$master = new MasterData();
$dataKonser = $master->getUpdateKonser($_GET['id']);
if(isset($_GET['status'])){
    if($_GET['status'] == 'failed'){
        echo "<script>alert('Gagal mengubah data konser. Silakan coba lagi.');</script>";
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
										<h3 class="card-title">Formulir Konser</h3>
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
                                    <form action="proses/proses-konser.php?aksi=updatekonser" method="POST">
									    <div class="card-body">
                                            <input type="hidden" name="id" value="<?php echo $dataKonser['id_konser']; ?>">
											<div class="mb-3">
												<label for="nama" class="form-label">Nama Konser</label>
                                                <input type="text" class="form-control" id="nm_konser" name="nm_konser" value="<?php echo $dataKonser['nm_konser']; ?>" required>
											</div>
                                             <div class="mb-3">
												<label for="artis" class="form-label">Artis</label>
                                                <input type="text" class="form-control" id="artis" name="artis" value="<?php echo $dataKonser['artis']; ?>" required>
											</div>
                                            <div class="mb-3">
												<label for="lokasi" class="form-label">Lokasi</label>
                                                <input type="text" class="form-control" id="lokasi" name="lokasi" value="<?php echo $dataKonser['lokasi']; ?>" required>
											</div>
                                            <div class="mb-3">
												<label for="tanggal" class="form-label">Tanggal</label>
                                                <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?php echo $dataKonser['tanggal']; ?>" required>
											</div>
                                        </div>
									    <div class="card-footer">
                                            <button type="button" class="btn btn-danger me-2 float-start" onclick="window.location.href='master-konser-list.php'">Batal</button>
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