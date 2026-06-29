<?php
require_once __DIR__ . '/../../config/config.php';
requireRole(['admin']);

$pageTitle = 'Kelola User - ' . APP_NAME;
$db = Database::getInstance()->getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    validateCsrf();
    if ($_POST['action'] == 'add') {
        $stmt = $db->prepare("INSERT INTO users (nama, email, role, password_hash) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            sanitize($_POST['nama']),
            sanitize($_POST['email']),
            sanitize($_POST['role']),
            password_hash($_POST['password'], PASSWORD_DEFAULT)
        ]);
        setFlashMessage('success', 'User berhasil ditambahkan');
    } elseif ($_POST['action'] == 'edit') {
        if (!empty($_POST['password'])) {
            $stmt = $db->prepare("UPDATE users SET nama = ?, email = ?, role = ?, password_hash = ? WHERE id = ?");
            $stmt->execute([
                sanitize($_POST['nama']),
                sanitize($_POST['email']),
                sanitize($_POST['role']),
                password_hash($_POST['password'], PASSWORD_DEFAULT),
                (int)$_POST['id']
            ]);
        } else {
            $stmt = $db->prepare("UPDATE users SET nama = ?, email = ?, role = ? WHERE id = ?");
            $stmt->execute([
                sanitize($_POST['nama']),
                sanitize($_POST['email']),
                sanitize($_POST['role']),
                (int)$_POST['id']
            ]);
        }
        setFlashMessage('success', 'User berhasil diperbarui');
    }
    redirect('users');
}

if (isset($_GET['toggle_status'])) {
    $id = (int)$_GET['toggle_status'];
    $stmt = $db->prepare("UPDATE users SET status_aktif = 1 - status_aktif WHERE id = ?");
    $stmt->execute([$id]);
    setFlashMessage('success', 'Status user berhasil diubah');
    redirect('users');
}

$stmt = $db->query("SELECT * FROM users ORDER BY role, nama");
$data_users = $stmt->fetchAll();

include BASE_PATH . 'includes/header.php';
?>

<div class="row mb-3">
    <div class="col-md-6">
        <h2><i class="bi bi-people"></i> Kelola User</h2>
    </div>
    <div class="col-md-6 text-end">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAdd">
            <i class="bi bi-plus-circle"></i> Tambah User
        </button>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Last Login</th>
                        <th>Status</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data_users as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td>
                            <?php
                            $role_badge = ['admin' => 'danger', 'verifikator' => 'warning', 'frontdesk' => 'info'];
                            ?>
                            <span class="badge bg-<?= $role_badge[$row['role']] ?? 'secondary' ?>">
                                <?= ucfirst($row['role']) ?>
                            </span>
                        </td>
                        <td><small><?= $row['last_login'] ? formatTanggal($row['last_login'], 'd/m/Y H:i') : '-' ?></small></td>
                        <td>
                            <?php if ($row['status_aktif']): ?>
                                <span class="badge bg-success">Aktif</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick='editData(<?= json_encode($row) ?>)'>
                                <i class="bi bi-pencil"></i>
                            </button>
                            <a href="?toggle_status=<?= $row['id'] ?>" class="btn btn-sm btn-secondary">
                                <i class="bi bi-toggle-on"></i>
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
                    <h5 class="modal-title">Tambah User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" class="form-control" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select class="form-select" name="role" required>
                            <option value="frontdesk">Front Desk</option>
                            <option value="verifikator">Verifikator</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" minlength="6" required>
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
                    <h5 class="modal-title">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" class="form-control" name="nama" id="edit_nama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" id="edit_email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select class="form-select" name="role" id="edit_role" required>
                            <option value="frontdesk">Front Desk</option>
                            <option value="verifikator">Verifikator</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" class="form-control" name="password" minlength="6">
                        <small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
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
    document.getElementById('edit_nama').value = data.nama;
    document.getElementById('edit_email').value = data.email;
    document.getElementById('edit_role').value = data.role;
    new bootstrap.Modal(document.getElementById('modalEdit')).show();
}
</script>

<?php include BASE_PATH . 'includes/footer.php'; ?>
