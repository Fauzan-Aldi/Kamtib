<?php
session_start();

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if (!isset($_SESSION['admin_user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

require_once __DIR__ . '/../config/database.php';

try {
    $database = new Database();
    $db = $database->connect();
    $db->exec("set names utf8mb4");

    $uploadDir = realpath(__DIR__ . '/../uploads');
    if ($uploadDir === false) {
        $uploadDir = __DIR__ . '/../uploads';
    }

    $stmt = $db->query("SELECT filename FROM laporan_foto");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $deletedFiles = 0;
    foreach ($rows as $r) {
        $fn = $r['filename'] ?? '';
        if ($fn !== '') {
            $path = $uploadDir . DIRECTORY_SEPARATOR . $fn;
            if (is_file($path)) {
                @unlink($path);
                $deletedFiles++;
            }
        }
    }

    $db->exec("TRUNCATE TABLE laporan_foto");

    echo json_encode([
        'success' => true,
        'message' => 'Data laporan_foto dibersihkan',
        'deleted_files' => $deletedFiles
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
