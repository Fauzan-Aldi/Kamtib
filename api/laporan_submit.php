<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

include_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $database = new Database();
    $db = $database->connect();
    
    // Handle file uploads
    $gambar = [];
    if (isset($_FILES['images'])) {
        $upload_dir = __DIR__ . '/../uploads/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $oversize = [];
        foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
            if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
                $size = isset($_FILES['images']['size'][$key]) ? (int)$_FILES['images']['size'][$key] : 0;
                if ($size > 10485760) {
                    $oversize[] = $_FILES['images']['name'][$key];
                    continue;
                }
                $file_name = time() . '_' . $key . '_' . $_FILES['images']['name'][$key];
                $file_path = $upload_dir . $file_name;
                
                if (move_uploaded_file($tmp_name, $file_path)) {
                    $gambar[] = $file_name;
                }
            }
        }
        if (count($oversize) > 0) {
            echo json_encode([
                'success' => false,
                'message' => 'Ada file melebihi 10MB: ' . implode(', ', $oversize)
            ]);
            exit;
        }
    }
    
    // Prepare SQL
    $sql = "INSERT INTO laporan_razia (
        email, rupam, nama, kamar, tanggal_razia, waktu_razia,
        tanggal_pemusnahan, metode_pemusnahan, hp_elektronik,
        senjata_tajam, plastik_kain, barang_bernilai, narkoba,
        jenis_razia, jumlah_wbp, hasil_sitaan, tindakan,
        penanggung_jawab, evaluasi, gambar_1, gambar_2,
        gambar_3, gambar_4, gambar_5
    ) VALUES (
        :email, :rupam, :nama, :kamar, :tanggal_razia, :waktu_razia,
        :tanggal_pemusnahan, :metode_pemusnahan, :hp_elektronik,
        :senjata_tajam, :plastik_kain, :barang_bernilai, :narkoba,
        :jenis_razia, :jumlah_wbp, :hasil_sitaan, :tindakan,
        :penanggung_jawab, :evaluasi, :gambar_1, :gambar_2,
        :gambar_3, :gambar_4, :gambar_5
    )";
    
    $stmt = $db->prepare($sql);
    
    // Bind parameters
    $stmt->bindParam(':email', $_POST['email']);
    $stmt->bindParam(':rupam', $_POST['rupam']);
    $stmt->bindParam(':nama', $_POST['nama']);
    $stmt->bindParam(':kamar', $_POST['kamar']);
    $stmt->bindParam(':tanggal_razia', $_POST['tanggalRazia']);
    $stmt->bindParam(':waktu_razia', $_POST['waktuRazia']);
    $stmt->bindParam(':tanggal_pemusnahan', $_POST['tanggalPemusnahan']);
    $stmt->bindValue(':metode_pemusnahan', $_POST['metodePemusnahan'] ?? null);
    $stmt->bindParam(':hp_elektronik', $_POST['hpElektronik']);
    $stmt->bindParam(':senjata_tajam', $_POST['senjataTajam']);
    $stmt->bindParam(':plastik_kain', $_POST['plastikKain']);
    $stmt->bindParam(':barang_bernilai', $_POST['barangBernilai']);
    $stmt->bindParam(':narkoba', $_POST['narkoba']);
    $stmt->bindParam(':jenis_razia', $_POST['jenisRazia']);
    $stmt->bindParam(':jumlah_wbp', $_POST['jumlahWBP']);
    $stmt->bindParam(':hasil_sitaan', $_POST['hasilSitaan']);
    $stmt->bindParam(':tindakan', $_POST['tindakan']);
    $stmt->bindParam(':penanggung_jawab', $_POST['penanggungJawab']);
    $stmt->bindParam(':evaluasi', $_POST['evaluasi']);
    
    // Bind images
    for ($i = 0; $i < 5; $i++) {
        $param = ':gambar_' . ($i + 1);
        $value = isset($gambar[$i]) ? $gambar[$i] : null;
        $stmt->bindValue($param, $value);
    }
    
    if ($stmt->execute()) {
        $laporanId = $db->lastInsertId();
        $db->exec("CREATE TABLE IF NOT EXISTS laporan_foto (
            id INT AUTO_INCREMENT PRIMARY KEY,
            laporan_id INT NOT NULL,
            filename VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_laporan (laporan_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        if (count($gambar) > 0) {
            $ins = $db->prepare("INSERT INTO laporan_foto (laporan_id, filename) VALUES (?, ?)");
            foreach ($gambar as $fn) {
                $ins->execute([$laporanId, $fn]);
            }
        }
        echo json_encode([
            'success' => true,
            'message' => 'Laporan berhasil disimpan',
            'id' => $laporanId
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Gagal menyimpan laporan'
        ]);
    }
}
?>

