# Changelog

Semua perubahan penting pada proyek ini akan didokumentasikan dalam file ini.

## [2.1.0] - 2026

### Added

- Halaman laporan baru:
  - Laporan Permohonan
  - Laporan TOPSIS
- Halaman publik:
  - Beranda
  - Tentang Kami
  - Algoritma
- Landing page baru untuk folder `uploads/` berbasis PHP agar folder tidak tampil kosong saat diakses langsung.

### Changed

- URL aplikasi dikembalikan ke ekstensi `.php` sesuai kondisi server.
- Helper `url()` tetap memetakan route internal ke file yang aktif.
- Dokumentasi dipindahkan ke folder `docs/` agar lebih rapi.
- README diperbarui agar sesuai dengan struktur proyek saat ini.

### Security

- Akses langsung ke `uploads/` diperkuat dengan `index.php` dan pengaturan direktori.
- Listing direktori tetap dimatikan melalui `.htaccess`.
- File contoh dan metadata sensitif tetap tidak dipublikasikan.

## [2.0.0] - 2025

### Changed

- **Clean URL**: Implementasi front controller pattern, semua URL tanpa ekstensi .php
  - Dashboard: `/` (sebelumnya `index.php`)
  - Login: `/login` (sebelumnya `login.php`)
  - Permohonan: `/permohonan`, `/permohonan/tambah`, `/permohonan/detail/{id}`
  - Verifikasi: `/verifikasi`
  - Master Data: `/master/izin`, `/master/persyaratan`, `/master/sinonim`, `/master/kriteria`
  - TOPSIS: `/topsis`
  - Laporan: `/laporan/audit`
  - Profil: `/profil`
  - Users: `/users`
- **Environment**: Data sensitif dipindahkan ke file `.env`
- **Algoritma**: Penghapusan Regex, hanya menggunakan Fuzzy Matching
- **Routing**: Semua request melalui `index.php` sebagai front controller
- **Security**: Perbaikan open redirect pada halaman 404
- **Helper**: Penambahan fungsi `url()` untuk generate clean URL

### Security

- **CSRF Protection**: Token CSRF pada semua form POST dengan `csrfField()` dan `validateCsrf()`
- **Enkripsi**: Perbaikan IV pada AES-256-CBC, menggunakan `random_bytes(16)` (backward compatible)
- **Session**: `session_regenerate_id(true)` saat login untuk mencegah session fixation
- **Session Config**: HttpOnly cookie, SameSite=Lax, strict mode
- **API Auth**: Endpoint API memerlukan autentikasi
- **Login**: Kredensial default dihapus dari halaman login
- **Headers**: Referrer-Policy dan Permissions-Policy ditambahkan
- **Direct Access**: Blokir akses langsung ke file di `pages/`, `modules/`, `config/`, `helpers/`

### Removed

- Algoritma validasi Regex sepenuhnya dihapus
- Kolom `regex_pattern` dari tabel `master_persyaratan`
- Kolom `hasil_regex` dan `alasan_regex` dari tabel `permohonan_file`
- Kolom `rasio_regex_lolos` dari tabel `verifikasi`
- Kolom `k2_rasio_regex` dari tabel `topsis_detail`

## [1.0.0] - 2024

### Added

- Sistem login dan autentikasi dengan role-based access control (Admin, Verifikator, Front Desk)
- Manajemen data master:
  - Master Izin dengan kode, nama, deskripsi, urgensi (1-5), dan status aktif
  - Master Persyaratan dengan contoh file dan prioritas tampil
  - Kamus Sinonim untuk fuzzy matching (global dan per izin)
  - Master Kriteria TOPSIS dengan konfigurasi bobot
- Modul permohonan:
  - Form input permohonan dengan data pemohon
  - Upload multiple dokumen persyaratan
  - Enkripsi dan masking NIK pemohon
  - Hash SHA-256 untuk setiap file
- Validasi otomatis dokumen:
  - Fuzzy matching menggunakan similar_text() dan substring match
  - Threshold konfigurasi untuk fuzzy matching
  - Status validasi: Pass / Fail / Pending
- Kalkulasi indikator otomatis:
  - K1: Kelengkapan Dokumen (%)
  - K2: Rasio Kecocokan Fuzzy Matching (%)
  - K3: Jumlah Temuan
  - K4: Tingkat Urgensi (1-5)
  - K5: Usia Berkas (hari)
- Metode TOPSIS untuk prioritas permohonan:
  - Normalisasi matriks keputusan
  - Pembobotan kriteria (benefit/cost)
  - Kalkulasi solusi ideal positif dan negatif
  - Jarak euclidean
  - Skor preferensi dan ranking otomatis
  - History perhitungan TOPSIS
- Modul verifikasi:
  - Dashboard verifikasi untuk reviewer
  - Update status permohonan (Baru, Verifikasi, Revisi, Selesai)
  - Catatan verifikasi
  - Checklist persyaratan
  - Visualisasi indikator kelengkapan
- Dashboard dengan statistik:
  - Total permohonan
  - Permohonan baru
  - Dalam verifikasi
  - Selesai
  - Permohonan terbaru
- User management:
  - CRUD users (Admin only)
  - Toggle status aktif/nonaktif
  - Role assignment
- Profil user:
  - Edit profil
  - Ubah password
  - Informasi last login
- Keamanan:
  - Password hashing dengan bcrypt
  - Enkripsi NIK dengan AES-256-CBC
  - Masking data sensitif
  - Audit log untuk semua aktivitas penting
  - Session management
  - CSRF protection
  - XSS prevention
- UI/UX:
  - Bootstrap 5 responsive design
  - Bootstrap Icons
  - Custom CSS dengan gradient dan shadow
  - Modal untuk form input/edit
  - Alert notifications dengan auto-dismiss
  - Loading indicators
  - Status badges dengan color coding
  - Responsive tables
- Database:
  - 13 tabel dengan relasi foreign key
  - Index untuk optimasi query
  - Data seed untuk testing
  - 3 akun default (admin, verifikator, frontdesk)
  - 4 jenis izin contoh
  - 9 persyaratan contoh
  - 5 kriteria TOPSIS dengan bobot default
- Dokumentasi lengkap:
  - README.md dengan panduan lengkap
  - PANDUAN_INSTALASI.txt step-by-step
  - STRUKTUR_APLIKASI.txt
  - Template CSV untuk import data
  - Komentar inline pada kode

### Security

- Implementasi role-based access control
- Sanitasi input untuk mencegah SQL injection
- XSS prevention dengan htmlspecialchars()
- Password hashing dengan PASSWORD_DEFAULT (bcrypt)
- Enkripsi data sensitif (NIK)
- Audit log untuk tracking aktivitas
- Session security
- File upload validation
- MIME type checking
- File size limitation

### Performance

- Database indexing untuk query optimization
- Lazy loading untuk file upload
- Caching strategy untuk fuzzy matching
- Efficient SQL queries dengan JOIN
- PDO prepared statements

## Planned Features (Future)

### [2.0.0] - Upcoming

- [ ] Export laporan ke PDF
- [ ] Export laporan ke Excel
- [ ] Grafik dan statistik visual
- [ ] Notifikasi email otomatis
- [ ] Notifikasi WhatsApp
- [ ] API REST untuk integrasi
- [ ] Mobile responsive optimization
- [ ] Dark mode
- [ ] Multi-language support
- [ ] Backup and restore database
- [ ] Import bulk data dari CSV/Excel
- [ ] OCR untuk ekstraksi teks dari dokumen
- [ ] Digital signature
- [ ] QR code untuk tracking permohonan
- [ ] Calendar view untuk deadline
- [ ] Reminder otomatis untuk SLA
- [ ] Advanced search dan filter
- [ ] Pagination untuk tabel besar

### Bug Fixes

- None reported yet

---

Format: [MAJOR.MINOR.PATCH]

- MAJOR: Breaking changes
- MINOR: New features (backward compatible)
- PATCH: Bug fixes (backward compatible)
