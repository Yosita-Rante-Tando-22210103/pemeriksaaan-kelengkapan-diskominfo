<?php
require_once __DIR__ . '/../../config/config.php';
requireLogin();

$pageTitle = 'Detail Permohonan - ' . APP_NAME;
$db = Database::getInstance()->getConnection();

if (!isset($_GET['id'])) {
    redirect('permohonan');
}

$id = (int)$_GET['id'];

$stmt = $db->prepare("
    SELECT p.*, mi.nama_izin, mi.kode_izin, mi.urgensi,
           v.kelengkapan_persen, v.rasio_fuzzy_match, v.temuan_count, v.usia_berkas_hari
    FROM permohonan p
    INNER JOIN master_izin mi ON mi.id = p.izin_id
    LEFT JOIN verifikasi v ON v.permohonan_id = p.id
    WHERE p.id = ?
");
$stmt->execute([$id]);
$permohonan = $stmt->fetch();

if (!$permohonan) {
    setFlashMessage('danger', 'Permohonan tidak ditemukan');
    redirect('permohonan');
}

$stmt = $db->prepare("
    SELECT pf.*, mp.nama_persyaratan, mp.wajib
    FROM permohonan_file pf
    LEFT JOIN master_persyaratan mp ON mp.id = pf.persyaratan_id
    WHERE pf.permohonan_id = ?
    ORDER BY pf.id
");
$stmt->execute([$id]);
$files = $stmt->fetchAll();

$stmt = $db->prepare("
    SELECT mp.*
    FROM master_persyaratan mp
    WHERE mp.izin_id = ?
    ORDER BY mp.prioritas_tampil
");
$stmt->execute([$permohonan['izin_id']]);
$persyaratan = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    validateCsrf();
    $new_status = sanitize($_POST['status']);
    $catatan = sanitize($_POST['catatan']);

    $stmt = $db->prepare("UPDATE permohonan SET status = ? WHERE id = ?");
    $stmt->execute([$new_status, $id]);

    if (!empty($catatan)) {
        $stmt = $db->prepare("
            INSERT INTO verifikasi (permohonan_id, verifikator, catatan, kelengkapan_persen, rasio_fuzzy_match, temuan_count, usia_berkas_hari)
            VALUES (?, ?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE catatan = VALUES(catatan), verifikator = VALUES(verifikator), waktu = NOW()
        ");
        $stmt->execute([
            $id,
            $_SESSION['user_id'],
            $catatan,
            $permohonan['kelengkapan_persen'] ?? 0,
            $permohonan['rasio_fuzzy_match'] ?? 0,
            $permohonan['temuan_count'] ?? 0,
            $permohonan['usia_berkas_hari'] ?? 0
        ]);
    }

    logAudit($_SESSION['user_id'], 'update_status', 'permohonan', "ID: $id, Status: $new_status");
    setFlashMessage('success', 'Status permohonan berhasil diupdate');
    redirect('permohonan/detail/' . $id);
}

include BASE_PATH . 'includes/header.php';
?>

<div class="row mb-3">
    <div class="col-md-6">
        <h2><i class="bi bi-file-earmark-text"></i> Detail Permohonan #<?= $id ?></h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?= url('permohonan') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Informasi Permohonan</h5>
            </div>
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-4"><strong>ID Permohonan:</strong></div>
                    <div class="col-8">#<?= $permohonan['id'] ?></div>
                </div>
                <div class="row mb-2">
                    <div class="col-4"><strong>Jenis Izin:</strong></div>
                    <div class="col-8">
                        <span class="badge bg-secondary"><?= htmlspecialchars($permohonan['kode_izin']) ?></span>
                        <?= htmlspecialchars($permohonan['nama_izin']) ?>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-4"><strong>Pemohon:</strong></div>
                    <div class="col-8"><?= htmlspecialchars($permohonan['pemohon_nama']) ?></div>
                </div>
                <div class="row mb-2">
                    <div class="col-4"><strong>Tanggal Unggah:</strong></div>
                    <div class="col-8"><?= formatTanggal($permohonan['tanggal_unggah']) ?></div>
                </div>
                <div class="row mb-2">
                    <div class="col-4"><strong>Status:</strong></div>
                    <div class="col-8">
                        <span class="<?= getStatusBadge($permohonan['status']) ?>">
                            <?= getStatusLabel($permohonan['status']) ?>
                        </span>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-4"><strong>Urgensi:</strong></div>
                    <div class="col-8">
                        <?php for($i = 0; $i < $permohonan['urgensi']; $i++): ?>
                            <i class="bi bi-star-fill text-warning"></i>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Indikator Kelengkapan</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="text-center p-3 border rounded">
                            <h6 class="text-muted">K1: Kelengkapan</h6>
                            <h2 class="text-primary"><?= number_format($permohonan['kelengkapan_persen'] ?? 0, 2) ?>%</h2>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-center p-3 border rounded">
                            <h6 class="text-muted">K2: Rasio Fuzzy Match</h6>
                            <h2 class="text-success"><?= number_format($permohonan['rasio_fuzzy_match'] ?? 0, 2) ?>%</h2>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 border rounded">
                            <h6 class="text-muted">K3: Temuan</h6>
                            <h2 class="text-danger"><?= $permohonan['temuan_count'] ?? 0 ?></h2>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 border rounded">
                            <h6 class="text-muted">K4: Urgensi</h6>
                            <h2 class="text-warning"><?= $permohonan['urgensi'] ?></h2>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 border rounded">
                            <h6 class="text-muted">K5: Usia (Hari)</h6>
                            <h2 class="text-info"><?= $permohonan['usia_berkas_hari'] ?? 0 ?></h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">Berkas yang Diunggah</h5>
            </div>
            <div class="card-body">
                <?php if (empty($files)): ?>
                    <p class="text-muted">Belum ada berkas yang diunggah</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Nama File</th>
                                    <th>Ukuran</th>
                                    <th>Status Verifikasi</th>
                                    <th>Mapped To</th>
                                    <th>Similarity</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($files as $file): ?>
                                <tr>
                                    <td>
                                        <i class="bi bi-file-earmark-pdf"></i>
                                        <small><?= htmlspecialchars($file['nama_file_asli']) ?></small>
                                    </td>
                                    <td><small><?= formatBytes($file['ukuran_byte']) ?></small></td>
                                    <td>
                                        <?php if ($file['hasil_verifikasi'] == 'pass'): ?>
                                            <span class="badge bg-success">Pass</span>
                                        <?php elseif ($file['hasil_verifikasi'] == 'fail'): ?>
                                            <span class="badge bg-danger">Fail</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($file['nama_persyaratan']): ?>
                                            <small class="text-success">
                                                <i class="bi bi-check-circle"></i>
                                                <?= htmlspecialchars($file['nama_persyaratan']) ?>
                                            </small>
                                        <?php else: ?>
                                            <small class="text-danger">
                                                <i class="bi bi-x-circle"></i> Tidak teridentifikasi
                                            </small>
                                        <?php endif; ?>
                                    </td>
                                    <td><small><?= number_format($file['similarity'], 2) ?>%</small></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Checklist Persyaratan</h5>
            </div>
            <div class="card-body">
                <?php foreach ($persyaratan as $req): ?>
                    <?php
                    $terpenuhi = false;
                    foreach ($files as $file) {
                        if ($file['persyaratan_id'] == $req['id']) {
                            $terpenuhi = true;
                            break;
                        }
                    }
                    ?>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" <?= $terpenuhi ? 'checked' : '' ?> disabled>
                        <label class="form-check-label">
                            <?= htmlspecialchars($req['nama_persyaratan']) ?>
                            <?php if ($req['wajib']): ?>
                                <span class="badge bg-danger">Wajib</span>
                            <?php endif; ?>
                        </label>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if (in_array($_SESSION['user_role'], ['admin', 'verifikator'])): ?>
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Update Status</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <?= csrfField() ?>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status" required>
                            <option value="baru" <?= $permohonan['status'] == 'baru' ? 'selected' : '' ?>>Baru</option>
                            <option value="verifikasi" <?= $permohonan['status'] == 'verifikasi' ? 'selected' : '' ?>>Verifikasi</option>
                            <option value="revisi" <?= $permohonan['status'] == 'revisi' ? 'selected' : '' ?>>Revisi</option>
                            <option value="selesai" <?= $permohonan['status'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea class="form-control" name="catatan" rows="4"></textarea>
                    </div>
                    <button type="submit" name="update_status" class="btn btn-primary w-100">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include BASE_PATH . 'includes/footer.php'; ?>
