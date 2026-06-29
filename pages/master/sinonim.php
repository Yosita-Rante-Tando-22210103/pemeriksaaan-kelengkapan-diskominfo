<?php
require_once __DIR__ . '/../../config/config.php';
requireRole(['admin']);

$pageTitle = 'Kamus Sinonim - ' . APP_NAME;
$db = Database::getInstance()->getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    validateCsrf();
    if ($_POST['action'] == 'add') {
        $izin_id = !empty($_POST['izin_id']) ? (int)$_POST['izin_id'] : null;
        $stmt = $db->prepare("INSERT INTO kamus_sinonim_persyaratan (izin_id, keyword_resmi, variasi, threshold) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $izin_id,
            sanitize($_POST['keyword_resmi']),
            sanitize($_POST['variasi']),
            (int)$_POST['threshold']
        ]);
        setFlashMessage('success', 'Sinonim berhasil ditambahkan');
    } elseif ($_POST['action'] == 'edit') {
        $izin_id = !empty($_POST['izin_id']) ? (int)$_POST['izin_id'] : null;
        $stmt = $db->prepare("UPDATE kamus_sinonim_persyaratan SET izin_id = ?, keyword_resmi = ?, variasi = ?, threshold = ? WHERE id = ?");
        $stmt->execute([
            $izin_id,
            sanitize($_POST['keyword_resmi']),
            sanitize($_POST['variasi']),
            (int)$_POST['threshold'],
            (int)$_POST['id']
        ]);
        setFlashMessage('success', 'Sinonim berhasil diperbarui');
    }
    redirect('master/sinonim');
}

if (isset($_GET['delete'])) {
    $stmt = $db->prepare("DELETE FROM kamus_sinonim_persyaratan WHERE id = ?");
    $stmt->execute([(int)$_GET['delete']]);
    setFlashMessage('success', 'Sinonim berhasil dihapus');
    redirect('master/sinonim');
}

$stmt = $db->query("
    SELECT ks.*, mi.nama_izin, mi.kode_izin
    FROM kamus_sinonim_persyaratan ks
    LEFT JOIN master_izin mi ON mi.id = ks.izin_id
    ORDER BY ks.keyword_resmi
");
$data_sinonim = $stmt->fetchAll();

$data_izin = $db->query("SELECT * FROM master_izin WHERE status_aktif = 1")->fetchAll();

include BASE_PATH . 'includes/header.php';
?>

<div class="row mb-3">
    <div class="col-md-6">
        <h2><i class="bi bi-book"></i> Kamus Sinonim Persyaratan</h2>
    </div>
    <div class="col-md-6 text-end">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAdd">
            <i class="bi bi-plus-circle"></i> Tambah Sinonim
        </button>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Scope</th>
                        <th>Keyword Resmi</th>
                        <th>Variasi</th>
                        <th>Threshold</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data_sinonim as $row): ?>
                    <tr>
                        <td>
                            <?php if ($row['izin_id']): ?>
                                <span class="badge bg-info"><?= htmlspecialchars($row['kode_izin']) ?></span>
                            <?php else: ?>
                                <span class="badge bg-success">Global</span>
                            <?php endif; ?>
                        </td>
                        <td><strong><?= htmlspecialchars($row['keyword_resmi']) ?></strong></td>
                        <td><small><?= htmlspecialchars($row['variasi']) ?></small></td>
                        <td><?= $row['threshold'] ?>%</td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick='editData(<?= json_encode($row) ?>)'>
                                <i class="bi bi-pencil"></i>
                            </button>
                            <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalAdd">
    <div class="modal-dialog">
        <form method="POST">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="add">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Sinonim</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Scope</label>
                        <select class="form-select" name="izin_id">
                            <option value="">Global (Semua Jenis Izin)</option>
                            <?php foreach ($data_izin as $izin): ?>
                                <option value="<?= $izin['id'] ?>"><?= htmlspecialchars($izin['nama_izin']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keyword Resmi</label>
                        <input type="text" class="form-control" name="keyword_resmi" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Variasi</label>
                        <textarea class="form-control" name="variasi" rows="3" required></textarea>
                        <small class="text-muted">Pisahkan dengan koma. Contoh: KTP,Kartu Tanda Penduduk,Identitas</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Threshold (%)</label>
                        <input type="number" class="form-control" name="threshold" value="75" min="0" max="100" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalEdit">
    <div class="modal-dialog">
        <form method="POST">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="edit_id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Sinonim</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Scope</label>
                        <select class="form-select" name="izin_id" id="edit_izin_id">
                            <option value="">Global</option>
                            <?php foreach ($data_izin as $izin): ?>
                                <option value="<?= $izin['id'] ?>"><?= htmlspecialchars($izin['nama_izin']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keyword Resmi</label>
                        <input type="text" class="form-control" name="keyword_resmi" id="edit_keyword_resmi" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Variasi</label>
                        <textarea class="form-control" name="variasi" id="edit_variasi" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Threshold (%)</label>
                        <input type="number" class="form-control" name="threshold" id="edit_threshold" min="0" max="100" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function editData(data) {
    document.getElementById('edit_id').value = data.id;
    document.getElementById('edit_izin_id').value = data.izin_id || '';
    document.getElementById('edit_keyword_resmi').value = data.keyword_resmi;
    document.getElementById('edit_variasi').value = data.variasi;
    document.getElementById('edit_threshold').value = data.threshold;
    new bootstrap.Modal(document.getElementById('modalEdit')).show();
}
</script>

<?php include BASE_PATH . 'includes/footer.php'; ?>
