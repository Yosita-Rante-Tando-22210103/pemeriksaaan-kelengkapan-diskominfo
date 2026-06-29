<?php
require_once __DIR__ . '/../../config/config.php';
requireRole(['admin', 'verifikator']);

$pageTitle = 'Eksekusi TOPSIS - ' . APP_NAME;
$db = Database::getInstance()->getConnection();

require_once __DIR__ . '/../../modules/topsis.php';
require_once __DIR__ . '/../../modules/document_processor.php';

$topsis = new TOPSIS($db);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['run_topsis'])) {
    validateCsrf();
    $result = $topsis->calculate();

    if ($result['success']) {
        logAudit($_SESSION['user_id'], 'topsis_run', 'topsis_run', 'Run ID: ' . $result['run_id']);
        setFlashMessage('success', 'TOPSIS berhasil dijalankan. ' . $result['processed'] . ' permohonan diproses.');
        redirect('topsis');
    } else {
        setFlashMessage('danger', 'Gagal menjalankan TOPSIS: ' . $result['message']);
    }
}

$lastRun = $topsis->getLastRun();
$details = $lastRun ? $topsis->getRunDetail($lastRun['id']) : [];

$stmt = $db->query("SELECT * FROM master_kriteria_topsis ORDER BY kode_kriteria");
$kriteria = $stmt->fetchAll();

include BASE_PATH . 'includes/header.php';
?>

<div class="row mb-3">
    <div class="col-md-6">
        <h2><i class="bi bi-calculator"></i> Eksekusi TOPSIS</h2>
    </div>
    <div class="col-md-6 text-end">
        <form method="POST" class="d-inline">
            <?= csrfField() ?>
            <button type="submit" name="run_topsis" class="btn btn-primary" onclick="return confirm('Yakin ingin menjalankan kalkulasi TOPSIS?')">
                <i class="bi bi-play-circle"></i> Jalankan TOPSIS
            </button>
        </form>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Konfigurasi Kriteria & Bobot</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Nama Kriteria</th>
                                <th>Tipe</th>
                                <th>Bobot</th>
                                <th>Rumus</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($kriteria as $k): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($k['kode_kriteria']) ?></strong></td>
                                <td><?= htmlspecialchars($k['nama']) ?></td>
                                <td>
                                    <?php if ($k['tipe'] == 'benefit'): ?>
                                        <span class="badge bg-success">Benefit</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Cost</span>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?= number_format($k['bobot'], 3) ?></strong></td>
                                <td><small><?= htmlspecialchars($k['rumus_sumber_data']) ?></small></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr class="table-secondary">
                                <td colspan="3" class="text-end"><strong>Total Bobot:</strong></td>
                                <td><strong><?= number_format(array_sum(array_column($kriteria, 'bobot')), 3) ?></strong></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if ($lastRun): ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-graph-up"></i> Hasil TOPSIS Terakhir
                    <small class="float-end"><?= formatTanggal($lastRun['waktu']) ?></small>
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <strong>Run ID:</strong> #<?= $lastRun['id'] ?> |
                    <strong>Jumlah Data:</strong> <?= $lastRun['jumlah_data'] ?> permohonan |
                    <strong>Bobot:</strong>
                    K1=<?= $lastRun['w1'] ?>,
                    K2=<?= $lastRun['w2'] ?>,
                    K3=<?= $lastRun['w3'] ?>,
                    K4=<?= $lastRun['w4'] ?>,
                    K5=<?= $lastRun['w5'] ?>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Rank</th>
                                <th>ID</th>
                                <th>Pemohon</th>
                                <th>Jenis Izin</th>
                                <th>K1</th>
                                <th>K2</th>
                                <th>K3</th>
                                <th>K4</th>
                                <th>K5</th>
                                <th>Skor</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($details as $d): ?>
                            <tr>
                                <td>
                                    <?php if ($d['ranking'] <= 3): ?>
                                        <span class="badge bg-warning">
                                            <i class="bi bi-trophy-fill"></i> <?= $d['ranking'] ?>
                                        </span>
                                    <?php else: ?>
                                        <?= $d['ranking'] ?>
                                    <?php endif; ?>
                                </td>
                                <td>#<?= $d['permohonan_id'] ?></td>
                                <td><?= htmlspecialchars($d['pemohon_nama']) ?></td>
                                <td><small><?= htmlspecialchars($d['nama_izin']) ?></small></td>
                                <td><?= number_format($d['k1_kelengkapan'], 2) ?>%</td>
                                <td><?= number_format($d['k2_rasio_fuzzy'], 2) ?>%</td>
                                <td><?= $d['k3_temuan'] ?></td>
                                <td><?= $d['k4_urgensi'] ?></td>
                                <td><?= $d['k5_usia_hari'] ?> hari</td>
                                <td><strong><?= number_format($d['skor'], 6) ?></strong></td>
                                <td>
                                    <a href="<?= url('permohonan/detail/' . $d['permohonan_id']) ?>" class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="alert alert-light mt-3">
                    <h6><i class="bi bi-lightbulb"></i> Interpretasi:</h6>
                    <ul class="mb-0">
                        <li><strong>Ranking 1-3:</strong> Permohonan dengan prioritas tertinggi untuk segera diproses</li>
                        <li><strong>Skor TOPSIS:</strong> Nilai mendekati 1 = lebih optimal, mendekati 0 = kurang optimal</li>
                        <li><strong>K1-K2:</strong> Semakin tinggi semakin baik (benefit)</li>
                        <li><strong>K3, K5:</strong> Semakin rendah semakin baik (cost)</li>
                        <li><strong>K4:</strong> Nilai 1-5, semakin tinggi semakin mendesak</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
<div class="alert alert-warning text-center">
    <i class="bi bi-exclamation-triangle"></i> Belum ada hasil TOPSIS. Klik tombol "Jalankan TOPSIS" untuk memulai kalkulasi.
</div>
<?php endif; ?>

<?php include BASE_PATH . 'includes/footer.php'; ?>
