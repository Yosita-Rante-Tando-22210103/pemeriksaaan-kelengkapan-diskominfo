<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

$pageTitle = 'Dashboard - ' . APP_NAME;

$db = Database::getInstance()->getConnection();

$stats = [
    'total_permohonan' => 0,
    'permohonan_baru' => 0,
    'dalam_verifikasi' => 0,
    'selesai' => 0
];

$stmt = $db->query("SELECT COUNT(*) as total FROM permohonan");
$stats['total_permohonan'] = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COUNT(*) as total FROM permohonan WHERE status = 'baru'");
$stats['permohonan_baru'] = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COUNT(*) as total FROM permohonan WHERE status = 'verifikasi'");
$stats['dalam_verifikasi'] = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COUNT(*) as total FROM permohonan WHERE status = 'selesai'");
$stats['selesai'] = $stmt->fetch()['total'];

$recent_permohonan = $db->query("
    SELECT p.*, mi.nama_izin
    FROM permohonan p
    INNER JOIN master_izin mi ON mi.id = p.izin_id
    ORDER BY p.created_at DESC
    LIMIT 10
")->fetchAll();

include BASE_PATH . 'includes/header.php';
?>

<div class="row">
    <div class="col-12">
        <h2><i class="bi bi-speedometer2"></i> Dashboard</h2>
        <p class="text-muted">Selamat datang, <?= $_SESSION['user_nama'] ?> (<?= ucfirst($_SESSION['user_role']) ?>)</p>
        <hr>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Permohonan</h6>
                        <h2 class="mb-0"><?= $stats['total_permohonan'] ?></h2>
                    </div>
                    <div class="text-primary" style="font-size: 3rem;">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-info">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Permohonan Baru</h6>
                        <h2 class="mb-0"><?= $stats['permohonan_baru'] ?></h2>
                    </div>
                    <div class="text-info" style="font-size: 3rem;">
                        <i class="bi bi-file-plus"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Dalam Verifikasi</h6>
                        <h2 class="mb-0"><?= $stats['dalam_verifikasi'] ?></h2>
                    </div>
                    <div class="text-warning" style="font-size: 3rem;">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Selesai</h6>
                        <h2 class="mb-0"><?= $stats['selesai'] ?></h2>
                    </div>
                    <div class="text-success" style="font-size: 3rem;">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Permohonan Terbaru</h5>
            </div>
            <div class="card-body">
                <?php if (empty($recent_permohonan)): ?>
                    <p class="text-muted text-center py-4">Belum ada data permohonan</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Pemohon</th>
                                    <th>Jenis Izin</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_permohonan as $row): ?>
                                <tr>
                                    <td>#<?= $row['id'] ?></td>
                                    <td><?= htmlspecialchars($row['pemohon_nama']) ?></td>
                                    <td><?= htmlspecialchars($row['nama_izin']) ?></td>
                                    <td><?= formatTanggal($row['tanggal_unggah']) ?></td>
                                    <td><span class="<?= getStatusBadge($row['status']) ?>"><?= getStatusLabel($row['status']) ?></span></td>
                                    <td>
                                        <a href="<?= url('permohonan/detail/' . $row['id']) ?>" class="btn btn-sm btn-primary">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include BASE_PATH . 'includes/footer.php'; ?>
