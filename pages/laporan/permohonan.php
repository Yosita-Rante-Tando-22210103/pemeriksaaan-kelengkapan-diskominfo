<?php
require_once __DIR__ . '/../../config/config.php';
requireRole(['admin']);

$pageTitle = 'Laporan Permohonan - ' . APP_NAME;
$db = Database::getInstance()->getConnection();

$verifikasiRatioCol = 'rasio_fuzzy_match';
$colCheck = $db->prepare("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?");
$colCheck->execute(['verifikasi', 'rasio_fuzzy_match']);
if (!$colCheck->fetch()) {
    $verifikasiRatioCol = 'rasio_regex_lolos';
}

$where = 'WHERE 1=1';
$params = [];

if (!empty($_GET['status'])) {
    $where .= ' AND p.status = ?';
    $params[] = $_GET['status'];
}

if (!empty($_GET['izin_id'])) {
    $where .= ' AND p.izin_id = ?';
    $params[] = (int) $_GET['izin_id'];
}

if (!empty($_GET['tanggal_dari'])) {
    $where .= ' AND DATE(p.tanggal_unggah) >= ?';
    $params[] = $_GET['tanggal_dari'];
}

if (!empty($_GET['tanggal_sampai'])) {
    $where .= ' AND DATE(p.tanggal_unggah) <= ?';
    $params[] = $_GET['tanggal_sampai'];
}

$stmt = $db->prepare("SELECT p.id, p.pemohon_nama, p.tanggal_unggah, p.status, mi.kode_izin, mi.nama_izin, COALESCE(v.kelengkapan_persen, 0) AS kelengkapan_persen, COALESCE(v.$verifikasiRatioCol, 0) AS rasio_fuzzy_match, COALESCE(v.temuan_count, 0) AS temuan_count, (SELECT COUNT(*) FROM permohonan_file pf WHERE pf.permohonan_id = p.id) AS total_file FROM permohonan p INNER JOIN master_izin mi ON mi.id = p.izin_id LEFT JOIN verifikasi v ON v.permohonan_id = p.id $where ORDER BY p.tanggal_unggah DESC");
$stmt->execute($params);
$data_permohonan = $stmt->fetchAll();

$data_izin = $db->query('SELECT id, kode_izin, nama_izin FROM master_izin WHERE status_aktif = 1 ORDER BY nama_izin')->fetchAll();

$stats = $db->query("SELECT COUNT(*) AS total, SUM(CASE WHEN status = 'baru' THEN 1 ELSE 0 END) AS baru, SUM(CASE WHEN status = 'verifikasi' THEN 1 ELSE 0 END) AS verifikasi, SUM(CASE WHEN status = 'revisi' THEN 1 ELSE 0 END) AS revisi, SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END) AS selesai FROM permohonan")->fetch();

include BASE_PATH . 'includes/header.php';
?>

<div class="row mb-3">
    <div class="col-md-6">
        <h2><i class="bi bi-file-earmark-bar-graph"></i> Laporan Permohonan</h2>
        <p class="text-muted mb-0">Rekap data permohonan berdasarkan status, jenis izin, dan periode.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-2 col-6"><div class="card border-primary"><div class="card-body text-center"><small class="text-muted d-block">Total</small><h4 class="mb-0"><?= (int) ($stats['total'] ?? 0) ?></h4></div></div></div>
    <div class="col-md-2 col-6"><div class="card border-info"><div class="card-body text-center"><small class="text-muted d-block">Baru</small><h4 class="mb-0 text-info"><?= (int) ($stats['baru'] ?? 0) ?></h4></div></div></div>
    <div class="col-md-2 col-6"><div class="card border-warning"><div class="card-body text-center"><small class="text-muted d-block">Verifikasi</small><h4 class="mb-0 text-warning"><?= (int) ($stats['verifikasi'] ?? 0) ?></h4></div></div></div>
    <div class="col-md-2 col-6"><div class="card border-danger"><div class="card-body text-center"><small class="text-muted d-block">Revisi</small><h4 class="mb-0 text-danger"><?= (int) ($stats['revisi'] ?? 0) ?></h4></div></div></div>
    <div class="col-md-2 col-6"><div class="card border-success"><div class="card-body text-center"><small class="text-muted d-block">Selesai</small><h4 class="mb-0 text-success"><?= (int) ($stats['selesai'] ?? 0) ?></h4></div></div></div>
</div>

<div class="card mb-3">
    <div class="card-header"><h6 class="mb-0">Filter Laporan</h6></div>
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select class="form-select" name="status">
                    <option value="">Semua Status</option>
                    <option value="baru" <?= (($_GET['status'] ?? '') === 'baru') ? 'selected' : '' ?>>Baru</option>
                    <option value="verifikasi" <?= (($_GET['status'] ?? '') === 'verifikasi') ? 'selected' : '' ?>>Verifikasi</option>
                    <option value="revisi" <?= (($_GET['status'] ?? '') === 'revisi') ? 'selected' : '' ?>>Revisi</option>
                    <option value="selesai" <?= (($_GET['status'] ?? '') === 'selesai') ? 'selected' : '' ?>>Selesai</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Jenis Izin</label>
                <select class="form-select" name="izin_id">
                    <option value="">Semua Jenis</option>
                    <?php foreach ($data_izin as $izin): ?>
                        <option value="<?= $izin['id'] ?>" <?= ((string) ($_GET['izin_id'] ?? '') === (string) $izin['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($izin['kode_izin']) ?> - <?= htmlspecialchars($izin['nama_izin']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2"><label class="form-label">Dari</label><input type="date" class="form-control" name="tanggal_dari" value="<?= htmlspecialchars($_GET['tanggal_dari'] ?? '') ?>"></div>
            <div class="col-md-2"><label class="form-label">Sampai</label><input type="date" class="form-control" name="tanggal_sampai" value="<?= htmlspecialchars($_GET['tanggal_sampai'] ?? '') ?>"></div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2"><i class="bi bi-search"></i> Filter</button>
                <a href="<?= url('laporan/permohonan') ?>" class="btn btn-secondary"><i class="bi bi-x-circle"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th><th>Pemohon</th><th>Jenis Izin</th><th>Tanggal</th><th>Status</th><th>Total File</th><th>Kelengkapan</th><th>Rasio Fuzzy</th><th>Temuan</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data_permohonan)): ?>
                        <tr><td colspan="10" class="text-center text-muted py-4">Tidak ada data untuk filter yang dipilih.</td></tr>
                    <?php else: ?>
                        <?php foreach ($data_permohonan as $row): ?>
                            <tr>
                                <td><strong>#<?= (int) $row['id'] ?></strong></td>
                                <td><?= htmlspecialchars($row['pemohon_nama']) ?></td>
                                <td><span class="badge bg-secondary"><?= htmlspecialchars($row['kode_izin']) ?></span><small class="d-block text-muted"><?= htmlspecialchars($row['nama_izin']) ?></small></td>
                                <td><?= formatTanggal($row['tanggal_unggah'], 'd/m/Y H:i') ?></td>
                                <td><span class="<?= getStatusBadge($row['status']) ?>"><?= getStatusLabel($row['status']) ?></span></td>
                                <td><?= (int) $row['total_file'] ?></td>
                                <td><?= number_format((float) $row['kelengkapan_persen'], 2) ?>%</td>
                                <td><?= number_format((float) $row['rasio_fuzzy_match'], 2) ?>%</td>
                                <td><?= (int) $row['temuan_count'] ?></td>
                                <td><a href="<?= url('permohonan/detail/' . $row['id']) ?>" class="btn btn-sm btn-primary"><i class="bi bi-eye"></i></a></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include BASE_PATH . 'includes/footer.php'; ?>