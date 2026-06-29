<?php
require_once __DIR__ . '/../../config/config.php';

$pageTitle = 'Algoritma - ' . APP_NAME;
include BASE_PATH . 'includes/public_header.php';
?>

<!-- Hero Section -->
<section class="page-hero">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <span class="badge bg-white text-primary px-3 py-2 mb-3 fw-semibold">
                    <i class="bi bi-cpu"></i> Algoritma
                </span>
                <h1 class="text-white fw-bold mb-3">Algoritma yang Digunakan</h1>
                <p class="text-white-50 lead">
                    Memahami metode TOPSIS dan Fuzzy String Matching yang menjadi
                    inti dari sistem pemeriksaan dokumen perizinan.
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

<!-- Overview -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="text-center mb-5">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 mb-2">Gambaran Umum</span>
                    <h2 class="fw-bold">Dua Algoritma, Satu Tujuan</h2>
                    <p class="text-muted mx-auto" style="max-width: 700px;">
                        Sistem ini menggabungkan dua metode yang saling melengkapi untuk menghasilkan
                        pemeriksaan dokumen yang akurat dan perangkingan permohonan yang objektif.
                    </p>
                </div>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="algo-overview-card h-100">
                            <div class="algo-badge">Algoritma 1</div>
                            <h4 class="fw-bold mt-3"><i class="bi bi-braces text-primary me-2"></i>Fuzzy String Matching</h4>
                            <p class="text-muted">
                                Digunakan untuk mencocokkan nama file dokumen yang diunggah pemohon dengan
                                nama persyaratan yang ada di database. Menggunakan perhitungan kesamaan string
                                untuk mengatasi perbedaan penamaan file.
                            </p>
                            <div class="algo-tag">
                                <span class="badge bg-primary bg-opacity-10 text-primary">Pencocokan Dokumen</span>
                                <span class="badge bg-primary bg-opacity-10 text-primary">Toleransi Kesalahan</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="algo-overview-card h-100">
                            <div class="algo-badge bg-success">Algoritma 2</div>
                            <h4 class="fw-bold mt-3"><i class="bi bi-graph-up text-success me-2"></i>TOPSIS</h4>
                            <p class="text-muted">
                                <em>Technique for Order of Preference by Similarity to Ideal Solution</em> &mdash;
                                metode pengambilan keputusan multi-kriteria untuk merangking permohonan
                                berdasarkan kedekatan dengan solusi ideal.
                            </p>
                            <div class="algo-tag">
                                <span class="badge bg-success bg-opacity-10 text-success">Multi-Kriteria</span>
                                <span class="badge bg-success bg-opacity-10 text-success">Perangkingan</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Fuzzy String Matching Section -->
<section class="py-5 bg-light" id="fuzzy">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="text-center mb-5">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 mb-2">Algoritma 1</span>
                    <h2 class="fw-bold">Fuzzy String Matching</h2>
                    <p class="text-muted mx-auto" style="max-width: 600px;">
                        Teknik pencocokan string yang toleran terhadap perbedaan penulisan,
                        menggunakan dua metode perhitungan kesamaan.
                    </p>
                </div>

                <!-- Why Fuzzy -->
                <div class="algo-content-card mb-4">
                    <h5 class="fw-bold"><i class="bi bi-question-circle text-primary me-2"></i>Mengapa Fuzzy Matching?</h5>
                    <p class="text-muted">
                        Ketika pemohon mengunggah dokumen, nama file sering kali tidak persis sama dengan nama persyaratan di database.
                        Misalnya, persyaratan bernama <strong>"Surat Permohonan"</strong> tetapi pemohon mengunggah file bernama
                        <strong>"surat_permohonan_izin.pdf"</strong> atau <strong>"Permohonan Izin.pdf"</strong>.
                    </p>
                    <p class="text-muted mb-0">
                        Fuzzy String Matching memungkinkan sistem mengenali bahwa file-file tersebut merujuk pada persyaratan yang sama,
                        meskipun namanya tidak identik.
                    </p>
                </div>

                <!-- Two Methods -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="algo-method-card h-100">
                            <h5 class="fw-bold"><i class="bi bi-rulers text-info me-2"></i>Levenshtein Distance</h5>
                            <p class="text-muted">
                                Menghitung jumlah minimum operasi (insert, delete, replace) yang diperlukan
                                untuk mengubah satu string menjadi string lainnya.
                            </p>
                            <div class="formula-box">
                                <small class="text-muted d-block mb-2">Formula Similarity:</small>
                                <div class="formula">
                                    Similarity = (1 - <sup>distance</sup>&frasl;<sub>max(len₁, len₂)</sub>) &times; 100%
                                </div>
                            </div>
                            <div class="example-box mt-3">
                                <small class="fw-bold text-primary">Contoh:</small>
                                <div class="mt-2">
                                    <code>"surat_izin"</code> → <code>"surat_ijin"</code><br>
                                    <small class="text-muted">Distance = 1, Len = 10</small><br>
                                    <span class="badge bg-success mt-1">Similarity = 90%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="algo-method-card h-100">
                            <h5 class="fw-bold"><i class="bi bi-percent text-warning me-2"></i>Similar Text</h5>
                            <p class="text-muted">
                                Menghitung jumlah karakter yang cocok antara dua string menggunakan
                                algoritma pencocokan subsequence terpanjang.
                            </p>
                            <div class="formula-box">
                                <small class="text-muted d-block mb-2">Formula Similarity:</small>
                                <div class="formula">
                                    Similarity = <sup>2 &times; matching_chars</sup>&frasl;<sub>len₁ + len₂</sub> &times; 100%
                                </div>
                            </div>
                            <div class="example-box mt-3">
                                <small class="fw-bold text-primary">Contoh:</small>
                                <div class="mt-2">
                                    <code>"ktp_pemohon"</code> → <code>"ktp pemohon"</code><br>
                                    <small class="text-muted">Matching = 10 dari 11</small><br>
                                    <span class="badge bg-success mt-1">Similarity = 95.45%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Matching Flow -->
                <div class="algo-content-card mb-4">
                    <h5 class="fw-bold"><i class="bi bi-diagram-3 text-primary me-2"></i>Alur Pencocokan Dokumen</h5>
                    <div class="matching-flow">
                        <div class="flow-step">
                            <div class="flow-number">1</div>
                            <div class="flow-content">
                                <strong>Normalisasi Nama File</strong>
                                <p class="text-muted small mb-0">Nama file diubah ke huruf kecil, ekstensi dihilangkan, dan karakter khusus diganti spasi.</p>
                            </div>
                        </div>
                        <div class="flow-step">
                            <div class="flow-number">2</div>
                            <div class="flow-content">
                                <strong>Pengecekan Exact Match</strong>
                                <p class="text-muted small mb-0">Sistem mengecek apakah nama file mengandung kata kunci persyaratan secara langsung.</p>
                            </div>
                        </div>
                        <div class="flow-step">
                            <div class="flow-number">3</div>
                            <div class="flow-content">
                                <strong>Pencarian Sinonim</strong>
                                <p class="text-muted small mb-0">Jika tidak cocok langsung, sistem mencari di kamus sinonim (contoh: "KTP" = "Kartu Tanda Penduduk").</p>
                            </div>
                        </div>
                        <div class="flow-step">
                            <div class="flow-number">4</div>
                            <div class="flow-content">
                                <strong>Perhitungan Similarity</strong>
                                <p class="text-muted small mb-0">Kesamaan dihitung menggunakan <code>similar_text()</code> terhadap setiap keyword dan sinonim.</p>
                            </div>
                        </div>
                        <div class="flow-step">
                            <div class="flow-number">5</div>
                            <div class="flow-content">
                                <strong>Threshold & Hasil</strong>
                                <p class="text-muted small mb-0">Jika similarity ≥ threshold (default 70%), dokumen dianggap cocok dan dipetakan ke persyaratan.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TOPSIS Section -->
<section class="py-5" id="topsis">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="text-center mb-5">
                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 mb-2">Algoritma 2</span>
                    <h2 class="fw-bold">Metode TOPSIS</h2>
                    <p class="text-muted mx-auto" style="max-width: 700px;">
                        <em>Technique for Order of Preference by Similarity to Ideal Solution</em> &mdash;
                        metode pengambilan keputusan multi-kriteria yang dikembangkan oleh Hwang dan Yoon (1981).
                    </p>
                </div>

                <!-- What is TOPSIS -->
                <div class="algo-content-card mb-4">
                    <h5 class="fw-bold"><i class="bi bi-info-circle text-success me-2"></i>Apa itu TOPSIS?</h5>
                    <p class="text-muted">
                        TOPSIS adalah metode pengambilan keputusan multi-kriteria yang bekerja dengan prinsip bahwa
                        alternatif terbaik adalah yang memiliki <strong>jarak terpendek dari solusi ideal positif</strong>
                        dan <strong>jarak terjauh dari solusi ideal negatif</strong>.
                    </p>
                    <p class="text-muted mb-0">
                        Dalam konteks sistem ini, TOPSIS digunakan untuk merangking permohonan perizinan berdasarkan
                        5 kriteria, sehingga verifikator dapat memprioritaskan permohonan yang paling lengkap dan mendesak.
                    </p>
                </div>

                <!-- Criteria -->
                <div class="algo-content-card mb-4">
                    <h5 class="fw-bold"><i class="bi bi-list-check text-success me-2"></i>Kriteria Penilaian</h5>
                    <p class="text-muted mb-3">Sistem menggunakan 5 kriteria terukur untuk menilai setiap permohonan:</p>
                    <div class="table-responsive">
                        <table class="table table-bordered algo-table">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Kriteria</th>
                                    <th>Tipe</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span class="badge bg-primary">K1</span></td>
                                    <td>Kelengkapan Dokumen</td>
                                    <td><span class="badge bg-success-subtle text-success">Benefit</span></td>
                                    <td>Persentase dokumen wajib yang terpenuhi (0-100%)</td>
                                </tr>
                                <tr>
                                    <td><span class="badge bg-primary">K2</span></td>
                                    <td>Rasio Fuzzy Match</td>
                                    <td><span class="badge bg-success-subtle text-success">Benefit</span></td>
                                    <td>Rasio file yang berhasil dicocokkan terhadap total file</td>
                                </tr>
                                <tr>
                                    <td><span class="badge bg-primary">K3</span></td>
                                    <td>Jumlah Temuan</td>
                                    <td><span class="badge bg-danger-subtle text-danger">Cost</span></td>
                                    <td>Jumlah file yang gagal diverifikasi (semakin sedikit semakin baik)</td>
                                </tr>
                                <tr>
                                    <td><span class="badge bg-primary">K4</span></td>
                                    <td>Urgensi</td>
                                    <td><span class="badge bg-success-subtle text-success">Benefit</span></td>
                                    <td>Tingkat urgensi permohonan (1-5)</td>
                                </tr>
                                <tr>
                                    <td><span class="badge bg-primary">K5</span></td>
                                    <td>Usia Permohonan</td>
                                    <td><span class="badge bg-success-subtle text-success">Benefit</span></td>
                                    <td>Jumlah hari sejak permohonan diajukan</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="alert alert-info border-0 mt-3 mb-0">
                        <i class="bi bi-lightbulb me-2"></i>
                        <strong>Benefit</strong> = semakin besar semakin baik &nbsp;|&nbsp;
                        <strong>Cost</strong> = semakin kecil semakin baik
                    </div>
                </div>

                <!-- TOPSIS Steps -->
                <div class="algo-content-card mb-4">
                    <h5 class="fw-bold"><i class="bi bi-list-ol text-success me-2"></i>Langkah-langkah TOPSIS</h5>

                    <div class="topsis-step">
                        <div class="topsis-step-header">
                            <span class="topsis-step-num">1</span>
                            <h6 class="fw-bold mb-0">Membuat Matriks Keputusan</h6>
                        </div>
                        <p class="text-muted">
                            Menyusun data setiap permohonan ke dalam matriks keputusan X<sub>ij</sub>
                            dimana i = alternatif (permohonan) dan j = kriteria (K1-K5).
                        </p>
                    </div>

                    <div class="topsis-step">
                        <div class="topsis-step-header">
                            <span class="topsis-step-num">2</span>
                            <h6 class="fw-bold mb-0">Normalisasi Matriks</h6>
                        </div>
                        <p class="text-muted mb-2">
                            Matriks keputusan dinormalisasi menggunakan normalisasi vektor:
                        </p>
                        <div class="formula-box">
                            <div class="formula">
                                r<sub>ij</sub> = <sup>x<sub>ij</sub></sup>&frasl;<sub>&radic;(&sum; x<sub>ij</sub>&sup2;)</sub>
                            </div>
                        </div>
                    </div>

                    <div class="topsis-step">
                        <div class="topsis-step-header">
                            <span class="topsis-step-num">3</span>
                            <h6 class="fw-bold mb-0">Matriks Normalisasi Terbobot</h6>
                        </div>
                        <p class="text-muted mb-2">
                            Mengalikan matriks normalisasi dengan bobot setiap kriteria:
                        </p>
                        <div class="formula-box">
                            <div class="formula">
                                v<sub>ij</sub> = w<sub>j</sub> &times; r<sub>ij</sub>
                            </div>
                        </div>
                        <p class="text-muted mt-2 mb-0">
                            dimana w<sub>j</sub> adalah bobot kriteria ke-j yang ditentukan oleh admin.
                        </p>
                    </div>

                    <div class="topsis-step">
                        <div class="topsis-step-header">
                            <span class="topsis-step-num">4</span>
                            <h6 class="fw-bold mb-0">Solusi Ideal Positif & Negatif</h6>
                        </div>
                        <p class="text-muted mb-2">
                            Menentukan solusi ideal positif (A<sup>+</sup>) dan negatif (A<sup>-</sup>):
                        </p>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="formula-box bg-success-subtle">
                                    <small class="text-success fw-bold d-block mb-1">Solusi Ideal Positif (A⁺)</small>
                                    <div class="formula small">
                                        Benefit: max(v<sub>ij</sub>)<br>
                                        Cost: min(v<sub>ij</sub>)
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="formula-box bg-danger-subtle">
                                    <small class="text-danger fw-bold d-block mb-1">Solusi Ideal Negatif (A⁻)</small>
                                    <div class="formula small">
                                        Benefit: min(v<sub>ij</sub>)<br>
                                        Cost: max(v<sub>ij</sub>)
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="topsis-step">
                        <div class="topsis-step-header">
                            <span class="topsis-step-num">5</span>
                            <h6 class="fw-bold mb-0">Jarak ke Solusi Ideal</h6>
                        </div>
                        <p class="text-muted mb-2">
                            Menghitung jarak Euclidean setiap alternatif ke solusi ideal:
                        </p>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="formula-box">
                                    <small class="text-muted d-block mb-1">Jarak ke A⁺:</small>
                                    <div class="formula small">
                                        D<sub>i</sub><sup>+</sup> = &radic;(&sum;(v<sub>ij</sub> - v<sub>j</sub><sup>+</sup>)&sup2;)
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="formula-box">
                                    <small class="text-muted d-block mb-1">Jarak ke A⁻:</small>
                                    <div class="formula small">
                                        D<sub>i</sub><sup>-</sup> = &radic;(&sum;(v<sub>ij</sub> - v<sub>j</sub><sup>-</sup>)&sup2;)
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="topsis-step">
                        <div class="topsis-step-header">
                            <span class="topsis-step-num">6</span>
                            <h6 class="fw-bold mb-0">Nilai Preferensi (Skor Akhir)</h6>
                        </div>
                        <p class="text-muted mb-2">
                            Menghitung nilai preferensi setiap alternatif:
                        </p>
                        <div class="formula-box highlight">
                            <div class="formula">
                                V<sub>i</sub> = <sup>D<sub>i</sub><sup>-</sup></sup>&frasl;<sub>D<sub>i</sub><sup>+</sup> + D<sub>i</sub><sup>-</sup></sub>
                            </div>
                        </div>
                        <p class="text-muted mt-2 mb-0">
                            Nilai V<sub>i</sub> berkisar antara 0 dan 1. Semakin mendekati 1, semakin baik alternatif tersebut.
                            Alternatif dirangking berdasarkan nilai V<sub>i</sub> dari tertinggi ke terendah.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How They Work Together -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="text-center mb-5">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 mb-2">Integrasi</span>
                    <h2 class="fw-bold">Bagaimana Keduanya Bekerja Bersama?</h2>
                </div>
                <div class="integration-flow">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <div class="integration-card">
                                <div class="integration-icon bg-primary bg-opacity-10">
                                    <i class="bi bi-cloud-arrow-up text-primary"></i>
                                </div>
                                <h6 class="fw-bold">Input</h6>
                                <p class="text-muted small mb-0">Pemohon mengunggah file dokumen perizinan ke dalam sistem.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="integration-card active">
                                <div class="integration-icon bg-warning bg-opacity-10">
                                    <i class="bi bi-braces text-warning"></i>
                                </div>
                                <h6 class="fw-bold">Fuzzy Matching</h6>
                                <p class="text-muted small mb-0">Setiap file dicocokkan dengan persyaratan. Hasilnya menjadi input untuk TOPSIS (K1, K2, K3).</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="integration-card">
                                <div class="integration-icon bg-success bg-opacity-10">
                                    <i class="bi bi-trophy text-success"></i>
                                </div>
                                <h6 class="fw-bold">TOPSIS</h6>
                                <p class="text-muted small mb-0">Permohonan dirangking berdasarkan 5 kriteria untuk menentukan prioritas pemrosesan.</p>
                            </div>
                        </div>
                    </div>
                    <div class="integration-connector">
                        <div class="connector-line"></div>
                        <div class="connector-arrow">→</div>
                        <div class="connector-arrow">→</div>
                    </div>
                </div>

                <div class="algo-content-card mt-4">
                    <h5 class="fw-bold"><i class="bi bi-link-45deg text-primary me-2"></i>Hubungan Fuzzy Matching → TOPSIS</h5>
                    <p class="text-muted mb-3">Hasil dari Fuzzy String Matching langsung mempengaruhi 3 dari 5 kriteria TOPSIS:</p>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="relation-card">
                                <span class="badge bg-primary mb-2">K1 - Kelengkapan</span>
                                <p class="small text-muted mb-0">Dihitung dari persentase dokumen wajib yang berhasil dicocokkan oleh Fuzzy Matching.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="relation-card">
                                <span class="badge bg-primary mb-2">K2 - Rasio Match</span>
                                <p class="small text-muted mb-0">Rasio antara file yang berhasil di-match (pass) terhadap total file yang diunggah.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="relation-card">
                                <span class="badge bg-primary mb-2">K3 - Temuan</span>
                                <p class="small text-muted mb-0">Jumlah file yang gagal dicocokkan (fail) oleh proses Fuzzy Matching.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- References -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="algo-content-card">
                    <h5 class="fw-bold"><i class="bi bi-journal-bookmark text-primary me-2"></i>Referensi</h5>
                    <ul class="reference-list">
                        <li>
                            Hwang, C.L.; Yoon, K. (1981). <em>Multiple Attribute Decision Making: Methods and Applications</em>.
                            New York: Springer-Verlag.
                        </li>
                        <li>
                            Levenshtein, V.I. (1966). "Binary codes capable of correcting deletions, insertions, and reversals."
                            <em>Soviet Physics Doklady</em>, 10(8): 707-710.
                        </li>
                        <li>
                            PHP Documentation. <code>similar_text()</code> - Calculate the similarity between two strings.
                        </li>
                        <li>
                            PHP Documentation. <code>levenshtein()</code> - Calculate Levenshtein distance between two strings.
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container text-center">
        <h2 class="fw-bold text-white mb-3">Lihat Sistem Beraksi</h2>
        <p class="text-white-50 mx-auto mb-4" style="max-width: 500px;">
            Masuk ke sistem untuk melihat implementasi algoritma secara langsung
            dalam pemeriksaan dokumen perizinan.
        </p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="<?= url('tentang-kami') ?>" class="btn btn-outline-light btn-lg px-4">
                <i class="bi bi-building me-2"></i>Tentang Kami
            </a>
            <a href="<?= url('login') ?>" class="btn btn-light btn-lg px-4 fw-semibold">
                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk Sistem
            </a>
        </div>
    </div>
</section>

<?php include BASE_PATH . 'includes/public_footer.php'; ?>
