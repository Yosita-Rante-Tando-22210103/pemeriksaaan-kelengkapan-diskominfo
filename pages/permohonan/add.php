<?php
require_once __DIR__ . '/../../config/config.php';
requireLogin();

$pageTitle = 'Tambah Permohonan - ' . APP_NAME;
$db = Database::getInstance()->getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    validateCsrf();
    $db->beginTransaction();

    try {
        $nik = $_POST['nik'];
        $nik_hash = hashNIK($nik);
        $nik_encrypted = encryptData($nik);
        $nik_partial = maskNIK($nik);

        $stmt = $db->prepare("INSERT INTO pemohon (nik_hash, nik_partial, nama, email, telp, alamat) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $nik_hash,
            $nik_partial,
            sanitize($_POST['nama']),
            sanitize($_POST['email']),
            sanitize($_POST['telp']),
            sanitize($_POST['alamat'])
        ]);
        $pemohon_id = $db->lastInsertId();

        $stmt = $db->prepare("INSERT INTO permohonan (pemohon_id, pemohon_nama, pemohon_nik_encrypted, izin_id, status) VALUES (?, ?, ?, ?, 'baru')");
        $stmt->execute([
            $pemohon_id,
            sanitize($_POST['nama']),
            $nik_encrypted,
            (int)$_POST['izin_id']
        ]);
        $permohonan_id = $db->lastInsertId();

        $upload_dir = UPLOAD_DIR . $permohonan_id . '/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        if (!empty($_FILES['files']['name'][0])) {
            foreach ($_FILES['files']['name'] as $key => $filename) {
                if ($_FILES['files']['error'][$key] == 0) {
                    $originalName = $_FILES['files']['name'][$key];
                    $tmpName = $_FILES['files']['tmp_name'][$key];
                    $fileSize = $_FILES['files']['size'][$key];
                    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

                    if (validateFileExtension($originalName, ALLOWED_EXTENSIONS)) {
                        $newFileName = generateFileName($originalName);
                        $filePath = $upload_dir . $newFileName;

                        if (move_uploaded_file($tmpName, $filePath)) {
                            $fileHash = hash_file('sha256', $filePath);

                            $stmt = $db->prepare("
                                INSERT INTO permohonan_file
                                (permohonan_id, nama_file_asli, path_file, mime, ekstensi, ukuran_byte, hash_sha256, hasil_verifikasi)
                                VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')
                            ");
                            $stmt->execute([
                                $permohonan_id,
                                $originalName,
                                $filePath,
                                $_FILES['files']['type'][$key],
                                $extension,
                                $fileSize,
                                $fileHash
                            ]);
                        }
                    }
                }
            }
        }

        require_once __DIR__ . '/../../modules/document_processor.php';
        $processor = new DocumentProcessor($db);
        $processor->processPermohonan($permohonan_id);

        $db->commit();

        logAudit($_SESSION['user_id'], 'create', 'permohonan', 'Created permohonan ID: ' . $permohonan_id);
        setFlashMessage('success', 'Permohonan berhasil dibuat');
        redirect('permohonan/detail/' . $permohonan_id);
    } catch (Exception $e) {
        $db->rollBack();
        setFlashMessage('danger', 'Gagal membuat permohonan: ' . $e->getMessage());
    }
}

$data_izin = $db->query("SELECT * FROM master_izin WHERE status_aktif = 1 ORDER BY nama_izin")->fetchAll();

include BASE_PATH . 'includes/header.php';
?>

<div class="row mb-3">
    <div class="col-12">
        <h2><i class="bi bi-file-earmark-plus"></i> Tambah Permohonan</h2>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data" id="formPermohonan">
            <?= csrfField() ?>
            <h5 class="mb-3">Data Pemohon</h5>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">NIK <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="nik" maxlength="16" pattern="[0-9]{16}" required>
                    <small class="text-muted">16 digit angka</small>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="nama" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Telepon</label>
                    <input type="tel" class="form-control" name="telp">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea class="form-control" name="alamat" rows="2"></textarea>
            </div>

            <hr>

            <h5 class="mb-3">Data Permohonan</h5>

            <div class="mb-3">
                <label class="form-label">Jenis Izin <span class="text-danger">*</span></label>
                <select class="form-select" name="izin_id" id="izin_id" required>
                    <option value="">-- Pilih Jenis Izin --</option>
                    <?php foreach ($data_izin as $izin): ?>
                        <option value="<?= $izin['id'] ?>"><?= htmlspecialchars($izin['nama_izin']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div id="persyaratan_info" class="alert alert-info d-none">
                <h6>Persyaratan:</h6>
                <ul id="persyaratan_list"></ul>
            </div>

            <div class="mb-3">
                <label class="form-label">Upload Dokumen <span class="text-danger">*</span></label>
                <input type="file" class="form-control" name="files[]" multiple required accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                <small class="text-muted">
                    Format yang diizinkan: PDF, JPG, PNG, DOC, DOCX (Maks. <?= formatBytes(MAX_FILE_SIZE) ?> per file)
                </small>
            </div>

            <div class="alert alert-warning">
                <i class="bi bi-info-circle"></i> <strong>Petunjuk Penamaan File:</strong>
                <ul class="mb-0 mt-2">
                    <li>Gunakan format: <code>NIK_NamaJenisDokumen.pdf</code></li>
                    <li>Contoh: <code>1234567890123456_KTP.pdf</code></li>
                    <li>Sistem akan otomatis mencocokkan file dengan persyaratan menggunakan fuzzy matching</li>
                </ul>
            </div>

            <div class="text-end">
                <a href="<?= url('permohonan') ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Permohonan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('izin_id').addEventListener('change', function() {
    const izinId = this.value;
    if (!izinId) {
        document.getElementById('persyaratan_info').classList.add('d-none');
        return;
    }

    fetch('<?= url('api/persyaratan') ?>?izin_id=' + izinId)
        .then(response => response.json())
        .then(data => {
            const list = document.getElementById('persyaratan_list');
            list.innerHTML = '';

            data.forEach(item => {
                const li = document.createElement('li');
                li.innerHTML = `<strong>${item.nama_persyaratan}</strong> ${item.wajib ? '<span class="badge bg-danger">Wajib</span>' : '<span class="badge bg-secondary">Opsional</span>'}`;
                if (item.contoh_nama_file) {
                    li.innerHTML += ` - Contoh: <code>${item.contoh_nama_file}</code>`;
                }
                list.appendChild(li);
            });

            document.getElementById('persyaratan_info').classList.remove('d-none');
        });
});
</script>

<?php include BASE_PATH . 'includes/footer.php'; ?>
