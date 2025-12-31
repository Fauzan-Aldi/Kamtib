<?php
session_start();

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: DELETE, POST');

include_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['admin_user_id'])) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'Unauthorized'
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $database = new Database();
    $db = $database->connect();
    
    $id = isset($_POST['id']) ? $_POST['id'] : (isset($_GET['id']) ? $_GET['id'] : null);
    
    if ($id) {
        // Get legacy image files on laporan_razia
        $stmt = $db->prepare("SELECT gambar_1, gambar_2, gambar_3, gambar_4, gambar_5 FROM laporan_razia WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Get additional image files from laporan_foto
        $stmtF = $db->prepare("SELECT filename FROM laporan_foto WHERE laporan_id = ?");
        $stmtF->execute([$id]);
        $fotoRows = $stmtF->fetchAll(PDO::FETCH_ASSOC);
        
        // Delete files from uploads directory
        if ($row) {
            for ($i = 1; $i <= 5; $i++) {
                $gambar = $row['gambar_' . $i];
                $filePath = __DIR__ . '/../uploads/' . $gambar;
                if ($gambar && file_exists($filePath)) {
                    @unlink($filePath);
                }
            }
        }
        if ($fotoRows) {
            foreach ($fotoRows as $fr) {
                $fn = $fr['filename'];
                $filePath = __DIR__ . '/../uploads/' . $fn;
                if ($fn && file_exists($filePath)) {
                    @unlink($filePath);
                }
            }
        }
        
        // Delete child rows from laporan_foto
        $stmtDelChild = $db->prepare("DELETE FROM laporan_foto WHERE laporan_id = ?");
        $stmtDelChild->execute([$id]);
        
        // Delete main report
        $sql = "DELETE FROM laporan_razia WHERE id = ?";
        $stmt = $db->prepare($sql);
        
        if ($stmt->execute([$id])) {
            echo json_encode([
                'success' => true,
                'message' => 'Laporan dan foto terkait berhasil dihapus'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Gagal menghapus laporan'
            ]);
        }
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'ID tidak ditemukan'
        ]);
    }
}
?>

