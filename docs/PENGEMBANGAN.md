# Panduan Pengembangan

Dokumen ini berisi catatan praktis untuk developer yang akan memodifikasi aplikasi.

## Struktur Kerja

- Konfigurasi berada di `config/`
- Helper global berada di `helpers/functions.php`
- Logika bisnis berada di `modules/`
- Halaman aplikasi berada di `pages/`
- Dokumentasi tambahan berada di `docs/`

## Pola Routing

Aplikasi saat ini memakai URL dengan ekstensi `.php`.
Helper `url()` di `helpers/functions.php` tetap dipakai untuk memetakan route internal ke file yang aktif.

Contoh:

```php
url('laporan/permohonan');
url('laporan/topsis');
url('permohonan/detail/12');
```

## Menambah Halaman Baru

1. Buat file baru di folder `pages/`.
2. Tambahkan mapping jika diperlukan di `helpers/functions.php`.
3. Gunakan `require_once __DIR__ . '/../../config/config.php';` di bagian atas file halaman.
4. Panggil `requireRole()` bila halaman hanya boleh diakses role tertentu.

## Akses Database

Semua query menggunakan PDO prepared statements.

```php
$db = Database::getInstance()->getConnection();
$stmt = $db->prepare('SELECT * FROM permohonan WHERE id = ?');
$stmt->execute([$id]);
```

## Keamanan

- Gunakan `validateCsrf()` untuk semua form POST.
- Escape output dengan `htmlspecialchars()`.
- Jangan simpan data sensitif tanpa enkripsi.
- Folder `uploads/` tidak boleh dipakai untuk listing file bebas.

## Upload File

- Simpan file hanya pada folder yang sudah divalidasi.
- Cek ekstensi dan MIME type sebelum memindahkan file.
- Gunakan nama file yang aman dan konsisten.

## Testing

- Uji login dan logout.
- Uji CRUD master data.
- Uji input permohonan dan upload dokumen.
- Uji laporan permohonan dan TOPSIS.
- Uji akses publik ke halaman beranda, tentang, dan algoritma.

## Deployment

1. Ubah `BASE_URL` sesuai domain atau subfolder.
2. Ganti `ENCRYPTION_KEY` pada environment produksi.
3. Pastikan folder `uploads/` writable oleh web server.
4. Aktifkan HTTPS pada server produksi.

## Catatan

- Dokumentasi instalasi ada di `docs/PANDUAN_INSTALASI.txt`.
- Riwayat perubahan ada di `CHANGELOG.md`.
- Struktur database utama memakai file `db_perizinan_kominfo.sql`.
