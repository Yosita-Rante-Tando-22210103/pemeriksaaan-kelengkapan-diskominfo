<?php
require_once __DIR__ . '/../../config/config.php';
requireRole(['admin', 'verifikator']);

$pageTitle = 'Verifikasi Permohonan - ' . APP_NAME;
$db = Database::getInstance()->getConnection();

$stmt = $db->query("
    SELECT
        p.*,
        mi.nama_izin,
        mi.kode_izin,
        v.kelengkapan_persen,
        v.rasio_fuzzy_match,
        v.temuan_count,
        v.usia_berkas_hari,
        (SELECT COUNT(*) FROM permohonan_file pf WHERE pf.permohonan_id = p.id) as jumlah_file
    FROM permohonan p
    INNER JOIN master_izin mi ON mi.id = p.izin_id
    LEFT JOIN verifikasi v ON v.permohonan_id = p.id
    WHERE p.status IN ('baru', 'verifikasi', 'revisi')
    ORDER BY p.tanggal_unggah DESC
");
$data_permohonan = $stmt->fetchAll();

include BASE_PATH . 'includes/header.php';
?>

<div class="row mb-3">
    <div class="col-12">
        <h2><i class="bi bi-clipboard-check"></i> Verifikasi Permohonan</h2>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($data_permohonan)): ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
                <p class="text-muted mt-3">Tidak ada permohonan yang perlu diverifikasi</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Kode Izin</th>
                            <th>Pemohon</th>
                            <th>Tanggal</th>
                            <th>File</th>
                            <th>K1</th>
                            <th>K2</th>
                            <th>K3</th>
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
                            <td><?= formatTanggal($row['tanggal_unggah'], 'd/m/Y') ?></td>
                            <td><span class="badge bg-info"><?= $row['jumlah_file'] ?> file</span></td>
                            <td>
                                <?php
                                $k1 = $row['kelengkapan_persen'] ?? 0;
                                $k1_class = $k1 >= 80 ? 'success' : ($k1 >= 50 ? 'warning' : 'danger');
                                ?>
                                <span class="badge bg-<?= $k1_class ?>"><?= number_format($k1, 0) ?>%</span>
                            </td>
                            <td>
                                <?php
                                $k2 = $row['rasio_fuzzy_match'] ?? 0;
                                $k2_class = $k2 >= 80 ? 'success' : ($k2 >= 50 ? 'warning' : 'danger');
                                ?>
                                <span class="badge bg-<?= $k2_class ?>"><?= number_format($k2, 0) ?>%</span>
                            </td>
                            <td>
                                <?php
                                $k3 = $row['temuan_count'] ?? 0;
                                $k3_class = $k3 == 0 ? 'success' : ($k3 <= 3 ? 'warning' : 'danger');
                                ?>
                                <span class="badge bg-<?= $k3_class ?>"><?= $k3 ?></span>
                            </td>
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

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0"><i class="bi bi-info-circle"></i> Panduan Verifikasi</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <h6>Status Kelengkapan (K1)</h6>
                        <ul class="small">
                            <li><span class="badge bg-success">80-100%</span> Lengkap</li>
                            <li><span class="badge bg-warning">50-79%</span> Kurang Lengkap</li>
                            <li><span class="badge bg-danger">&lt;50%</span> Tidak Lengkap</li>
                        </ul>
                    </div>
                    <div class="col-md-4">
                        <h6>Rasio Validasi (K2)</h6>
                        <ul class="small">
                            <li><span class="badge bg-success">80-100%</span> Baik</li>
                            <li><span class="badge bg-warning">50-79%</span> Cukup</li>
                            <li><span class="badge bg-danger">&lt;50%</span> Kurang</li>
                        </ul>
                    </div>
                    <div class="col-md-4">
                        <h6>Jumlah Temuan (K3)</h6>
                        <ul class="small">
                            <li><span class="badge bg-success">0</span> Tidak Ada Temuan</li>
                            <li><span class="badge bg-warning">1-3</span> Sedikit Temuan</li>
                            <li><span class="badge bg-danger">&gt;3</span> Banyak Temuan</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include BASE_PATH . 'includes/footer.php'; ?>
