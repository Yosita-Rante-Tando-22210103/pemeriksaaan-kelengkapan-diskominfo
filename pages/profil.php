<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

$pageTitle = 'Profil - ' . APP_NAME;
$db = Database::getInstance()->getConnection();

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    validateCsrf();
    if (isset($_POST['update_profil'])) {
        $stmt = $db->prepare("UPDATE users SET nama = ?, email = ? WHERE id = ?");
        $stmt->execute([
            sanitize($_POST['nama']),
            sanitize($_POST['email']),
            $user_id
        ]);

        $_SESSION['user_nama'] = $_POST['nama'];
        $_SESSION['user_email'] = $_POST['email'];

        logAudit($user_id, 'update_profile', 'users', 'Updated own profile');
        setFlashMessage('success', 'Profil berhasil diperbarui');
        redirect('profil');
    }

    if (isset($_POST['change_password'])) {
        $old_password = $_POST['old_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        $stmt = $db->prepare("SELECT password_hash FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();

        if (!password_verify($old_password, $user['password_hash'])) {
            setFlashMessage('danger', 'Password lama salah');
        } elseif ($new_password !== $confirm_password) {
            setFlashMessage('danger', 'Password baru tidak cocok');
        } elseif (strlen($new_password) < 6) {
            setFlashMessage('danger', 'Password minimal 6 karakter');
        } else {
            $stmt = $db->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
            $stmt->execute([
                password_hash($new_password, PASSWORD_DEFAULT),
                $user_id
            ]);

            logAudit($user_id, 'change_password', 'users', 'Changed own password');
            setFlashMessage('success', 'Password berhasil diubah');
        }
        redirect('profil');
    }
}

$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

include BASE_PATH . 'includes/header.php';
?>

<div class="row mb-3">
    <div class="col-12">
        <h2><i class="bi bi-person-circle"></i> Profil Saya</h2>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Informasi Akun</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <?= csrfField() ?>
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" name="nama" value="<?= htmlspecialchars($user['nama']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <input type="text" class="form-control" value="<?= ucfirst($user['role']) ?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Last Login</label>
                        <input type="text" class="form-control" value="<?= $user['last_login'] ? formatTanggal($user['last_login']) : 'Belum pernah login' ?>" disabled>
                    </div>
                    <button type="submit" name="update_profil" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">Ubah Password</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <?= csrfField() ?>
                    <div class="mb-3">
                        <label class="form-label">Password Lama</label>
                        <input type="password" class="form-control" name="old_password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" class="form-control" name="new_password" minlength="6" required>
                        <small class="text-muted">Minimal 6 karakter</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" class="form-control" name="confirm_password" minlength="6" required>
                    </div>
                    <button type="submit" name="change_password" class="btn btn-warning">
                        <i class="bi bi-key"></i> Ubah Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include BASE_PATH . 'includes/footer.php'; ?>
