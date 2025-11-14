<?php

// Memasukkan file konfigurasi database
include_once 'db-config.php';

class MasterData extends Database {

    // Method untuk mendapatkan daftar konser
    public function getKonser(){
        $query = "SELECT * FROM tb_konser";
        $result = $this->conn->query($query);
        $konser = [];
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $konser[] = [
                    'id_konser' => $row['id_konser'],
                    'nm_konser' => $row['nm_konser'],
                    'artis' => $row['artis'],
                    'lokasi' => $row['lokasi'],
                    'tanggal' => $row['tanggal']
                ];
            }
        }
        return $konser;
    }
    // Method untuk mendapatkan daftar pelanggan

    public function getPelanggan(){
        $query = "SELECT * FROM tb_pelanggan";
        $result = $this->conn->query($query);
        $data = [];
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $data[] = [
                    'id_pelanggan' => $row['id_pelanggan'],
                    'nm_pelanggan' => $row['nm_pelanggan'],
                    'telp' => $row['telp'],
                    'email' => $row['email']
                ];
            }
        }
        return $data;
    }

    // Method untuk mendapatkan daftar konser
    

    // Method untuk mendapatkan daftar status pesanan menggunakan array statis
    

    // Method untuk input data program studi
    public function inputPelanggan($data){
        $namaPelanggan = $data['nm_pelanggan'];
        $telp = $data['telp'];
        $email = $data['email'];
        $query = "INSERT INTO tb_pelanggan (nm_pelanggan, telp, email) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        if(!$stmt){
            return false;
        }
        $stmt->bind_param("sss", $namaPelanggan, $telp, $email);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Method untuk mendapatkan data program studi berdasarkan kode
    public function getUpdatePelanggan($id){
        $query = "SELECT * FROM tb_pelanggan WHERE id_pelanggan = ?";
        $stmt = $this->conn->prepare($query);
        if(!$stmt){
            return false;
        }
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $pelanggan = null;
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();
            $pelanggan = [
                'id_pelanggan' => $row['id_pelanggan'], 
                'nm_pelanggan' => $row['nm_pelanggan'],
                'telp' => $row['telp'],
                'email' => $row['email']
            ];
        }
        $stmt->close();
        return $pelanggan;
    }

    // Method untuk mengedit data program studi
   public function updatePelanggan($data){
    $id = $data['id_pelanggan'];
    $namaPelanggan = $data['nm_pelanggan'];
    $telp = $data['telp'];
    $email = $data['email'];

    $query = "UPDATE tb_pelanggan SET nm_pelanggan = ?, telp = ?, email = ? WHERE id_pelanggan = ?";
    $stmt = $this->conn->prepare($query);
    if(!$stmt){
        return false;
    }
    $stmt->bind_param("sssi", $namaPelanggan, $telp, $email, $id);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
}


    // Method untuk menghapus data program studi
    public function deletePelanggan($id){
        $query = "DELETE FROM tb_pelanggan WHERE id_pelanggan = ?";
        $stmt = $this->conn->prepare($query);
        if(!$stmt){
            return false;
        }
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Method untuk input data konser
   public function inputKonser($data){
    $namaKonser = $data['nm_konser'];
    $artis = $data['artis'];
    $lokasi = $data['lokasi'];
    $tanggal = $data['tanggal'];

    $query = "INSERT INTO tb_konser (nm_konser, artis, lokasi, tanggal) VALUES (?, ?, ?, ?)";
    $stmt = $this->conn->prepare($query);
    if(!$stmt){
        return false;
    }
    $stmt->bind_param("ssss", $namaKonser, $artis, $lokasi, $tanggal);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
}

    // Method untuk mendapatkan data konser berdasarkan id
    public function getUpdateKonser($id){
        $query = "SELECT * FROM tb_konser WHERE id_konser = ?";
        $stmt = $this->conn->prepare($query);
        if(!$stmt){
            return false;
        }
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $konser = null;
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();
            $konser= [
                'id_konser' => $row['id_konser'],
                'nm_konser' => $row['nm_konser'],
                'artis' => $row['artis'],
                'lokasi' => $row['lokasi'],
                'tanggal' => $row['tanggal']
            ];
        }
        $stmt->close();
        return $konser;
    }

        // Method untuk mengedit data konser
    public function updateKonser($data){
        $idKonser   = $data['id'];
        $namaKonser = $data['nm_konser'];
        $artis      = $data['artis'];
        $lokasi     = $data['lokasi'];
        $tanggal    = $data['tanggal'];

        $query = "UPDATE tb_konser SET nm_konser = ?, artis = ?, lokasi = ?, tanggal = ? WHERE id_konser = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssssi", $namaKonser, $artis, $lokasi, $tanggal, $idKonser);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Method untuk menghapus data konser
    public function deleteKonser($id){
        $query = "DELETE FROM tb_konser WHERE id_konser = ?";
        $stmt = $this->conn->prepare($query);
        if(!$stmt){
            return false;
        }
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

} // <--- ini satu-satunya penutup class

?>



