# Pustaka DPR

Sistem Pendukung Keputusan pemilihan e-book DPR RI untuk mahasiswa bidang Hukum
dan Ilmu Sosial Politik, menggunakan penilaian manual dan metode **TOPSIS**.

Aplikasi ini merupakan implementasi penelitian skripsi: PHP Native tanpa framework
backend, MySQL atau PostgreSQL, Tailwind CSS, dan Vanilla JavaScript.

---

## Fitur

**Publik**
- Landing page editorial dengan publikasi pilihan dan bidang kajian.
- Katalog e-book: pencarian, filter bidang/kategori/tahun, sorting, grid/list, pagination.
- Detail e-book: metadata, deskripsi, bidang kajian, tautan sumber resmi.
- Ranking TOPSIS terbaru, rekomendasi tiga buku teratas, dan tahapan perhitungan.
- Registrasi dan login mahasiswa; login administrator.

**Mahasiswa**
- Dashboard ringkasan, rekomendasi terakhir, e-book terbaru, aktivitas.
- Profil akademik dan pemilihan bidang/subbidang minat.
- Rekomendasi TOPSIS beserta ranking dan nilai preferensi.
- Halaman transparansi seluruh tahapan perhitungan (matriks X, r, Y, A+/A-, D+/D-, V).
- Favorit, riwayat bacaan, riwayat perhitungan, ekspor hasil CSV.
- Ubah kata sandi.

**Administrator**
- Dashboard statistik, grafik aktivitas dan distribusi kategori, kesiapan data TOPSIS.
- CRUD e-book, kategori, bidang kajian.
- Pengaturan delapan kriteria, bobot, jenis benefit/cost, dan skala penilaian.
- Penilaian manual e-book per kriteria, termasuk C1, C2, dan catatan dasar penilaian.
- Unduhan PDF alternatif, kriteria, bobot, tahapan TOPSIS, dan ranking.
- Data mahasiswa dan detail aktivitasnya.
- Riwayat seluruh perhitungan TOPSIS dan ekspor CSV.
- Import CSV, ekspor katalog, sinkronisasi data staging DPR RI.
- Ubah data akun dan kata sandi administrator.

---

## Teknologi

| Lapisan | Teknologi |
|---|---|
| Backend | PHP Native 8.2+ |
| Database | MySQL 8.0.19+ (`pdo_mysql`) atau PostgreSQL 14+ (`pdo_pgsql`) |
| Frontend | HTML5, Tailwind CSS, Vanilla JavaScript |
| Ikon | Lucide (aset lokal) |
| Grafik | Chart.js (aset lokal) |
| Font | Inter Variable, Newsreader Variable |

Backend menggunakan PHP Native. Composer memasang Dompdf untuk laporan PDF.
Node.js digunakan untuk membangun ulang CSS Tailwind. Hasil build sudah tersedia.

---

## Kebutuhan Sistem

- PHP 8.2 atau lebih baru dengan ekstensi:
  `pdo_pgsql`, `pgsql`, `mbstring`, `dom`, `iconv`, `fileinfo`, `openssl`, `curl`, `intl`, `zip`.
- MySQL 8.0.19 atau lebih baru, atau PostgreSQL 14 atau lebih baru.
- Ekstensi PHP `pdo_mysql` untuk MySQL atau `pdo_pgsql` untuk PostgreSQL.
- Composer 2 untuk memasang dependensi laporan PDF.
- Node.js 18+ (opsional, hanya untuk rebuild CSS).

Pada Windows, aktifkan ekstensi tersebut di `php.ini`:

```ini
extension_dir = "ext"
extension=pdo_mysql
extension=pdo_pgsql
extension=pgsql
extension=mbstring
extension=fileinfo
extension=openssl
extension=curl
extension=intl
extension=zip
date.timezone = Asia/Jakarta
```

---

## Instalasi

Pasang dependensi PDF dengan `composer install` dari folder proyek.
Untuk database aplikasi yang sudah ada, jalankan `php database/migrate.php`.
Migrasi C1 dan C2 bisa dijalankan ulang dan mempertahankan buku, bobot, nilai
yang tersimpan, serta riwayat perhitungan lama.

1. **Siapkan konfigurasi**

   Salin `.env.example` menjadi `.env`. Konfigurasi bawaan untuk MySQL lokal
   memakai akun `root` dengan kata sandi kosong.

   ```env
   DB_DRIVER=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=spk_ebook_dpr
   DB_USERNAME=root
   DB_PASSWORD=
   APP_URL=http://localhost:8000
   ```

   Untuk PostgreSQL, gunakan `DB_DRIVER=pgsql`, `DB_PORT=5432`, serta
   nama pengguna, kata sandi, dan nama database PostgreSQL Anda.

2. **Buat database, skema, dan data awal**

   ```bash
   php database/setup.php
   ```

   Perintah ini:
   - membuat database jika belum ada,
   - menerapkan skema yang sesuai dari `database/mysql/schema.sql` atau `database/schema.sql`,
   - menerapkan seed kriteria, kategori, bidang kajian, dan akun admin,
   - memuat `data_book.sql` ke tabel staging `ebook_showcase`,
   - menyinkronkan 70 e-book ke katalog.

3. **(Opsional) Muat nilai kriteria DEMO**

   ```bash
   php database/seeds/demo_scores.php
   ```

   Seeder untuk lingkungan uji ini mengisi kriteria selain C1 dan C2 dan
   menandainya sebagai DEMO. C1 dan C2 tetap harus diisi secara manual.

4. **Jalankan aplikasi**

   ```bash
   php -S localhost:8000 -t public public/router.php
   ```

   Buka `http://localhost:8000`.

   Di Windows dapat juga menggunakan:

   ```bat
   serve.bat
   ```

5. **Masuk sebagai administrator**

   ```
   Email    : admin@pustakadpr.test
   Password : Admin123!
   ```

   Segera ubah kata sandi melalui menu **Pengguna → Akun Saya** (`/admin/akun`).

---

## Data E-Book

### Sumber data

Metadata e-book berasal dari portal resmi [E-Media DPR RI](https://emedia.dpr.go.id/publishing/e-book).
`data_book.sql` berisi perintah `INSERT` ke tabel staging `ebook_showcase`.
Koleksi awal AnyFlip dilengkapi dengan publikasi DPR RI dari FlipBuilder.
Tautan pada masing-masing entri mengarah ke publikasi sumber. Metadata terbit
tambahan mengikuti keterangan yang tercantum pada publikasi.

Untuk menambahkan koleksi yang belum ada ke database lama, jalankan
`php database/import_showcase.php --only-missing`. Mode ini membaca sumber ke
tabel sementara dan melewati buku yang sudah cocok menurut ID sumber, judul,
atau URL sumber. Nilai dan katalog yang sudah ada tetap tersimpan.

### Menambah data secara manual

1. Tambahkan baris ke `data_book.sql` (tabel `ebook_showcase`).
2. Jalankan:

   ```bash
   php database/import_showcase.php
   ```

   Perintah ini memuat ulang staging dan menyinkronkan katalog. Data e-book yang sudah
   ada diperbarui berdasarkan `external_id`; penulis, penerbit, kategori, tahun, dan
   bidang kajian yang telah diubah administrator tidak ditimpa.

   Alternatif: masukkan baris ke tabel staging melalui psql, lalu gunakan tombol
   **Sinkronkan sekarang** di `/admin/ebooks/import`.

### Import CSV

Tersedia di `/admin/ebooks/import`. Unduh template CSV dari halaman tersebut.
Kolom yang didukung:

```
title;author;publisher;publication_year;category;subjects;description;cover_url;source_url;page_count;publication_status
```

- `title` wajib.
- `subjects` dipisahkan dengan `;` atau `|`.
- Batas unggahan 2 MB; baris dengan judul dan tahun yang sama akan dilewati.
- Kategori baru akan dibuat otomatis; subbidang harus sudah terdaftar.

### Catatan kualitas data

- Tahun terbit hanya diambil dari pola yang eksplisit: `(2025)`, `Tahun 2025`,
  atau angka tahun di akhir judul. Tahun di luar rentang 2000–(tahun berjalan + 1)
  diabaikan agar tidak salah menangkap tahun historis. Jika tidak yakin, nilai
  dibiarkan kosong dan dapat diisi administrator.
- Klasifikasi bidang kajian otomatis menggunakan kata kunci dan hanya diterapkan
  pada e-book baru. Hasilnya dapat diperbaiki melalui menu ubah e-book.
- Penulis hanya diambil jika deskripsi sumber memuat pola `Penulis: ...`.
- Aplikasi tidak mengklaim memiliki data log pembacaan atau popularitas resmi DPR RI.

---

## Metode TOPSIS

Tahapan yang diimplementasikan di `app/Services/TopsisService.php`:

1. **Bobot ternormalisasi** — `w_j = bobot_j / Σ bobot`.
2. **Matriks keputusan X** — nilai setiap alternatif terhadap kriteria.
3. **Normalisasi Euclidean** — `r_ij = x_ij / √Σ(x_ij²)`.
4. **Matriks terbobot** — `y_ij = w_j × r_ij`.
5. **Solusi ideal** — A⁺ (max benefit/min cost), A⁻ (min benefit/max cost).
6. **Jarak Euclidean** — `D_i⁺`, `D_i⁻`.
7. **Nilai preferensi** — `V_i = D_i⁻ / (D_i⁺ + D_i⁻)`.
8. **Ranking** — urut nilai V tertinggi. Nilai V yang sama mendapat peringkat
   yang sama sebagaimana `RANK.EQ` di Excel. Judul dan ID menentukan urutan tampilan saat seri.

Pembagian dengan nol ditangani (nilai 0), dan alternatif dengan nilai kriteria
tidak lengkap dikeluarkan serta dicatat jumlahnya pada hasil perhitungan.

### Delapan kriteria

| Kode | Kriteria | Sumber nilai |
|---|---|---|
| C1 | Kesesuaian minat mahasiswa | Penilaian admin |
| C2 | Relevansi bidang kajian | Penilaian admin |
| C3 | Kedalaman materi | Penilaian admin |
| C4 | Kemutakhiran tahun terbit | Penilaian admin |
| C5 | Relevansi akademik | Penilaian admin |
| C6 | Kelengkapan materi | Penilaian admin |
| C7 | Kemudahan dipahami | Penilaian admin |
| C8 | Aksesibilitas e-book | Penilaian admin |

Skala awal untuk semua kriteria adalah 1–5. Administrator dapat mengubah skala
dan jenis benefit atau cost di `/admin/kriteria`. Bidang dan kategori digunakan
untuk pengelompokan katalog.

### Mengatur bobot dan nilai

1. **Kriteria & Bobot** — isi bobot seluruh kriteria aktif dan simpan. Bobot boleh 0,
   tetapi total harus lebih dari 0. Bobot dinormalisasi otomatis.
2. **Penilaian E-Book** — isi nilai setiap e-book pada kriteria manual. Gunakan halaman
   detail penilaian untuk menambahkan catatan dasar penilaian.
3. Buka `/ranking` untuk Top 1–3, ranking lengkap, dan tahapan perhitungan dari
   nilai terbaru. Akun mahasiswa dapat menyimpan hasil di `/rekomendasi`.
4. Buka **Laporan PDF** di panel administrator (`/admin/laporan`) untuk
   mengunduh laporan alternatif, kriteria, bobot, perhitungan, dan ranking.
   Halaman yang sama menyediakan pengaturan kota, jabatan, dan nama penandatangan.
   Lambang DPR RI pada kop berasal dari [Repositori DPR RI](https://repositori.dpr.go.id/apw_dpr/images/favicon-repo-dpr.png).

Jika bobot belum lengkap atau tidak ada e-book dengan nilai lengkap, sistem menolak
menjalankan TOPSIS dan menampilkan pesan yang sesuai.

### Menghapus data DEMO

Melalui `/admin/kriteria` → **Hapus nilai DEMO**, atau:

```bash
php database/seeds/demo_scores.php --clear
```

Perintah ini menghapus nilai yang bertanda DEMO dan menonaktifkan penanda DEMO.
Bobot yang sudah ada tetap dipertahankan agar dapat disesuaikan. Untuk memuat ulang
data DEMO secara paksa:

```bash
php database/seeds/demo_scores.php --force
```

---

## Pengujian

### Perhitungan TOPSIS

```bash
php database/topsis_test.php
```

Menguji dataset 4 alternatif × 8 kriteria (C4 sebagai cost) terhadap hasil
perhitungan pembanding independen, termasuk kasus pembagian dengan nol.

### Pemeriksaan sintaks

```bash
find app public database routes resources -name "*.php" -print0 | xargs -0 -n1 php -l
```

### Pengujian manual yang disarankan

- Registrasi, login, logout, dan pembatasan akses role.
- CRUD e-book, kategori, bidang kajian.
- Pengaturan bobot dan skala penilaian.
- Input nilai e-book dan catatan penilaian.
- Perhitungan rekomendasi dan verifikasi manual pada halaman detail.
- Riwayat, favorit, ekspor CSV.
- Percobaan SQL Injection, XSS, CSRF, dan akses tanpa izin.
- Tampilan responsif desktop, tablet, dan ponsel.

---

## Struktur Proyek

```
app/
  Config/          Konfigurasi dan koneksi PDO
  Controllers/     Controller publik, mahasiswa, admin
  Helpers/         Fungsi global, router
  Middleware/      Pemeriksaan role
  Models/          Akses data
  Services/        TopsisService, RecommendationService, ImportService
  Validators/      Validasi input
database/
  schema.sql       Skema PostgreSQL
  mysql/           Skema dan data awal MySQL
  seeds/seed.sql   Data awal
  seeds/demo_scores.php
  setup.php
  import_showcase.php
  topsis_test.php
public/
  index.php        Front controller
  router.php       Router untuk PHP built-in server
  assets/          CSS, JS, font, gambar
resources/
  css/app.css      Sumber Tailwind
  views/           Layout dan halaman
routes/web.php
storage/logs/      Log aplikasi
.env / .env.example
```

---

## Build CSS

Berkas `public/assets/css/app.css` sudah dibangun. Jika mengubah kelas Tailwind
pada view, jalankan:

```bash
npm install
npm run build
```

Untuk pengembangan:

```bash
npm run dev
```

---

## Deployment

### Apache

- Arahkan DocumentRoot ke folder `public`.
- Aktifkan `mod_rewrite` dan `AllowOverride All`.
- File `public/.htaccess` sudah menangani rewrite ke `index.php`.

### Nginx + PHP-FPM

```nginx
server {
    listen 80;
    server_name domain-anda.ac.id;
    root /var/www/pustaka-dpr/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }
}
```

### Checklist produksi

- `APP_ENV=production`, `APP_DEBUG=false`.
- `APP_URL` sesuai domain dan HTTPS.
- Kata sandi database yang kuat; jangan gunakan `root`.
- Ubah kata sandi administrator awal.
- Pastikan folder `storage/logs` dapat ditulis oleh pengguna web server.
- Jangan mengekspos `.env`, `database/`, atau `storage/` melalui web server.
- Gunakan HTTPS agar cookie sesi dikirim dengan atribut `Secure`.
- Jalankan `php database/topsis_test.php` setelah perubahan algoritma.

---

## Keamanan

- Password menggunakan `password_hash()` dan `password_verify()` (bcrypt).
- Seluruh query menggunakan PDO prepared statements.
- Output di-escape dengan `htmlspecialchars` melalui helper `e()`.
- CSRF token diverifikasi pada seluruh request POST.
- Session regeneration saat login dan secara berkala; timeout sesuai `.env`.
- Role-based access control (mahasiswa/administrator).
- Validasi input di server; upload CSV divalidasi ekstensi, ukuran, dan MIME.
- Security header: CSP, X-Frame-Options, nosniff, Referrer-Policy, Permissions-Policy.
- Detail error database tidak ditampilkan kepada pengguna; dicatat ke `storage/logs/app.log`.
- Login dibatasi 5 percobaan per 15 menit per sesi.

---

## Catatan Akademik

- Bobot dan nilai kriteria adalah keputusan penelitian/penilaian administrator,
  bukan hasil otomatis dari data statistik.
- Nilai DEMO tidak boleh digunakan sebagai hasil penelitian final.
- Hasil TOPSIS adalah alat bantu pengambilan keputusan, bukan penilaian mutlak
  terhadap kualitas publikasi.
- Parameter bobot, matriks keputusan, solusi ideal, jarak, dan nilai preferensi
  disimpan pada setiap perhitungan agar dapat diverifikasi secara manual.
- Seluruh hak cipta publikasi tetap milik DPR RI. Aplikasi ini bukan situs resmi
  Dewan Perwakilan Rakyat Republik Indonesia.

# apps_1
