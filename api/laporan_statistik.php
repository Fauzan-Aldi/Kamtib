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
$bulan = is_numeric($bulan) ? (int) $bulan : 0;
$tahun = is_numeric($tahun) ? (int) $tahun : 0;

// Total laporan
$sql = "SELECT COUNT(*) as total FROM laporan_razia WHERE 1=1";
if ($bulan) $sql .= " AND MONTH(tanggal_razia) = " . $bulan;
if ($tahun) $sql .= " AND YEAR(tanggal_razia) = " . $tahun;
$stmt = $db->query($sql);
$total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Razia Rutin
$sql = "SELECT COUNT(*) as total FROM laporan_razia WHERE jenis_razia = 'RUTIN'";
if ($bulan) $sql .= " AND MONTH(tanggal_razia) = " . $bulan;
if ($tahun) $sql .= " AND YEAR(tanggal_razia) = " . $tahun;
$stmt = $db->query($sql);
$rutin = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Razia Insidentil
$sql = "SELECT COUNT(*) as total FROM laporan_razia WHERE jenis_razia = 'INSIDENTIL'";
if ($bulan) $sql .= " AND MONTH(tanggal_razia) = " . $bulan;
if ($tahun) $sql .= " AND YEAR(tanggal_razia) = " . $tahun;
$stmt = $db->query($sql);
$insidentil = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Razia Gabungan
$sql = "SELECT COUNT(*) as total FROM laporan_razia WHERE jenis_razia = 'GABUNGAN'";
if ($bulan) $sql .= " AND MONTH(tanggal_razia) = " . $bulan;
if ($tahun) $sql .= " AND YEAR(tanggal_razia) = " . $tahun;
$stmt = $db->query($sql);
$gabungan = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Total WBP
$sql = "SELECT SUM(jumlah_wbp) as total FROM laporan_razia WHERE 1=1";
if ($bulan) $sql .= " AND MONTH(tanggal_razia) = " . $bulan;
if ($tahun) $sql .= " AND YEAR(tanggal_razia) = " . $tahun;
$stmt = $db->query($sql);
$totalWBP = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Rekapitulasi bulanan
$sql = "SELECT 
    MONTH(tanggal_razia) as bulan,
    YEAR(tanggal_razia) as tahun,
    COUNT(*) as total_razia,
    SUM(CASE WHEN jenis_razia = 'RUTIN' THEN 1 ELSE 0 END) as rutin,
    SUM(CASE WHEN jenis_razia = 'INSIDENTIL' THEN 1 ELSE 0 END) as insidentil,
    SUM(jumlah_wbp) as total_wbp
FROM laporan_razia
WHERE 1=1";
if ($bulan) $sql .= " AND MONTH(tanggal_razia) = " . $bulan;
if ($tahun) $sql .= " AND YEAR(tanggal_razia) = " . $tahun;
$sql .= " GROUP BY YEAR(tanggal_razia), MONTH(tanggal_razia) ORDER BY tahun DESC, bulan DESC";

$stmt = $db->query($sql);
$rekapitulasi = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'success' => true,
    'statistics' => [
        'total' => $total,
        'rutin' => $rutin,
        'insidentil' => $insidentil,
        'gabungan' => $gabungan,
        'total_wbp' => $totalWBP
    ],
    'rekapitulasi' => $rekapitulasi
]);
?>
