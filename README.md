# Sistem Pemeriksaan Kelengkapan Dokumen Perizinan (SPKDP)

Sistem informasi berbasis web untuk pemeriksaan kelengkapan dokumen perizinan menggunakan Fuzzy Matching dan Metode TOPSIS pada Dinas Kominfo Kota Tomohon.

## Fitur Utama

### 1. Manajemen Data Master

- **Master Izin**: Kelola jenis-jenis perizinan
- **Master Persyaratan**: Kelola persyaratan per jenis izin dengan konfigurasi contoh file
- **Kamus Sinonim**: Kelola sinonim untuk fuzzy matching
- **Kriteria TOPSIS**: Konfigurasi kriteria dan bobot untuk metode TOPSIS

### 2. Pemrosesan Permohonan

- Input data pemohon dan permohonan
- Upload multiple dokumen persyaratan
- Pencocokan dokumen menggunakan **Fuzzy Matching** (Similar Text & Substring Match)
- Kalkulasi otomatis indikator kelengkapan

### 3. Verifikasi & Review

- Dashboard verifikasi untuk reviewer
- Update status permohonan (Baru, Verifikasi, Revisi, Selesai)
- Catatan verifikasi
- Checklist persyaratan

### 4. Metode TOPSIS

- Kalkulasi prioritas permohonan menggunakan TOPSIS
- 5 Kriteria:
  - **K1**: Kelengkapan Dokumen (Benefit)
  - **K2**: Rasio Kecocokan Fuzzy Matching (Benefit)
  - **K3**: Jumlah Temuan (Cost)
  - **K4**: Tingkat Urgensi (Benefit)
  - **K5**: Usia Berkas (Cost)
- Ranking otomatis berdasarkan skor TOPSIS
- History perhitungan TOPSIS

### 5. Keamanan Data

- Enkripsi NIK pemohon
- Masking data sensitif
- Audit log untuk semua aktivitas
- Role-based access control (Admin, Verifikator, Front Desk)

## Teknologi

- **PHP Native** (tanpa framework)
- **MySQL** / MariaDB
- **Bootstrap 5** untuk UI
- **JavaScript** vanilla
- **PDO** untuk database

## Dokumentasi

- [Panduan Instalasi](docs/PANDUAN_INSTALASI.txt)
- [Panduan Pengembangan](docs/PENGEMBANGAN.md)
- [Riwayat Perubahan](CHANGELOG.md)

## Persyaratan Sistem

- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau MariaDB 10.3+
- Apache/Nginx
- XAMPP/LAMP/WAMP (untuk development lokal)

## Instalasi

### 1. Persiapan Database

1. Jalankan XAMPP dan nyalakan Apache + MySQL
2. Buka phpMyAdmin (http://localhost/phpmyadmin)
3. Import file `db_perizinan_kominfo.sql`:
   - Klik tab "Import"
   - Pilih file `db_perizinan_kominfo.sql`
   - Klik "Go"

Database `db_perizinan_kominfo` akan otomatis dibuat beserta tabel dan data awal.

### 2. Konfigurasi Aplikasi

1. Extract file aplikasi ke folder htdocs XAMPP:

   ```
   C:\xampp\htdocs\perizinan_kominfo\
   ```

2. Edit file `.env` untuk konfigurasi database (default sudah sesuai XAMPP):

   ```
   DB_HOST=localhost
   DB_USER=root
   DB_PASS=
   DB_NAME=db_perizinan_kominfo
   ```

3. Sesuaikan `BASE_URL` di `.env`:

   ```
   BASE_URL=http://localhost/perizinan_kominfo/
   ```

4. Pastikan folder `uploads/` memiliki permission write (777 atau 755):
   ```
   chmod -R 755 uploads/
   ```

### 3. Akses Aplikasi

Buka browser dan akses: **http://localhost/perizinan_kominfo/**

### 4. Login Default

Aplikasi menyediakan 3 akun default:

| Role        | Email                             | Password |
| ----------- | --------------------------------- | -------- |
| Admin       | admin@kominfo-tomohon.go.id       | admin123 |
| Verifikator | verifikator@kominfo-tomohon.go.id | admin123 |
| Front Desk  | frontdesk@kominfo-tomohon.go.id   | admin123 |

**⚠️ PENTING**: Segera ubah password default setelah login pertama kali!

## Struktur Folder

```
perizinan_kominfo/
├── api/                    # API endpoints
│   └── get_persyaratan.php
├── assets/                 # Asset statis
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── script.js
├── config/                 # Konfigurasi
│   ├── config.php
│   └── database.php
├── helpers/                # Helper functions
│   └── functions.php
├── includes/               # Template include
│   ├── header.php
│   └── footer.php
├── modules/                # Modul logika bisnis
│   ├── document_processor.php
│   └── topsis.php
├── docs/                    # Dokumentasi tambahan
│   ├── PANDUAN_INSTALASI.txt
│   └── PENGEMBANGAN.md
├── pages/                  # Halaman aplikasi
│   ├── master/            # Master data
│   │   ├── izin.php
│   │   ├── persyaratan.php
│   │   ├── sinonim.php
│   │   └── kriteria.php
│   ├── permohonan/        # Permohonan
│   │   ├── list.php
│   │   ├── add.php
│   │   └── detail.php
│   ├── topsis/            # TOPSIS
│   │   └── run.php
│   └── verifikasi/        # Verifikasi
│       └── list.php
├── uploads/                # Folder upload dokumen dan landing page publik
│   ├── index.php
│   └── .htaccess
├── db_perizinan_kominfo.sql # File database terbaru
├── index.php              # Dashboard
├── login.php              # Halaman login
├── logout.php             # Logout
└── README.md              # Dokumentasi utama
```

## Catatan Uploads

- Akses langsung ke `uploads/` sekarang menampilkan halaman PHP, bukan listing folder.
- File hasil upload tetap disimpan di subfolder `uploads/` sesuai kebutuhan aplikasi.
- Jangan menaruh file publik sensitif di dalam folder ini tanpa pengamanan tambahan.

## Cara Penggunaan

### 1. Kelola Data Master (Admin)

#### Master Izin

1. Login sebagai Admin
2. Pilih menu **Data Master > Master Izin**
3. Klik **Tambah Izin**
4. Isi form:
   - Kode Izin: IZN-05
   - Nama Izin: Izin Stasiun TV Lokal
   - Deskripsi: Izin untuk stasiun televisi lokal
   - Urgensi: 1-5 (1=rendah, 5=sangat tinggi)
   - Status: Aktif/Nonaktif
5. Klik **Simpan**

#### Master Persyaratan

1. Pilih menu **Data Master > Master Persyaratan**
2. Klik **Tambah Persyaratan**
3. Isi form:
   - Jenis Izin: Pilih jenis izin
   - Nama Persyaratan: KTP Pemohon
   - Wajib: Ya/Tidak
   - Contoh: `1234567890123456_KTP.pdf`
   - Ekstensi: pdf,jpg,jpeg,png
4. Klik **Simpan**

#### Kamus Sinonim

1. Pilih menu **Data Master > Kamus Sinonim**
2. Klik **Tambah Sinonim**
3. Isi form:
   - Jenis Izin: Pilih atau kosongkan untuk global
   - Keyword Resmi: KTP
   - Variasi: KTP,Kartu Tanda Penduduk,Identitas,ID Card
   - Threshold: 75 (0-100)
4. Klik **Simpan**

### 2. Input Permohonan (Front Desk)

1. Login sebagai Front Desk
2. Pilih menu **Permohonan**
3. Klik **Tambah Permohonan**
4. Isi Data Pemohon:
   - NIK: 16 digit
   - Nama Lengkap
   - Email & Telepon (opsional)
   - Alamat (opsional)
5. Pilih **Jenis Izin**
6. Upload dokumen (bisa multiple files)
7. Klik **Simpan Permohonan**

**Tips Penamaan File**:

- Gunakan format: `NIK_NamaJenisDokumen.pdf`
- Contoh: `1234567890123456_KTP.pdf`
- Sistem akan otomatis mencocokkan file dengan persyaratan

### 3. Verifikasi (Verifikator/Admin)

1. Login sebagai Verifikator/Admin
2. Pilih menu **Verifikasi**
3. Klik **Detail** pada permohonan
4. Review:
   - Informasi permohonan
   - Indikator kelengkapan (K1-K5)
   - Berkas yang diunggah
   - Hasil fuzzy matching (similarity score)
   - Checklist persyaratan
5. Update Status:
   - Baru → Verifikasi → Selesai
   - Atau: Verifikasi → Revisi (jika ada kekurangan)
6. Tambahkan catatan
7. Klik **Simpan**

### 4. Jalankan TOPSIS (Admin/Verifikator)

1. Pilih menu **TOPSIS**
2. Review konfigurasi kriteria & bobot
3. Klik **Jalankan TOPSIS**
4. Lihat hasil ranking:
   - Ranking 1-3 = prioritas tertinggi
   - Skor mendekati 1 = lebih optimal
5. Gunakan hasil untuk prioritas pemrosesan

## Algoritma

### 1. Fuzzy Matching

```php
function fuzzyMatch($filename, $keywords, $threshold = 70) {
    $filename = strtolower(pathinfo($filename, PATHINFO_FILENAME));
    $filename = preg_replace('/[^a-z0-9 ]/', ' ', $filename);

    $bestMatch = ['keyword' => '', 'similarity' => 0];

    foreach ($keywords as $keyword) {
        $keyword_lower = strtolower($keyword);

        // Exact match
        if (strpos($filename, $keyword_lower) !== false) {
            $bestMatch = ['keyword' => $keyword, 'similarity' => 100];
            break;
        }

        // Similar text
        $similarity = similarText($filename, $keyword_lower);

        if ($similarity > $bestMatch['similarity']) {
            $bestMatch = ['keyword' => $keyword, 'similarity' => $similarity];
        }
    }

    if ($bestMatch['similarity'] >= $threshold) {
        return $bestMatch;
    }

    return null;
}
```

Menggunakan kombinasi:

- **Exact String Match**: Pencocokan langsung substring
- **Similar Text**: Algoritme PHP native untuk similarity

### 2. Metode TOPSIS

TOPSIS (Technique for Order of Preference by Similarity to Ideal Solution)

**Langkah-langkah**:

1. **Normalisasi Matriks**

   ```
   rij = xij / √(Σ xij²)
   ```

2. **Pembobotan**

   ```
   yij = wj × rij
   ```

3. **Solusi Ideal Positif & Negatif**

   ```
   A+ = {y1+, y2+, ..., yn+}
   A- = {y1-, y2-, ..., yn-}
   ```

4. **Jarak dari Solusi Ideal**

   ```
   D+ = √(Σ (yij - yj+)²)
   D- = √(Σ (yij - yj-)²)
   ```

5. **Skor Preferensi**
   ```
   V = D- / (D+ + D-)
   ```

**Bobot Default**:

- K1 (Kelengkapan): 0.350 (35%)
- K2 (Rasio Fuzzy Match): 0.250 (25%)
- K3 (Temuan): 0.150 (15%)
- K4 (Urgensi): 0.150 (15%)
- K5 (Usia): 0.100 (10%)

## Troubleshooting

### Error: Connection Failed

**Solusi**:

1. Pastikan MySQL di XAMPP sudah running
2. Cek konfigurasi database di `config/database.php`
3. Pastikan database sudah diimport

### Error: Permission Denied pada Upload

**Solusi**:

```bash
# Windows (via XAMPP Shell)
chmod -R 755 uploads/

# Atau manual via File Explorer
# Klik kanan folder uploads > Properties > Security
# Berikan Full Control untuk user
```

### Error: Class 'PDO' not found

**Solusi**:

1. Buka file `php.ini` di XAMPP
2. Uncomment (hapus `;`):
   ```
   extension=pdo_mysql
   ```
3. Restart Apache

### File Upload Gagal / Ukuran Terlalu Besar

**Solusi**:
Edit `php.ini`:

```ini
upload_max_filesize = 10M
post_max_size = 10M
max_execution_time = 300
```

Restart Apache

### Fuzzy Matching Tidak Akurat

**Solusi**:

1. Tambahkan lebih banyak variasi di Kamus Sinonim
2. Turunkan threshold (misal dari 80 ke 70)
3. Pastikan penamaan file sesuai format yang direkomendasikan

## Keamanan

### Enkripsi NIK

```php
function encryptData($data) {
    $method = 'AES-256-CBC';
    $key = hash('sha256', ENCRYPTION_KEY);
    $iv = substr(hash('sha256', ENCRYPTION_KEY), 0, 16);
    return base64_encode(openssl_encrypt($data, $method, $key, 0, $iv));
}
```

### Masking NIK

```php
function maskNIK($nik) {
    if (strlen($nik) < 16) return $nik;
    return substr($nik, 0, 6) . '****' . substr($nik, -6);
}
// Output: 123456****890123
```

### Audit Log

Semua aktivitas penting dicatat:

- Login/Logout
- Create/Update/Delete data
- Jalankan TOPSIS
- Update status permohonan

## FAQ

**Q: Apakah bisa ubah bobot TOPSIS?**
A: Ya, melalui menu Data Master > Kriteria TOPSIS (Admin only)

**Q: Berapa maksimal ukuran file upload?**
A: Default 5MB per file, bisa diubah di `config/config.php` dan `php.ini`

**Q: Format file apa saja yang didukung?**
A: PDF, JPG, JPEG, PNG, DOC, DOCX

**Q: Bisakah fuzzy matching bekerja tanpa kamus sinonim?**
A: Ya, tapi akurasinya lebih rendah. Disarankan mengisi kamus sinonim.

**Q: Bagaimana cara backup data?**
A: Export database via phpMyAdmin, dan copy folder `uploads/`

## Kontak & Support

Dinas Kominfo Kota Tomohon
Email: kominfo@tomohonkota.go.id

---

**Versi**: 2.0.0
**Tanggal**: 2026
**Developer**: Tim IT Kominfo Tomohon
