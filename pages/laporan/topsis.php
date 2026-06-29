<?php
require_once __DIR__ . '/../../config/config.php';
requireRole(['admin']);

$pageTitle = 'Laporan TOPSIS - ' . APP_NAME;
$db = Database::getInstance()->getConnection();

$topsisRatioCol = 'k2_rasio_fuzzy';
$colCheck = $db->prepare("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?");
$colCheck->execute(['topsis_detail', 'k2_rasio_fuzzy']);
if (!$colCheck->fetch()) {
    $topsisRatioCol = 'k2_rasio_regex';
}

$runId = isset($_GET['run_id']) ? (int) $_GET['run_id'] : 0;

$data_runs = $db->query('SELECT tr.*, COUNT(td.id) AS jumlah_data FROM topsis_run tr LEFT JOIN topsis_detail td ON td.run_id = tr.id GROUP BY tr.id ORDER BY tr.waktu DESC')->fetchAll();

if ($runId <= 0 && !empty($data_runs)) {
    $runId = (int) $data_runs[0]['id'];
}

$data_detail = [];
$run_terpilih = null;

if ($runId > 0) {
    $stmt = $db->prepare('SELECT * FROM topsis_run WHERE id = ? LIMIT 1');
    $stmt->execute([$runId]);
    $run_terpilih = $stmt->fetch();

    if ($run_terpilih) {
        $stmt = $db->prepare("SELECT td.run_id, td.permohonan_id, td.k1_kelengkapan, td.$topsisRatioCol AS k2_rasio_fuzzy, td.k3_temuan, td.k4_urgensi, td.k5_usia_hari, td.skor, td.ranking, p.pemohon_nama, p.status, p.tanggal_unggah, mi.kode_izin, mi.nama_izin FROM topsis_detail td INNER JOIN permohonan p ON p.id = td.permohonan_id INNER JOIN master_izin mi ON mi.id = p.izin_id WHERE td.run_id = ? ORDER BY td.ranking ASC");
        $stmt->execute([$runId]);
        $data_detail = $stmt->fetchAll();
    }
}

$ringkasan = [
    'jumlah_run' => count($data_runs),
    'run_terakhir' => !empty($data_runs) ? $data_runs[0]['waktu'] : null,
    'jumlah_data_run' => count($data_detail),
    'skor_tertinggi' => !empty($data_detail) ? max(array_column($data_detail, 'skor')) : 0,
];

include BASE_PATH . 'includes/header.php';
?>

<div class="row mb-3">
    <div class="col-md-6">
        <h2><i class="bi bi-graph-up-arrow"></i> Laporan TOPSIS</h2>
        <p class="text-muted mb-0">Riwayat eksekusi, bobot, dan hasil peringkat TOPSIS.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3 col-6"><div class="card border-primary"><div class="card-body text-center"><small class="text-muted d-block">Jumlah Run</small><h4 class="mb-0"><?= (int) $ringkasan['jumlah_run'] ?></h4></div></div></div>
    <div class="col-md-3 col-6"><div class="card border-info"><div class="card-body text-center"><small class="text-muted d-block">Data di Run Terpilih</small><h4 class="mb-0 text-info"><?= (int) $ringkasan['jumlah_data_run'] ?></h4></div></div></div>
    <div class="col-md-3 col-6"><div class="card border-success"><div class="card-body text-center"><small class="text-muted d-block">Skor Tertinggi</small><h4 class="mb-0 text-success"><?= number_format((float) $ringkasan['skor_tertinggi'], 6) ?></h4></div></div></div>
    <div class="col-md-3 col-6"><div class="card border-secondary"><div class="card-body text-center"><small class="text-muted d-block">Run Terakhir</small><h6 class="mb-0 text-secondary"><?= $ringkasan['run_terakhir'] ? formatTanggal($ringkasan['run_terakhir']) : '-' ?></h6></div></div></div>
</div>

<div class="card mb-3">
    <div class="card-header"><h6 class="mb-0">Pilih Run TOPSIS</h6></div>
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label">Run ID</label>
                <select name="run_id" class="form-select">
                    <?php if (empty($data_runs)): ?>
                        <option value="">Belum ada run TOPSIS</option>
                    <?php else: ?>
                        <?php foreach ($data_runs as $run): ?>
                            <option value="<?= (int) $run['id'] ?>" <?= ((int) $runId === (int) $run['id']) ? 'selected' : '' ?>>#<?= (int) $run['id'] ?> - <?= formatTanggal($run['waktu']) ?> (<?= (int) $run['jumlah_data'] ?> data)</option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            <div class="col-md-6">
                <button type="submit" class="btn btn-primary me-2"><i class="bi bi-search"></i> Tampilkan</button>
                <a href="<?= url('laporan/topsis') ?>" class="btn btn-secondary"><i class="bi bi-arrow-clockwise"></i> Reset</a>
                <a href="<?= url('topsis') ?>" class="btn btn-outline-primary"><i class="bi bi-play-circle"></i> Buka Eksekusi TOPSIS</a>
            </div>
        </form>
    </div>
</div>

<?php if ($run_terpilih): ?>
<div class="card mb-3"><div class="card-body"><div class="alert alert-light mb-0"><strong>Run ID:</strong> #<?= (int) $run_terpilih['id'] ?> | <strong>Waktu:</strong> <?= formatTanggal($run_terpilih['waktu']) ?> | <strong>Bobot:</strong> K1=<?= $run_terpilih['w1'] ?>, K2=<?= $run_terpilih['w2'] ?>, K3=<?= $run_terpilih['w3'] ?>, K4=<?= $run_terpilih['w4'] ?>, K5=<?= $run_terpilih['w5'] ?><?php if (!empty($run_terpilih['catatan'])): ?><br><strong>Catatan:</strong> <?= htmlspecialchars($run_terpilih['catatan']) ?><?php endif; ?></div></div></div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Ranking</th><th>ID</th><th>Pemohon</th><th>Izin</th><th>Status</th><th>K1</th><th>K2</th><th>K3</th><th>K4</th><th>K5</th><th>Skor</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data_detail)): ?>
                        <tr><td colspan="12" class="text-center text-muted py-4">Belum ada detail hasil TOPSIS untuk run ini.</td></tr>
                    <?php else: ?>
                        <?php foreach ($data_detail as $row): ?>
                            <tr>
                                <td><?= (int) $row['ranking'] ?></td>
                                <td>#<?= (int) $row['permohonan_id'] ?></td>
                                <td><?= htmlspecialchars($row['pemohon_nama']) ?></td>
                                <td><span class="badge bg-secondary"><?= htmlspecialchars($row['kode_izin']) ?></span><small class="d-block text-muted"><?= htmlspecialchars($row['nama_izin']) ?></small></td>
                                <td><span class="<?= getStatusBadge($row['status']) ?>"><?= getStatusLabel($row['status']) ?></span></td>
                                <td><?= number_format((float) $row['k1_kelengkapan'], 2) ?>%</td>
                                <td><?= number_format((float) $row['k2_rasio_fuzzy'], 2) ?>%</td>
                                <td><?= (int) $row['k3_temuan'] ?></td>
                                <td><?= (int) $row['k4_urgensi'] ?></td>
                                <td><?= (int) $row['k5_usia_hari'] ?> hari</td>
                                <td><strong><?= number_format((float) $row['skor'], 6) ?></strong></td>
                                <td><a href="<?= url('permohonan/detail/' . $row['permohonan_id']) ?>" class="btn btn-sm btn-primary"><i class="bi bi-eye"></i></a></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include BASE_PATH . 'includes/footer.php'; ?>