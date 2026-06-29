<?php
require_once __DIR__ . '/../../config/config.php';
requireLogin();

$pageTitle = 'Daftar Permohonan - ' . APP_NAME;
$db = Database::getInstance()->getConnection();

$where = "WHERE 1=1";
$params = [];

if (isset($_GET['status']) && !empty($_GET['status'])) {
    $where .= " AND p.status = ?";
    $params[] = $_GET['status'];
}

if (isset($_GET['izin_id']) && !empty($_GET['izin_id'])) {
    $where .= " AND p.izin_id = ?";
    $params[] = $_GET['izin_id'];
}

$stmt = $db->prepare("
    SELECT p.*, mi.nama_izin, mi.kode_izin
    FROM permohonan p
    INNER JOIN master_izin mi ON mi.id = p.izin_id
    $where
    ORDER BY p.created_at DESC
");
$stmt->execute($params);
$data_permohonan = $stmt->fetchAll();

$data_izin = $db->query("SELECT * FROM master_izin WHERE status_aktif = 1 ORDER BY nama_izin")->fetchAll();

include BASE_PATH . 'includes/header.php';
?>

<div class="row mb-3">
    <div class="col-md-6">
        <h2><i class="bi bi-file-earmark-text"></i> Daftar Permohonan</h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?= url('permohonan/tambah') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Permohonan
        </a>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select class="form-select" name="status">
                    <option value="">Semua Status</option>
                    <option value="baru" <?= isset($_GET['status']) && $_GET['status'] == 'baru' ? 'selected' : '' ?>>Baru</option>
                    <option value="verifikasi" <?= isset($_GET['status']) && $_GET['status'] == 'verifikasi' ? 'selected' : '' ?>>Verifikasi</option>
                    <option value="revisi" <?= isset($_GET['status']) && $_GET['status'] == 'revisi' ? 'selected' : '' ?>>Revisi</option>
                    <option value="selesai" <?= isset($_GET['status']) && $_GET['status'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Jenis Izin</label>
                <select class="form-select" name="izin_id">
                    <option value="">Semua Jenis</option>
                    <?php foreach ($data_izin as $izin): ?>
                        <option value="<?= $izin['id'] ?>" <?= isset($_GET['izin_id']) && $_GET['izin_id'] == $izin['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($izin['nama_izin']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="bi bi-search"></i> Filter
                </button>
                <a href="<?= url('permohonan') ?>" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Reset
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($data_permohonan)): ?>
            <p class="text-muted text-center py-4">Tidak ada data permohonan</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Kode Izin</th>
                            <th>Pemohon</th>
                            <th>Jenis Izin</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data_permohonan as $row): ?>
                        <tr>
                            <td><strong>#<?= $row['id'] ?></strong></td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($row['kode_izin']) ?></span></td>
                            <td><?= htmlspecialchars($row['pemohon_nama']) ?></td>
                            <td><?= htmlspecialchars($row['nama_izin']) ?></td>
                            <td><?= formatTanggal($row['tanggal_unggah'], 'd/m/Y') ?></td>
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

<?php include BASE_PATH . 'includes/footer.php'; ?>
