<?php
require_once __DIR__ . '/../../config/config.php';
requireRole(['admin']);

$pageTitle = 'Kriteria TOPSIS - ' . APP_NAME;
$db = Database::getInstance()->getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_bobot'])) {
    validateCsrf();
    $total = 0;
    $kriteria = $_POST['kriteria'];

    foreach ($kriteria as $id => $data) {
        $total += (float)$data['bobot'];
    }

    if (abs($total - 1.000) > 0.001) {
        setFlashMessage('danger', 'Total bobot harus sama dengan 1.000 (sekarang: ' . $total . ')');
    } else {
        foreach ($kriteria as $id => $data) {
            $stmt = $db->prepare("UPDATE master_kriteria_topsis SET bobot = ? WHERE id = ?");
            $stmt->execute([(float)$data['bobot'], (int)$id]);
        }
        logAudit($_SESSION['user_id'], 'update', 'master_kriteria_topsis', 'Updated bobot TOPSIS');
        setFlashMessage('success', 'Bobot kriteria berhasil diperbarui');
    }
    redirect('master/kriteria');
}

$stmt = $db->query("SELECT * FROM master_kriteria_topsis ORDER BY kode_kriteria");
$data_kriteria = $stmt->fetchAll();

include BASE_PATH . 'includes/header.php';
?>

<div class="row mb-3">
    <div class="col-12">
        <h2><i class="bi bi-sliders"></i> Konfigurasi Kriteria TOPSIS</h2>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Kriteria & Bobot</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <?= csrfField() ?>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Kriteria</th>
                                    <th>Tipe</th>
                                    <th width="150">Bobot</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $total_bobot = 0;
                                foreach ($data_kriteria as $row):
                                    $total_bobot += $row['bobot'];
                                ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($row['kode_kriteria']) ?></strong></td>
                                    <td><?= htmlspecialchars($row['nama']) ?></td>
                                    <td>
                                        <?php if ($row['tipe'] == 'benefit'): ?>
                                            <span class="badge bg-success">Benefit</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Cost</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <input type="number" step="0.001" min="0" max="1"
                                               class="form-control"
                                               name="kriteria[<?= $row['id'] ?>][bobot]"
                                               value="<?= $row['bobot'] ?>"
                                               required>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot class="table-secondary">
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total Bobot:</strong></td>
                                    <td><strong id="total-bobot"><?= number_format($total_bobot, 3) ?></strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> <strong>Catatan:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Total bobot harus sama dengan <strong>1.000</strong></li>
                            <li><strong>Benefit</strong>: Semakin tinggi semakin baik (K1, K2, K4)</li>
                            <li><strong>Cost</strong>: Semakin rendah semakin baik (K3, K5)</li>
                        </ul>
                    </div>

                    <div class="text-end">
                        <button type="submit" name="update_bobot" class="btn btn-primary">
                            <i class="bi bi-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Detail Kriteria</h5>
            </div>
            <div class="card-body">
                <?php foreach ($data_kriteria as $row): ?>
                <div class="mb-3">
                    <h6><strong><?= $row['kode_kriteria'] ?>: <?= htmlspecialchars($row['nama']) ?></strong></h6>
                    <p class="mb-1"><small><?= htmlspecialchars($row['rumus_sumber_data']) ?></small></p>
                    <span class="badge <?= $row['tipe'] == 'benefit' ? 'bg-success' : 'bg-danger' ?>">
                        <?= ucfirst($row['tipe']) ?>
                    </span>
                </div>
                <hr>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header bg-warning text-dark">
                <h6 class="mb-0">Rekomendasi Bobot</h6>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <td>K1 (Kelengkapan)</td>
                        <td class="text-end"><strong>0.350</strong></td>
                    </tr>
                    <tr>
                        <td>K2 (Rasio Fuzzy Match)</td>
                        <td class="text-end"><strong>0.250</strong></td>
                    </tr>
                    <tr>
                        <td>K3 (Temuan)</td>
                        <td class="text-end"><strong>0.150</strong></td>
                    </tr>
                    <tr>
                        <td>K4 (Urgensi)</td>
                        <td class="text-end"><strong>0.150</strong></td>
                    </tr>
                    <tr>
                        <td>K5 (Usia)</td>
                        <td class="text-end"><strong>0.100</strong></td>
                    </tr>
                </table>
                <small class="text-muted">Ini adalah bobot default yang direkomendasikan</small>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('input[type="number"]').forEach(input => {
    input.addEventListener('input', function() {
        let total = 0;
        document.querySelectorAll('input[name^="kriteria"]').forEach(inp => {
            total += parseFloat(inp.value) || 0;
        });
        document.getElementById('total-bobot').textContent = total.toFixed(3);

        if (Math.abs(total - 1.000) > 0.001) {
            document.getElementById('total-bobot').style.color = 'red';
        } else {
            document.getElementById('total-bobot').style.color = 'green';
        }
    });
});
</script>

<?php include BASE_PATH . 'includes/footer.php'; ?>
