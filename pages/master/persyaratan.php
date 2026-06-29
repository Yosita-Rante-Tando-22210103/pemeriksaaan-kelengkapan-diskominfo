<?php
require_once __DIR__ . '/../../config/config.php';
requireRole(['admin']);

$pageTitle = 'Master Persyaratan - ' . APP_NAME;
$db = Database::getInstance()->getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    validateCsrf();
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'add') {
            $stmt = $db->prepare("
                INSERT INTO master_persyaratan (izin_id, nama_persyaratan, wajib, contoh_nama_file, ekstensi_diizinkan, bobot_default, prioritas_tampil)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                (int)$_POST['izin_id'],
                sanitize($_POST['nama_persyaratan']),
                (int)$_POST['wajib'],
                sanitize($_POST['contoh_nama_file']),
                sanitize($_POST['ekstensi_diizinkan']),
                (float)$_POST['bobot_default'],
                (int)$_POST['prioritas_tampil']
            ]);
            logAudit($_SESSION['user_id'], 'create', 'master_persyaratan', 'Added: ' . $_POST['nama_persyaratan']);
            setFlashMessage('success', 'Data persyaratan berhasil ditambahkan');
        } elseif ($_POST['action'] == 'edit') {
            $stmt = $db->prepare("
                UPDATE master_persyaratan
                SET izin_id = ?, nama_persyaratan = ?, wajib = ?, contoh_nama_file = ?, ekstensi_diizinkan = ?, bobot_default = ?, prioritas_tampil = ?
                WHERE id = ?
            ");
            $stmt->execute([
                (int)$_POST['izin_id'],
                sanitize($_POST['nama_persyaratan']),
                (int)$_POST['wajib'],
                sanitize($_POST['contoh_nama_file']),
                sanitize($_POST['ekstensi_diizinkan']),
                (float)$_POST['bobot_default'],
                (int)$_POST['prioritas_tampil'],
                (int)$_POST['id']
            ]);
            logAudit($_SESSION['user_id'], 'update', 'master_persyaratan', 'Updated: ' . $_POST['nama_persyaratan']);
            setFlashMessage('success', 'Data persyaratan berhasil diperbarui');
        }
        redirect('master/persyaratan');
    }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $db->prepare("DELETE FROM master_persyaratan WHERE id = ?");
    $stmt->execute([$id]);
    logAudit($_SESSION['user_id'], 'delete', 'master_persyaratan', 'Deleted ID: ' . $id);
    setFlashMessage('success', 'Data persyaratan berhasil dihapus');
    redirect('master/persyaratan');
}

$stmt = $db->query("
    SELECT mp.*, mi.nama_izin, mi.kode_izin
    FROM master_persyaratan mp
    INNER JOIN master_izin mi ON mi.id = mp.izin_id
    ORDER BY mi.kode_izin, mp.prioritas_tampil
");
$data_persyaratan = $stmt->fetchAll();

$data_izin = $db->query("SELECT * FROM master_izin WHERE status_aktif = 1 ORDER BY nama_izin")->fetchAll();

include BASE_PATH . 'includes/header.php';
?>

<div class="row mb-3">
    <div class="col-md-6">
        <h2><i class="bi bi-list-check"></i> Master Persyaratan</h2>
    </div>
    <div class="col-md-6 text-end">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAdd">
            <i class="bi bi-plus-circle"></i> Tambah Persyaratan
        </button>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-sm">
                <thead class="table-light">
                    <tr>
                        <th>Jenis Izin</th>
                        <th>Nama Persyaratan</th>
                        <th>Wajib</th>
                        <th>Contoh File</th>
                        <th>Prioritas</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data_persyaratan as $row): ?>
                    <tr>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($row['kode_izin']) ?></span></td>
                        <td><?= htmlspecialchars($row['nama_persyaratan']) ?></td>
                        <td>
                            <?php if ($row['wajib']): ?>
                                <span class="badge bg-danger">Wajib</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Opsional</span>
                            <?php endif; ?>
                        </td>
                        <td><small><?= htmlspecialchars($row['contoh_nama_file']) ?></small></td>
                        <td><?= $row['prioritas_tampil'] ?></td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick='editData(<?= json_encode($row) ?>)'>
                                <i class="bi bi-pencil"></i>
                            </button>
                            <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">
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

<div class="modal fade" id="modalAdd" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST">
                <?= csrfField() ?>
                <input type="hidden" name="action" value="add">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Persyaratan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Jenis Izin</label>
                            <select class="form-select" name="izin_id" required>
                                <option value="">-- Pilih Jenis Izin --</option>
                                <?php foreach ($data_izin as $izin): ?>
                                    <option value="<?= $izin['id'] ?>"><?= htmlspecialchars($izin['nama_izin']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Persyaratan</label>
                            <input type="text" class="form-control" name="nama_persyaratan" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="wajib" required>
                                <option value="1">Wajib</option>
                                <option value="0">Opsional</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Prioritas Tampil</label>
                            <input type="number" class="form-control" name="prioritas_tampil" value="1" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contoh Nama File</label>
                        <input type="text" class="form-control" name="contoh_nama_file" placeholder="1234567890123456_KTP.pdf">
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Ekstensi Diizinkan</label>
                            <input type="text" class="form-control" name="ekstensi_diizinkan" value="pdf,jpg,jpeg,png" required>
                            <small class="text-muted">Pisahkan dengan koma</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Bobot Default</label>
                            <input type="number" step="0.01" class="form-control" name="bobot_default" value="1.00" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST">
                <?= csrfField() ?>
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Persyaratan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Jenis Izin</label>
                            <select class="form-select" name="izin_id" id="edit_izin_id" required>
                                <?php foreach ($data_izin as $izin): ?>
                                    <option value="<?= $izin['id'] ?>"><?= htmlspecialchars($izin['nama_izin']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Persyaratan</label>
                            <input type="text" class="form-control" name="nama_persyaratan" id="edit_nama_persyaratan" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="wajib" id="edit_wajib" required>
                                <option value="1">Wajib</option>
                                <option value="0">Opsional</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Prioritas Tampil</label>
                            <input type="number" class="form-control" name="prioritas_tampil" id="edit_prioritas_tampil" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contoh Nama File</label>
                        <input type="text" class="form-control" name="contoh_nama_file" id="edit_contoh_nama_file">
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Ekstensi Diizinkan</label>
                            <input type="text" class="form-control" name="ekstensi_diizinkan" id="edit_ekstensi_diizinkan" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Bobot Default</label>
                            <input type="number" step="0.01" class="form-control" name="bobot_default" id="edit_bobot_default" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editData(data) {
    document.getElementById('edit_id').value = data.id;
    document.getElementById('edit_izin_id').value = data.izin_id;
    document.getElementById('edit_nama_persyaratan').value = data.nama_persyaratan;
    document.getElementById('edit_wajib').value = data.wajib;
    document.getElementById('edit_contoh_nama_file').value = data.contoh_nama_file || '';
    document.getElementById('edit_ekstensi_diizinkan').value = data.ekstensi_diizinkan;
    document.getElementById('edit_bobot_default').value = data.bobot_default;
    document.getElementById('edit_prioritas_tampil').value = data.prioritas_tampil;

    new bootstrap.Modal(document.getElementById('modalEdit')).show();
}
</script>

<?php include BASE_PATH . 'includes/footer.php'; ?>
