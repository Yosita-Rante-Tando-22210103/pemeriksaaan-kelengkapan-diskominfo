<?php
require_once __DIR__ . '/../config/config.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

if (!isset($_GET['izin_id'])) {
    echo json_encode([]);
    exit;
}

$izin_id = (int)$_GET['izin_id'];
$db = Database::getInstance()->getConnection();

$stmt = $db->prepare("
    SELECT id, nama_persyaratan, wajib, contoh_nama_file, ekstensi_diizinkan
    FROM master_persyaratan
    WHERE izin_id = ?
    ORDER BY prioritas_tampil
");
$stmt->execute([$izin_id]);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($data);
