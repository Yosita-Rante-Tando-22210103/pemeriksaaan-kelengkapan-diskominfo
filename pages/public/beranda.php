<?php
require_once __DIR__ . '/../../config/config.php';

$pageTitle = APP_NAME . ' - ' . INSTITUTION;
include BASE_PATH . 'includes/public_header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-particles" id="particles"></div>
    <div class="container position-relative">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-6">
                <span class="badge bg-white text-primary px-3 py-2 mb-3 fw-semibold">
                    <i class="bi bi-stars"></i> Sistem Berbasis Web
                </span>
                <h1 class="hero-title">
                    Pemeriksaan<br>
                    <span class="gradient-text">Kelengkapan Dokumen</span><br>
                    Perizinan
                </h1>
                <p class="hero-subtitle">
                    Sistem cerdas untuk memverifikasi kelengkapan dokumen perizinan secara otomatis
                    menggunakan metode <strong>TOPSIS</strong> dan <strong>Fuzzy String Matching</strong>
                    di <?= INSTITUTION ?>.
                </p>
            </div>
            <div class="col-lg-6 text-center d-none d-lg-block">
                <div class="hero-illustration">
                    <div class="floating-card card-1">
                        <i class="bi bi-file-earmark-check"></i>
                        <span>Dokumen Terverifikasi</span>
                    </div>
                    <div class="floating-card card-2">
                        <i class="bi bi-calculator"></i>
                        <span>Analisis TOPSIS</span>
                    </div>
                    <div class="floating-card card-3">
                        <i class="bi bi-shield-check"></i>
                        <span>Validasi Aman</span>
                    </div>
                    <div class="hero-circle"></div>
                    <div class="hero-icon-main">
                        <i class="bi bi-file-earmark-ruled"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="hero-wave">
        <svg viewBox="0 0 1440 120" preserveAspectRatio="none">
            <path d="M0,60 C360,120 720,0 1080,60 C1260,90 1380,80 1440,60 L1440,120 L0,120 Z" fill="#ffffff"/>
        </svg>
    </div>
</section>

<!-- Stats Section -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-6 col-md-3">
                <div class="stat-card text-center">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                    <h3 class="stat-number" data-count="5">5</h3>
                    <p class="stat-label">Jenis Perizinan</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card text-center">
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <h3 class="stat-number" data-count="2">2</h3>
                    <p class="stat-label">Algoritma Aktif</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card text-center">
                    <div class="stat-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-speedometer2"></i>
                    </div>
                    <h3 class="stat-number" data-count="5">5</h3>
                    <p class="stat-label">Kriteria TOPSIS</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card text-center">
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <h3 class="stat-number">24/7</h3>
                    <p class="stat-label">Layanan Online</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5 bg-light" id="fitur">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 mb-2">Fitur Unggulan</span>
            <h2 class="fw-bold">Mengapa Menggunakan <?= APP_SHORT_NAME ?>?</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">
                Sistem kami dirancang untuk mempermudah dan mempercepat proses pemeriksaan kelengkapan dokumen perizinan.
            </p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card h-100">
                    <div class="feature-icon-wrapper">
                        <div class="feature-icon">
                            <i class="bi bi-robot"></i>
                        </div>
                    </div>
                    <h5 class="fw-bold mt-4">Verifikasi Otomatis</h5>
                    <p class="text-muted">
                        Dokumen yang diunggah akan diverifikasi secara otomatis menggunakan algoritma
                        Fuzzy String Matching untuk mencocokkan dengan persyaratan yang berlaku.
                    </p>
                    <ul class="feature-list">
                        <li><i class="bi bi-check2 text-success"></i> Pencocokan nama file cerdas</li>
                        <li><i class="bi bi-check2 text-success"></i> Kamus sinonim fleksibel</li>
                        <li><i class="bi bi-check2 text-success"></i> Threshold kecocokan yang dapat diatur</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card h-100">
                    <div class="feature-icon-wrapper">
                        <div class="feature-icon bg-success-subtle text-success">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>
                    </div>
                    <h5 class="fw-bold mt-4">Analisis TOPSIS</h5>
                    <p class="text-muted">
                        Prioritas permohonan ditentukan menggunakan metode TOPSIS untuk menghasilkan
                        perangkingan yang objektif berdasarkan 5 kriteria terukur.
                    </p>
                    <ul class="feature-list">
                        <li><i class="bi bi-check2 text-success"></i> 5 kriteria penilaian</li>
                        <li><i class="bi bi-check2 text-success"></i> Perangkingan otomatis</li>
                        <li><i class="bi bi-check2 text-success"></i> Bobot yang dapat disesuaikan</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card h-100">
                    <div class="feature-icon-wrapper">
                        <div class="feature-icon bg-danger-subtle text-danger">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                    </div>
                    <h5 class="fw-bold mt-4">Keamanan Data</h5>
                    <p class="text-muted">
                        Data sensitif pemohon dilindungi dengan enkripsi AES-256-CBC dan
                        mekanisme keamanan berlapis sesuai standar keamanan web modern.
                    </p>
                    <ul class="feature-list">
                        <li><i class="bi bi-check2 text-success"></i> Enkripsi AES-256-CBC</li>
                        <li><i class="bi bi-check2 text-success"></i> Proteksi CSRF</li>
                        <li><i class="bi bi-check2 text-success"></i> Audit trail lengkap</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="py-5" id="cara-kerja">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 mb-2">Alur Proses</span>
            <h2 class="fw-bold">Bagaimana Cara Kerjanya?</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">
                Proses pemeriksaan dokumen dilakukan secara sistematis dalam beberapa tahapan.
            </p>
        </div>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="step-card text-center">
                    <div class="step-number">1</div>
                    <div class="step-icon">
                        <i class="bi bi-cloud-arrow-up"></i>
                    </div>
                    <h6 class="fw-bold mt-3">Upload Dokumen</h6>
                    <p class="text-muted small">Pemohon mengunggah berkas-berkas persyaratan perizinan ke dalam sistem.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="step-card text-center">
                    <div class="step-number">2</div>
                    <div class="step-icon">
                        <i class="bi bi-search"></i>
                    </div>
                    <h6 class="fw-bold mt-3">Verifikasi Otomatis</h6>
                    <p class="text-muted small">Sistem mencocokkan dokumen dengan persyaratan menggunakan Fuzzy String Matching.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="step-card text-center">
                    <div class="step-number">3</div>
                    <div class="step-icon">
                        <i class="bi bi-calculator"></i>
                    </div>
                    <h6 class="fw-bold mt-3">Analisis TOPSIS</h6>
                    <p class="text-muted small">Permohonan dianalisis dan dirangking berdasarkan 5 kriteria menggunakan metode TOPSIS.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="step-card text-center">
                    <div class="step-number">4</div>
                    <div class="step-icon">
                        <i class="bi bi-clipboard-check"></i>
                    </div>
                    <h6 class="fw-bold mt-3">Hasil & Keputusan</h6>
                    <p class="text-muted small">Verifikator meninjau hasil analisis dan membuat keputusan akhir atas permohonan.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Technology Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 mb-2">Teknologi</span>
                <h2 class="fw-bold">Dibangun dengan Teknologi Modern</h2>
                <p class="text-muted">
                    Sistem ini dikembangkan menggunakan teknologi web terkini untuk memastikan
                    performa, keamanan, dan kemudahan penggunaan yang optimal.
                </p>
                <div class="row g-3 mt-3">
                    <div class="col-6">
                        <div class="tech-item">
                            <i class="bi bi-filetype-php text-primary"></i>
                            <div>
                                <strong>PHP 8.2+</strong>
                                <small class="text-muted d-block">Backend Engine</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="tech-item">
                            <i class="bi bi-database text-info"></i>
                            <div>
                                <strong>MySQL/MariaDB</strong>
                                <small class="text-muted d-block">Database Server</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="tech-item">
                            <i class="bi bi-bootstrap text-purple"></i>
                            <div>
                                <strong>Bootstrap 5</strong>
                                <small class="text-muted d-block">UI Framework</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="tech-item">
                            <i class="bi bi-lock text-success"></i>
                            <div>
                                <strong>AES-256</strong>
                                <small class="text-muted d-block">Encryption</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="tech-showcase">
                    <div class="code-preview">
                        <div class="code-header">
                            <span class="code-dot red"></span>
                            <span class="code-dot yellow"></span>
                            <span class="code-dot green"></span>
                            <span class="code-title">document_processor.php</span>
                        </div>
                        <div class="code-body">
                            <code>
<span class="code-keyword">function</span> <span class="code-func">fuzzyMatch</span>(<span class="code-var">$filename</span>, <span class="code-var">$keywords</span>) {<br>
&nbsp;&nbsp;<span class="code-keyword">foreach</span> (<span class="code-var">$keywords</span> <span class="code-keyword">as</span> <span class="code-var">$keyword</span>) {<br>
&nbsp;&nbsp;&nbsp;&nbsp;<span class="code-var">$similarity</span> = <span class="code-func">similarText</span>(<br>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="code-var">$filename</span>, <span class="code-var">$keyword</span><br>
&nbsp;&nbsp;&nbsp;&nbsp;);<br>
&nbsp;&nbsp;&nbsp;&nbsp;<span class="code-keyword">if</span> (<span class="code-var">$similarity</span> >= <span class="code-var">$threshold</span>)<br>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="code-keyword">return</span> <span class="code-var">$bestMatch</span>;<br>
&nbsp;&nbsp;}<br>
}
                            </code>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container text-center">
        <h2 class="fw-bold text-white mb-3">Siap Untuk Memulai?</h2>
        <p class="text-white-50 mx-auto mb-4" style="max-width: 500px;">
            Akses sistem untuk mengelola dan memverifikasi dokumen perizinan secara efisien.
        </p>
        <?php if (isLoggedIn()): ?>
        <a href="<?= url('dashboard') ?>" class="btn btn-light btn-lg px-5 fw-semibold">
            <i class="bi bi-speedometer2 me-2"></i>Buka Dashboard
        </a>
        <?php else: ?>
        <a href="<?= url('login') ?>" class="btn btn-light btn-lg px-5 fw-semibold">
            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Sistem
        </a>
        <?php endif; ?>
    </div>
</section>

<?php include BASE_PATH . 'includes/public_footer.php'; ?>
