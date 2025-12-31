<?php
session_start();

if (!isset($_SESSION['admin_user_id'])) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    http_response_code(400);
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'ID laporan tidak valid']);
    exit;
}

require_once __DIR__ . '/../config/database.php';
$database = new Database();
$db = $database->connect();

$stmt = $db->prepare("SELECT gambar_1, gambar_2, gambar_3, gambar_4, gambar_5, tanggal_razia, rupam, kamar FROM laporan_razia WHERE id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    http_response_code(404);
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Laporan tidak ditemukan']);
    exit;
}

$images = [];
$fileSet = [];
// Prefer images from laporan_foto first
$stmtF = $db->prepare("SELECT filename FROM laporan_foto WHERE laporan_id = ?");
$stmtF->execute([$id]);
$rowsF = $stmtF->fetchAll(PDO::FETCH_ASSOC);
foreach ($rowsF as $rf) {
    $filename = $rf['filename'];
    $path = __DIR__ . '/../uploads/' . $filename;
    if ($filename && is_file($path) && !isset($fileSet[$filename])) {
        $images[] = ['path' => $path, 'name' => $filename];
        $fileSet[$filename] = true;
    }
}
// Fallback to legacy columns without duplicating entries
for ($i = 1; $i <= 5; $i++) {
    $filename = $row['gambar_' . $i] ?? null;
    if ($filename && !isset($fileSet[$filename])) {
        $path = __DIR__ . '/../uploads/' . $filename;
        if (is_file($path)) {
            $images[] = ['path' => $path, 'name' => $filename];
            $fileSet[$filename] = true;
        }
    }
}

if (count($images) === 0) {
    http_response_code(404);
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Tidak ada foto untuk laporan ini']);
    exit;
}

if (!class_exists('ZipArchive')) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Ekstensi ZipArchive tidak tersedia di server']);
    exit;
}

$tanggal = isset($row['tanggal_razia']) ? $row['tanggal_razia'] : '';
$rupam = isset($row['rupam']) ? preg_replace('/[^A-Za-z0-9 _-]/', '', $row['rupam']) : 'RUPAM';
$kamar = isset($row['kamar']) ? preg_replace('/[^A-Za-z0-9 _()-]/', '', $row['kamar']) : 'Kamar';
$label = ($tanggal ? $tanggal : 'laporan') . '_' . $rupam . '_' . $kamar;
$label = preg_replace('/\s+/', '_', $label);

$tmpDir = sys_get_temp_dir();
$zipPath = tempnam($tmpDir, 'rz_');
// Rename to .zip for clarity
$zipFile = $zipPath . '.zip';
@unlink($zipPath);

$zip = new ZipArchive();
if ($zip->open($zipFile, ZipArchive::CREATE) !== TRUE) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Gagal membuat arsip ZIP']);
    exit;
}

foreach ($images as $idx => $img) {
    $ext = pathinfo($img['name'], PATHINFO_EXTENSION);
    $displayName = sprintf('foto_%02d.%s', $idx + 1, $ext ?: 'jpg');
    $zip->addFile($img['path'], $displayName);
}
$zip->close();

header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="foto_laporan_' . $label . '.zip"');
header('Content-Length: ' . filesize($zipFile));
header('Cache-Control: no-cache, must-revalidate');
header('Pragma: public');

readfile($zipFile);
@unlink($zipFile);
exit;
?>
