<?php
require_once __DIR__ . '/../../config/config.php';
requireRole(['admin']);

$pageTitle = 'Master Izin - ' . APP_NAME;
$db = Database::getInstance()->getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    validateCsrf();
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'add') {
            $stmt = $db->prepare("INSERT INTO master_izin (kode_izin, nama_izin, deskripsi, urgensi, status_aktif) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                sanitize($_POST['kode_izin']),
                sanitize($_POST['nama_izin']),
                sanitize($_POST['deskripsi']),
                (int)$_POST['urgensi'],
                (int)$_POST['status_aktif']
            ]);
            logAudit($_SESSION['user_id'], 'create', 'master_izin', 'Added: ' . $_POST['nama_izin']);
            setFlashMessage('success', 'Data izin berhasil ditambahkan');
        } elseif ($_POST['action'] == 'edit') {
            $stmt = $db->prepare("UPDATE master_izin SET kode_izin = ?, nama_izin = ?, deskripsi = ?, urgensi = ?, status_aktif = ? WHERE id = ?");
            $stmt->execute([
                sanitize($_POST['kode_izin']),
                sanitize($_POST['nama_izin']),
                sanitize($_POST['deskripsi']),
                (int)$_POST['urgensi'],
                (int)$_POST['status_aktif'],
                (int)$_POST['id']
            ]);
            logAudit($_SESSION['user_id'], 'update', 'master_izin', 'Updated: ' . $_POST['nama_izin']);
            setFlashMessage('success', 'Data izin berhasil diperbarui');
        }
        redirect('master/izin');
    }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $db->prepare("DELETE FROM master_izin WHERE id = ?");
    $stmt->execute([$id]);
    logAudit($_SESSION['user_id'], 'delete', 'master_izin', 'Deleted ID: ' . $id);
    setFlashMessage('success', 'Data izin berhasil dihapus');
    redirect('master/izin');
}

$data_izin = $db->query("SELECT * FROM master_izin ORDER BY kode_izin")->fetchAll();

include BASE_PATH . 'includes/header.php';
?>

<div class="row mb-3">
    <div class="col-md-6">
        <h2><i class="bi bi-clipboard-data"></i> Master Izin</h2>
    </div>
    <div class="col-md-6 text-end">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAdd">
            <i class="bi bi-plus-circle"></i> Tambah Izin
        </button>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="tableIzin">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Izin</th>
                        <th>Deskripsi</th>
                        <th>Urgensi</th>
                        <th>Status</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data_izin as $row): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($row['kode_izin']) ?></strong></td>
                        <td><?= htmlspecialchars($row['nama_izin']) ?></td>
                        <td><?= htmlspecialchars($row['deskripsi']) ?></td>
                        <td>
                            <?php for($i = 0; $i < $row['urgensi']; $i++): ?>
                                <i class="bi bi-star-fill text-warning"></i>
                            <?php endfor; ?>
                        </td>
                        <td>
                            <?php if ($row['status_aktif']): ?>
                                <span class="badge bg-success">Aktif</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick="editData(<?= htmlspecialchars(json_encode($row)) ?>)">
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
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <?= csrfField() ?>
                <input type="hidden" name="action" value="add">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Izin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kode Izin</label>
                        <input type="text" class="form-control" name="kode_izin" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Izin</label>
                        <input type="text" class="form-control" name="nama_izin" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Urgensi (1-5)</label>
                        <select class="form-select" name="urgensi" required>
                            <option value="1">1 - Sangat Rendah</option>
                            <option value="2">2 - Rendah</option>
                            <option value="3" selected>3 - Sedang</option>
                            <option value="4">4 - Tinggi</option>
                            <option value="5">5 - Sangat Tinggi</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status_aktif" required>
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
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
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <?= csrfField() ?>
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Izin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kode Izin</label>
                        <input type="text" class="form-control" name="kode_izin" id="edit_kode_izin" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Izin</label>
                        <input type="text" class="form-control" name="nama_izin" id="edit_nama_izin" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" id="edit_deskripsi" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Urgensi (1-5)</label>
                        <select class="form-select" name="urgensi" id="edit_urgensi" required>
                            <option value="1">1 - Sangat Rendah</option>
                            <option value="2">2 - Rendah</option>
                            <option value="3">3 - Sedang</option>
                            <option value="4">4 - Tinggi</option>
                            <option value="5">5 - Sangat Tinggi</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status_aktif" id="edit_status_aktif" required>
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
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
    document.getElementById('edit_kode_izin').value = data.kode_izin;
    document.getElementById('edit_nama_izin').value = data.nama_izin;
    document.getElementById('edit_deskripsi').value = data.deskripsi;
    document.getElementById('edit_urgensi').value = data.urgensi;
    document.getElementById('edit_status_aktif').value = data.status_aktif;

    new bootstrap.Modal(document.getElementById('modalEdit')).show();
}
</script>

<?php include BASE_PATH . 'includes/footer.php'; ?>
