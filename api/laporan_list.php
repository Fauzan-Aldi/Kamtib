<?php
session_start();

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

include_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['admin_user_id'])) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'Unauthorized'
    ]);
    exit;
}

$database = new Database();
$db = $database->connect();

$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : '';
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : '';

$sql = "SELECT * FROM laporan_razia WHERE 1=1";

if ($bulan) {
    $sql .= " AND MONTH(tanggal_razia) = :bulan";
}
if ($tahun) {
    $sql .= " AND YEAR(tanggal_razia) = :tahun";
}

$sql .= " ORDER BY tanggal_razia DESC, waktu_razia DESC";

$stmt = $db->prepare($sql);

if ($bulan) {
    $stmt->bindParam(':bulan', $bulan);
}
if ($tahun) {
    $stmt->bindParam(':tahun', $tahun);
}

$stmt->execute();
$laporan = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Attach images list
if (count($laporan) > 0) {
    $ids = array_map(function($r){ return (int)$r['id']; }, $laporan);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $fotoMap = [];
    $stmt2 = $db->prepare("SELECT laporan_id, filename FROM laporan_foto WHERE laporan_id IN ($placeholders)");
    $stmt2->execute($ids);
    $rows2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows2 as $rf) {
        $lid = (int)$rf['laporan_id'];
        if (!isset($fotoMap[$lid])) $fotoMap[$lid] = [];
        $fotoMap[$lid][] = $rf['filename'];
    }
    foreach ($laporan as &$r) {
        $lid = (int)$r['id'];
        $r['images'] = isset($fotoMap[$lid]) ? $fotoMap[$lid] : [];
    }
    unset($r);
}

echo json_encode([
    'success' => true,
    'data' => $laporan
]);
?>
