    <footer class="public-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-shield-check"></i> <?= APP_SHORT_NAME ?></h5>
                    <p class="text-white-50">
                        Sistem informasi pemeriksaan kelengkapan dokumen perizinan berbasis web
                        dengan metode TOPSIS dan Fuzzy String Matching.
                    </p>
                </div>
                <div class="col-lg-2">
                    <h6 class="fw-bold mb-3">Navigasi</h6>
                    <ul class="list-unstyled footer-links">
                        <li><a href="<?= url() ?>">Beranda</a></li>
                        <li><a href="<?= url('tentang-kami') ?>">Tentang Kami</a></li>
                        <li><a href="<?= url('algoritma') ?>">Algoritma</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="fw-bold mb-3">Sistem</h6>
                    <ul class="list-unstyled footer-links">
                        <li><a href="<?= url('login') ?>">Masuk Sistem</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="fw-bold mb-3">Kontak</h6>
                    <ul class="list-unstyled text-white-50">
                        <li class="mb-2"><i class="bi bi-building me-2"></i> <?= INSTITUTION ?></li>
                        <li class="mb-2"><i class="bi bi-geo-alt me-2"></i> Kota Tomohon, Sulawesi Utara</li>
                    </ul>
                </div>
            </div>
            <hr class="border-light mt-4 mb-3 opacity-25">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0 text-white-50 small">
                        &copy; <?= date('Y') ?> <?= INSTITUTION ?>
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0 text-white-50 small">
                        <?= APP_NAME ?> v<?= APP_VERSION ?>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.getElementById('mainNavbar');
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
    </script>
</body>
</html>
