<?php

// Silakan lihat komentar di file data-list.php untuk penjelasan kode ini, karena struktur dan logikanya serupa.
include_once 'config/class-master.php';
$master = new MasterData();
if(isset($_GET['status'])){
	if($_GET['status'] == 'inputsuccess'){
		echo "<script>alert('Data konser berhasil ditambahkan.');</script>";
	} else if($_GET['status'] == 'editsuccess'){
		echo "<script>alert('Data konser berhasil diubah.');</script>";
	} else if($_GET['status'] == 'deletesuccess'){
		echo "<script>alert('Data konser berhasil dihapus.');</script>";
	} else if($_GET['status'] == 'deletefailed'){
		echo "<script>alert('Gagal menghapus data konser. Silakan coba lagi.');</script>";
	}
}
$dataKonser = $master->getKonser();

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
										<h3 class="card-title">Daftar Konser</h3>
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
									<div class="card-body p-0 table-responsive">
										<table class="table table-striped" role="table">
											<thead>
												<tr>
													<th>No</th>
													<th>Nama Konser</th>
                                                    <th>Artis</th>
                                                    <th>Lokasi</th>
                                                    <th>Tanggal</th>
													<th class="text-center">Aksi</th>
												</tr>
											</thead>
											<tbody>
												<?php
													if(count($dataKonser) == 0){
													    echo '<tr class="align-middle">
															<td colspan="3" class="text-center">Tidak ada data konser.</td>
														</tr>';
													} else {
														foreach ($dataKonser as $index => $konser){
															echo '<tr class="align-middle">
																<td>'.($index + 1).'</td>
																<td>'.$konser['nm_konser'].'</td>
																<td>'.$konser['artis'].'</td>
																<td>'.$konser['lokasi'].'</td>
																<td>'.$konser['tanggal'].'</td>
																<td class="text-center">
																	<button type="button" class="btn btn-sm btn-warning me-1" onclick="window.location.href=\'master-konser-edit.php?id='.$konser['id_konser'].'\'"><i class="bi bi-pencil-fill"></i> Edit</button>
																	<button type="button" class="btn btn-sm btn-danger" onclick="if(confirm(\'Yakin ingin menghapus data program studi ini?\')){window.location.href=\'proses/proses-konser.php?aksi=deletekonser&id='.$konser['id_konser'].'\'}"><i class="bi bi-trash-fill"></i> Hapus</button>
																</td>
															</tr>';
														}
													}
												?>
											</tbody>
										</table>
									</div>
									<div class="card-footer">
										<button type="button" class="btn btn-primary" onclick="window.location.href='master-konser-input.php'"><i class="bi bi-plus-lg"></i> Tambah Konser</button>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

			</main>


		</div>
		

	</body>
</html>