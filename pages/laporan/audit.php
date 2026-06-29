<?php
require_once __DIR__ . '/../../config/config.php';
requireRole(['admin']);

$pageTitle = 'Audit Log - ' . APP_NAME;
$db = Database::getInstance()->getConnection();

$where = "WHERE 1=1";
$params = [];

if (isset($_GET['actor']) && !empty($_GET['actor'])) {
    $where .= " AND al.actor = ?";
    $params[] = (int)$_GET['actor'];
}

if (isset($_GET['aksi']) && !empty($_GET['aksi'])) {
    $where .= " AND al.aksi LIKE ?";
    $params[] = '%' . $_GET['aksi'] . '%';
}

if (isset($_GET['tanggal_dari']) && !empty($_GET['tanggal_dari'])) {
    $where .= " AND DATE(al.timestamp) >= ?";
    $params[] = $_GET['tanggal_dari'];
}

if (isset($_GET['tanggal_sampai']) && !empty($_GET['tanggal_sampai'])) {
    $where .= " AND DATE(al.timestamp) <= ?";
    $params[] = $_GET['tanggal_sampai'];
}

$stmt = $db->prepare("
    SELECT al.*, u.nama as actor_nama, u.email as actor_email
    FROM audit_log al
    LEFT JOIN users u ON u.id = al.actor
    $where
    ORDER BY al.timestamp DESC
    LIMIT 100
");
$stmt->execute($params);
$data_audit = $stmt->fetchAll();

$stmt = $db->query("SELECT id, nama, email FROM users ORDER BY nama");
$data_users = $stmt->fetchAll();

include BASE_PATH . 'includes/header.php';
?>

<div class="row mb-3">
    <div class="col-12">
        <h2><i class="bi bi-clock-history"></i> Audit Log</h2>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">
        <h6 class="mb-0">Filter</h6>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-3">
                <label class="form-label">User</label>
                <select class="form-select" name="actor">
                    <option value="">Semua User</option>
                    <?php foreach ($data_users as $user): ?>
                        <option value="<?= $user['id'] ?>" <?= isset($_GET['actor']) && $_GET['actor'] == $user['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($user['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Aksi</label>
                <input type="text" class="form-control" name="aksi" value="<?= $_GET['aksi'] ?? '' ?>" placeholder="login, create, update, dll">
            </div>
            <div class="col-md-2">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" class="form-control" name="tanggal_dari" value="<?= $_GET['tanggal_dari'] ?? '' ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" class="form-control" name="tanggal_sampai" value="<?= $_GET['tanggal_sampai'] ?? '' ?>">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="bi bi-search"></i> Filter
                </button>
                <a href="<?= url('laporan/audit') ?>" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Timestamp</th>
                        <th>User</th>
                        <th>Aksi</th>
                        <th>Target</th>
                        <th>Detail</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data_audit)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Tidak ada data audit log</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($data_audit as $row): ?>
                        <tr>
                            <td><small><?= formatTanggal($row['timestamp']) ?></small></td>
                            <td>
                                <?php if ($row['actor_nama']): ?>
                                    <small><?= htmlspecialchars($row['actor_nama']) ?></small>
                                <?php else: ?>
                                    <small class="text-muted">System</small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php
                                $aksi_badge = [
                                    'login' => 'success',
                                    'logout' => 'secondary',
                                    'create' => 'primary',
                                    'update' => 'warning',
                                    'delete' => 'danger',
                                    'topsis_run' => 'info'
                                ];
                                $badge_color = 'secondary';
                                foreach ($aksi_badge as $key => $color) {
                                    if (stripos($row['aksi'], $key) !== false) {
                                        $badge_color = $color;
                                        break;
                                    }
                                }
                                ?>
                                <span class="badge bg-<?= $badge_color ?>"><?= htmlspecialchars($row['aksi']) ?></span>
                            </td>
                            <td><small><?= htmlspecialchars($row['target'] ?? '-') ?></small></td>
                            <td><small class="text-muted"><?= htmlspecialchars($row['detail'] ?? '-') ?></small></td>
                            <td><small><code><?= htmlspecialchars($row['ip']) ?></code></small></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if (count($data_audit) >= 100): ?>
            <div class="alert alert-info mt-3">
                <i class="bi bi-info-circle"></i> Menampilkan 100 log terakhir. Gunakan filter untuk pencarian spesifik.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include BASE_PATH . 'includes/footer.php'; ?>
