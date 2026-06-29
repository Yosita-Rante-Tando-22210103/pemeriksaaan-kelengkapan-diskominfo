<?php
require_once __DIR__ . '/../../config/config.php';

$pageTitle = 'Tentang Kami - ' . APP_NAME;
include BASE_PATH . 'includes/public_header.php';
?>

<!-- Hero Section -->
<section class="page-hero">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <span class="badge bg-white text-primary px-3 py-2 mb-3 fw-semibold">
                    <i class="bi bi-building"></i> Tentang Kami
                </span>
                <h1 class="text-white fw-bold mb-3">Mengenal Lebih Dekat</h1>
                <p class="text-white-50 lead">
                    Sistem Pemeriksaan Kelengkapan Dokumen Perizinan yang dikembangkan untuk
                    <?= INSTITUTION ?>
                </p>
            </div>
        </div>
    </div>
    <div class="hero-wave">
        <svg viewBox="0 0 1440 120" preserveAspectRatio="none">
            <path d="M0,60 C360,120 720,0 1080,60 C1260,90 1380,80 1440,60 L1440,120 L0,120 Z" fill="#ffffff"/>
        </svg>
    </div>
</section>

<!-- About Institution -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="about-image-card">
                    <div class="about-icon-large">
                        <i class="bi bi-building"></i>
                    </div>
                    <div class="about-badge">
                        <span class="badge bg-primary px-3 py-2">Kota Tomohon</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 mb-2">Institusi</span>
                <h2 class="fw-bold"><?= INSTITUTION ?></h2>
                <p class="text-muted">
                    Dinas Komunikasi dan Informatika (Kominfo) Kota Tomohon merupakan instansi pemerintah yang
                    bertanggung jawab dalam bidang komunikasi, informatika, statistik, dan persandian di lingkungan
                    Pemerintah Kota Tomohon, Provinsi Sulawesi Utara.
                </p>
                <p class="text-muted">
                    Dalam upaya meningkatkan pelayanan publik dan efisiensi administrasi, Dinas Kominfo
                    mengembangkan sistem berbasis teknologi informasi untuk mempermudah proses perizinan
                    yang berkaitan dengan bidang komunikasi dan informatika.
                </p>
                <div class="d-flex gap-4 mt-4">
                    <div>
                        <h4 class="fw-bold text-primary mb-0">24/7</h4>
                        <small class="text-muted">Layanan Online</small>
                    </div>
                    <div class="vr"></div>
                    <div>
                        <h4 class="fw-bold text-primary mb-0">Modern</h4>
                        <small class="text-muted">Teknologi Web</small>
                    </div>
                    <div class="vr"></div>
                    <div>
                        <h4 class="fw-bold text-primary mb-0">Aman</h4>
                        <small class="text-muted">Enkripsi Data</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About System -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 order-lg-2">
                <div class="about-image-card">
                    <div class="about-icon-large text-success">
                        <i class="bi bi-gear-wide-connected"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 order-lg-1">
                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 mb-2">Tentang Sistem</span>
                <h2 class="fw-bold">Apa itu <?= APP_SHORT_NAME ?>?</h2>
                <p class="text-muted">
                    <strong><?= APP_NAME ?></strong> (<?= APP_SHORT_NAME ?>) adalah
                    sistem informasi berbasis web yang dirancang untuk membantu proses pemeriksaan kelengkapan
                    dokumen perizinan secara otomatis dan sistematis.
                </p>
                <p class="text-muted">
                    Sistem ini menggunakan dua metode utama:
                </p>
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex align-items-start gap-3">
                        <div class="flex-shrink-0">
                            <div class="rounded-circle bg-primary bg-opacity-10 p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                <i class="bi bi-1-circle text-primary"></i>
                            </div>
                        </div>
                        <div>
                            <strong>Fuzzy String Matching</strong>
                            <p class="text-muted mb-0 small">Mencocokkan nama file dokumen dengan persyaratan perizinan menggunakan algoritma kesamaan string.</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <div class="flex-shrink-0">
                            <div class="rounded-circle bg-primary bg-opacity-10 p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                <i class="bi bi-2-circle text-primary"></i>
                            </div>
                        </div>
                        <div>
                            <strong>TOPSIS</strong>
                            <p class="text-muted mb-0 small">Merangking permohonan berdasarkan multi-kriteria untuk menentukan prioritas pemrosesan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Vision & Mission -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 mb-2">Visi & Misi</span>
            <h2 class="fw-bold">Tujuan Pengembangan Sistem</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="vision-card h-100">
                    <div class="vision-icon">
                        <i class="bi bi-eye"></i>
                    </div>
                    <h4 class="fw-bold">Visi</h4>
                    <p class="text-muted">
                        Mewujudkan pelayanan perizinan yang transparan, efisien, dan akuntabel melalui
                        pemanfaatan teknologi informasi yang tepat guna di lingkungan Pemerintah Kota Tomohon.
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="vision-card h-100">
                    <div class="vision-icon bg-success-subtle text-success">
                        <i class="bi bi-bullseye"></i>
                    </div>
                    <h4 class="fw-bold">Misi</h4>
                    <ul class="text-muted mission-list">
                        <li>Mempercepat proses verifikasi kelengkapan dokumen perizinan</li>
                        <li>Meminimalisir kesalahan manual dalam pemeriksaan dokumen</li>
                        <li>Memberikan prioritas pemrosesan yang objektif dan terukur</li>
                        <li>Meningkatkan transparansi dan akuntabilitas pelayanan</li>
                        <li>Menjamin keamanan data pemohon dengan teknologi enkripsi</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Key Features Grid -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 mb-2">Keunggulan</span>
            <h2 class="fw-bold">Keunggulan Sistem Kami</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4 col-6">
                <div class="advantage-card text-center">
                    <i class="bi bi-speedometer2 text-primary"></i>
                    <h6 class="fw-bold mt-3">Proses Cepat</h6>
                    <p class="text-muted small mb-0">Verifikasi dokumen dilakukan dalam hitungan detik.</p>
                </div>
            </div>
            <div class="col-md-4 col-6">
                <div class="advantage-card text-center">
                    <i class="bi bi-bullseye text-success"></i>
                    <h6 class="fw-bold mt-3">Akurat</h6>
                    <p class="text-muted small mb-0">Algoritma cerdas memastikan akurasi pencocokan tinggi.</p>
                </div>
            </div>
            <div class="col-md-4 col-6">
                <div class="advantage-card text-center">
                    <i class="bi bi-phone text-info"></i>
                    <h6 class="fw-bold mt-3">Responsif</h6>
                    <p class="text-muted small mb-0">Dapat diakses dari perangkat desktop maupun mobile.</p>
                </div>
            </div>
            <div class="col-md-4 col-6">
                <div class="advantage-card text-center">
                    <i class="bi bi-shield-lock text-danger"></i>
                    <h6 class="fw-bold mt-3">Aman</h6>
                    <p class="text-muted small mb-0">Data dilindungi dengan enkripsi dan proteksi berlapis.</p>
                </div>
            </div>
            <div class="col-md-4 col-6">
                <div class="advantage-card text-center">
                    <i class="bi bi-journal-text text-warning"></i>
                    <h6 class="fw-bold mt-3">Audit Trail</h6>
                    <p class="text-muted small mb-0">Setiap aktivitas tercatat untuk transparansi.</p>
                </div>
            </div>
            <div class="col-md-4 col-6">
                <div class="advantage-card text-center">
                    <i class="bi bi-bar-chart-line text-purple"></i>
                    <h6 class="fw-bold mt-3">Laporan</h6>
                    <p class="text-muted small mb-0">Laporan analitik yang komprehensif dan ekspor data.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container text-center">
        <h2 class="fw-bold text-white mb-3">Tertarik Menggunakan Sistem Ini?</h2>
        <p class="text-white-50 mx-auto mb-4" style="max-width: 500px;">
            Pelajari lebih lanjut tentang algoritma yang digunakan atau langsung masuk ke sistem.
        </p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="<?= url('algoritma') ?>" class="btn btn-outline-light btn-lg px-4">
                <i class="bi bi-book me-2"></i>Pelajari Algoritma
            </a>
            <a href="<?= url('login') ?>" class="btn btn-light btn-lg px-4 fw-semibold">
                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk Sistem
            </a>
        </div>
    </div>
</section>

<?php include BASE_PATH . 'includes/public_footer.php'; ?>
