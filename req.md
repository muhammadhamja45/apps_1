# MASTER PROMPT — SISTEM PENDUKUNG KEPUTUSAN REKOMENDASI E-BOOK DPR RI

## 1. ROLE & OBJECTIVE

Bertindak sebagai Senior Full-Stack PHP Developer, UI/UX Designer, Database Architect, dan System Analyst yang berpengalaman dalam membangun aplikasi Sistem Pendukung Keputusan (SPK).

Bangun aplikasi web bernama:

**Sistem Pendukung Keputusan Pemilihan E-Book DPR RI Berdasarkan Minat Mahasiswa Bidang Hukum dan Ilmu Sosial Politik Menggunakan Metode TOPSIS.**

Aplikasi ini merupakan implementasi penelitian skripsi yang bertujuan membantu mahasiswa menemukan dan memperoleh rekomendasi e-book DPR RI berdasarkan minat serta kebutuhan akademik mereka.

Aplikasi harus berfungsi secara nyata, bukan sekadar prototype atau tampilan statis.

## 2. TECHNOLOGY STACK

Gunakan teknologi berikut:

**Backend:**
- PHP Native (tanpa Laravel, CodeIgniter, Symfony, atau framework PHP lainnya).
- PHP 8.2 atau versi lebih baru.
- Arsitektur PHP modular dan terstruktur.
- PDO untuk koneksi database.
- Session-based authentication.

**Frontend:**
- HTML5.
- Tailwind CSS.
- Vanilla JavaScript.
- Chart.js untuk visualisasi statistik jika diperlukan.
- Lucide Icons untuk ikon antarmuka.

**Database:**
- PostgreSQL.
- Gunakan PDO PostgreSQL (pdo_pgsql).
- Relational database dengan foreign key, index, constraint, dan transaksi database.
- Pastikan seluruh query kompatibel dengan PostgreSQL.

**Ketentuan:**
- Jangan menggunakan framework frontend seperti React, Vue, Angular, atau Next.js.
- Jangan menggunakan framework backend.
- Hindari ketergantungan library yang tidak diperlukan.
- Pisahkan logic backend, tampilan, konfigurasi, dan database.
- Gunakan environment configuration melalui file .env.

## 3. DESIGN DIRECTION & UI/UX

Buat desain aplikasi dengan pendekatan:

**Professional Digital Library + Academic Research Platform.**

Saya tidak menginginkan desain yang terlihat seperti hasil generasi AI atau AI Slop.

Hindari:
- Gradient berlebihan.
- Terlalu banyak glassmorphism.
- Card yang semuanya memiliki bentuk dan ukuran sama.
- Layout dashboard template generik.
- Terlalu banyak border dan shadow.
- Penggunaan emoji sebagai pengganti ikon.
- Judul besar yang tidak proporsional.
- Elemen dekoratif yang tidak memiliki fungsi.
- Animasi berlebihan.
- Tampilan yang terlalu ramai.

Gunakan prinsip desain berikut:

1. Clean, modern, professional, dan minimalis.
2. Tipografi yang kuat dan memiliki hierarki visual.
3. Whitespace yang proporsional.
4. Komposisi layout editorial seperti platform perpustakaan digital profesional.
5. Warna utama navy, putih, dan neutral gray dengan aksen biru.
6. Gunakan warna aksen secara konsisten.
7. Gunakan ikon Lucide dengan ukuran konsisten.
8. Responsif untuk desktop, tablet, dan smartphone.
9. Navigasi intuitif dan tidak membingungkan.
10. Perhatikan accessibility dan readability.

Referensi karakter desain:
- Digital library profesional.
- Institutional knowledge platform.
- Modern academic research portal.
- Editorial website.

Hasil akhirnya harus terlihat seperti produk digital institusi yang benar-benar dikembangkan oleh tim profesional.

## 4. USER ROLES

Aplikasi memiliki dua jenis pengguna:

### A. Mahasiswa

Mahasiswa dapat:
- Melakukan registrasi dan login.
- Mengelola profil.
- Memilih bidang minat akademik.
- Melihat katalog e-book DPR RI.
- Mencari dan memfilter e-book.
- Melihat detail e-book.
- Mendapatkan rekomendasi berdasarkan TOPSIS.
- Melihat urutan ranking rekomendasi.
- Melihat penjelasan nilai preferensi setiap e-book.
- Membuka atau mengakses sumber e-book resmi DPR RI.
- Menyimpan e-book ke daftar favorit.
- Melihat riwayat aktivitas dan bacaan.

### B. Administrator

Administrator dapat:
- Login ke halaman administrasi.
- Mengelola data mahasiswa.
- Mengelola data e-book.
- Menambahkan, mengubah, dan menghapus data e-book.
- Mengelola kategori dan bidang kajian.
- Mengelola kriteria TOPSIS.
- Mengelola bobot setiap kriteria.
- Mengatur jenis kriteria benefit atau cost.
- Mengelola nilai alternatif e-book.
- Melihat statistik aktivitas mahasiswa.
- Melihat riwayat perhitungan TOPSIS.
- Melihat hasil ranking rekomendasi.
- Melakukan import dan export data.

## 5. WEBSITE STRUCTURE

### A. Public Landing Page

Buat halaman utama yang memperkenalkan platform.

Bagian yang harus tersedia:

1. Navigation Bar
   - Logo dan nama aplikasi.
   - Beranda.
   - Jelajahi E-Book.
   - Tentang.
   - Login.
   - Registrasi.

2. Hero Section
   - Headline yang mengajak mahasiswa menemukan referensi akademik.
   - Deskripsi singkat tentang koleksi publikasi DPR RI.
   - CTA: Jelajahi Koleksi.
   - CTA: Mulai Rekomendasi.
   - Visualisasi koleksi buku yang menarik dan profesional.

3. Featured E-Books
   - Menampilkan beberapa e-book unggulan.
   - Cover buku.
   - Judul.
   - Tahun terbit.
   - Kategori.
   - Tombol detail.

4. Browse by Subject
   - Hukum.
   - Politik.
   - Pemerintahan.
   - Kebijakan Publik.
   - Sosial.
   - Ekonomi dan bidang terkait.

5. How It Works
   - Pilih minat akademik.
   - Sistem menganalisis kriteria.
   - TOPSIS menghitung preferensi.
   - Mahasiswa mendapatkan rekomendasi.

6. About Platform
   - Penjelasan tujuan penelitian.
   - Informasi sumber publikasi DPR RI.

7. Footer
   - Informasi aplikasi.
   - Sumber data.
   - Kontak dan informasi pendukung.

Landing page harus mengutamakan ketertarikan mahasiswa terhadap buku, bukan langsung menampilkan penjelasan teknis algoritma.

### B. Student Dashboard

Dashboard mahasiswa memiliki:

- Greeting berdasarkan nama pengguna.
- Ringkasan jumlah e-book.
- Rekomendasi e-book.
- E-book terbaru.
- Kategori populer.
- Riwayat aktivitas.
- Quick access menuju katalog dan rekomendasi.

### C. E-Book Catalog

Buat katalog e-book dengan fitur:

- Search judul buku.
- Filter bidang kajian.
- Filter kategori.
- Filter tahun terbit.
- Sorting terbaru dan terlama.
- Pagination.
- Tampilan grid dan list.

Setiap item buku menampilkan:
- Cover.
- Judul.
- Penulis.
- Tahun terbit.
- Kategori.
- Deskripsi singkat.
- Tombol Detail.

### D. E-Book Detail

Halaman detail harus menampilkan:

- Cover buku.
- Judul lengkap.
- Penulis.
- Tahun terbit.
- Penerbit.
- Kategori.
- Deskripsi.
- Bidang kajian.
- Link sumber atau dokumen resmi DPR RI.
- Tombol baca atau akses e-book.
- Tombol favorit.

### E. Recommendation Page

Ini merupakan fitur utama aplikasi.

Mahasiswa dapat melakukan proses rekomendasi dengan:

1. Memilih bidang minat akademik.
2. Memilih subbidang atau topik yang diminati.
3. Mengonfirmasi preferensi yang digunakan.
4. Menjalankan proses rekomendasi.
5. Sistem melakukan perhitungan TOPSIS.
6. Sistem menampilkan hasil ranking.

Hasil rekomendasi menampilkan:

- Ranking.
- Cover buku.
- Judul e-book.
- Bidang kajian.
- Nilai preferensi (V).
- Keterangan relevansi.
- Tombol detail.

Sediakan halaman detail hasil perhitungan yang memperlihatkan transparansi proses TOPSIS.

### F. Admin Dashboard

Dashboard administrator memiliki:

- Total e-book.
- Total mahasiswa.
- Total kategori.
- Total rekomendasi.
- Grafik aktivitas mahasiswa.
- Grafik distribusi e-book berdasarkan kategori.
- Daftar e-book terbaru.
- Ringkasan aktivitas sistem.

Buat sidebar navigasi yang profesional dan responsif.

## 6. IMPLEMENTASI METODE TOPSIS

Metode yang digunakan wajib mengikuti metode TOPSIS (Technique for Order of Preference by Similarity to Ideal Solution).

Jangan mengganti metode dengan SAW, MOORA, AHP, atau metode lainnya.

### Kriteria Penelitian

Gunakan delapan kriteria berikut sesuai proposal skripsi:

| Kode | Kriteria |
|---|---|
| C1 | Kesesuaian minat mahasiswa |
| C2 | Relevansi bidang kajian |
| C3 | Kedalaman materi |
| C4 | Kemutakhiran tahun terbit |
| C5 | Relevansi akademik |
| C6 | Kelengkapan materi |
| C7 | Kemudahan dipahami |
| C8 | Aksesibilitas e-book |

Setiap kriteria harus memiliki:
- Kode kriteria.
- Nama kriteria.
- Deskripsi.
- Bobot.
- Jenis kriteria (benefit/cost).
- Status aktif.

Bobot kriteria harus dapat diatur melalui administrator.

Jangan mengarang bobot final. Sediakan konfigurasi awal yang dapat diisi setelah bobot penelitian ditetapkan berdasarkan dasar akademis.

### Tahapan Perhitungan TOPSIS

Implementasikan seluruh tahapan secara matematis:

**1. Penentuan Bobot**

Normalisasi bobot:

w_j = bobot_j / total seluruh bobot

Pastikan total bobot normalisasi bernilai 1.

**2. Matriks Keputusan**

Susun matriks keputusan X berdasarkan nilai setiap alternatif e-book terhadap delapan kriteria.

**3. Normalisasi Matriks Keputusan**

Gunakan normalisasi Euclidean:

r_ij = x_ij / √Σ(x_ij²)

**4. Matriks Ternormalisasi Terbobot**

y_ij = w_j × r_ij

**5. Solusi Ideal Positif dan Negatif**

Tentukan A+ dan A- berdasarkan jenis kriteria benefit atau cost.

**6. Jarak Solusi Ideal**

Gunakan Euclidean Distance:

D_i+ = √Σ(y_ij - A_j+)²

D_i- = √Σ(y_ij - A_j-)²

**7. Nilai Preferensi**

V_i = D_i- / (D_i+ + D_i-)

**8. Ranking**

Urutkan alternatif berdasarkan nilai preferensi tertinggi.

Alternatif dengan nilai preferensi tertinggi menjadi rekomendasi utama.

### Ketentuan Penting Algoritma

- Seluruh perhitungan dilakukan melalui PHP Native.
- Jangan menggunakan JavaScript untuk menggantikan perhitungan utama TOPSIS.
- Hasil perhitungan harus dapat diverifikasi dengan perhitungan manual.
- Simpan hasil perhitungan dan parameter yang digunakan.
- Pastikan pembagian dengan nol ditangani.
- Pastikan data kosong atau tidak valid tidak menyebabkan hasil perhitungan keliru.
- Pastikan jenis benefit dan cost diterapkan secara benar.
- Jangan menghasilkan ranking jika data kriteria belum lengkap.
- Berikan penjelasan proses perhitungan agar dapat digunakan untuk keperluan penelitian.

## 7. SISTEM PENILAIAN ALTERNATIF

Setiap e-book harus mempunyai nilai terhadap delapan kriteria.

Sistem harus menyediakan mekanisme penilaian yang jelas.

Contoh pendekatan:
- Kesesuaian minat: berdasarkan kecocokan topik buku dengan preferensi mahasiswa.
- Relevansi bidang kajian: berdasarkan kesesuaian buku dengan bidang Hukum atau Ilmu Sosial Politik.
- Kedalaman materi: berdasarkan tingkat kedalaman pembahasan.
- Kemutakhiran tahun terbit: berdasarkan usia publikasi.
- Relevansi akademik: berdasarkan kegunaan buku untuk kegiatan akademik.
- Kelengkapan materi: berdasarkan cakupan pembahasan.
- Kemudahan dipahami: berdasarkan tingkat keterbacaan.
- Aksesibilitas: berdasarkan ketersediaan akses dokumen.

PENTING:
Jangan menetapkan skala, rumus konversi, atau nilai kriteria secara sembarangan.

Sediakan pengaturan skala penilaian, panduan penilaian, serta sumber data setiap nilai agar dapat dipertanggungjawabkan secara akademis.

Jika menggunakan penilaian admin, sediakan form penilaian dan dokumentasi dasar penilaiannya.

Jika menggunakan data aktivitas mahasiswa, pisahkan data aktivitas aktual dari penilaian akademik yang diberikan administrator.

Jangan mengklaim memiliki data log keterbacaan DPR RI apabila data tersebut belum tersedia atau belum diperoleh.

## 8. DATABASE DESIGN

Gunakan PostgreSQL dengan desain relasional.

Buat tabel minimal berikut:

1. users
2. student_profiles
3. ebooks
4. categories
5. subjects
6. ebook_subjects
7. criteria
8. criterion_weights
9. ebook_criterion_scores
10. student_interests
11. reading_histories
12. favorites
13. topsis_calculations
14. topsis_calculation_details
15. activity_logs

Buat relasi antar-tabel menggunakan foreign key.

Perhatikan:
- Primary key.
- Foreign key.
- Unique constraint.
- Index.
- Timestamp created_at dan updated_at.
- Referential integrity.
- Normalisasi database.
- Konsistensi transaksi.

Hindari duplikasi data.

Sediakan file SQL untuk membuat seluruh database beserta tabel, relasi, dan initial data yang diperlukan.

## 9. SECURITY

Implementasikan keamanan aplikasi:

- Password menggunakan password_hash() dan password_verify().
- PDO prepared statements.
- Proteksi SQL Injection.
- Proteksi XSS dengan escaping output.
- CSRF token untuk setiap form yang mengubah data.
- Session regeneration setelah login.
- Role-based access control.
- Validasi input di sisi server.
- Pembatasan akses halaman berdasarkan role.
- Validasi upload file.
- Jangan menyimpan password dalam bentuk plaintext.
- Konfigurasi database dan secret melalui .env.
- Jangan menampilkan detail error database kepada pengguna.

## 10. PROJECT STRUCTURE

Gunakan struktur modular seperti berikut:

project/
│
├── app/
│   ├── Config/
│   ├── Controllers/
│   ├── Models/
│   ├── Services/
│   │   └── TopsisService.php
│   ├── Middleware/
│   ├── Helpers/
│   └── Validators/
│
├── public/
│   ├── assets/
│   │   ├── css/
│   │   ├── js/
│   │   ├── images/
│   │   └── uploads/
│   └── index.php
│
├── resources/
│   └── views/
│       ├── layouts/
│       ├── auth/
│       ├── landing/
│       ├── student/
│       ├── ebooks/
│       ├── recommendations/
│       └── admin/
│
├── routes/
│   └── web.php
│
├── database/
│   ├── migrations/
│   ├── seeds/
│   └── schema.sql
│
├── storage/
│   └── logs/
│
├── .env.example
├── .gitignore
└── README.md

Silakan menyesuaikan struktur jika diperlukan, tetapi pertahankan pemisahan tanggung jawab antar-komponen.

## 11. DATA MANAGEMENT

Sistem harus mendukung pengelolaan data e-book DPR RI.

Data e-book minimal:
- Judul.
- Penulis.
- Tahun terbit.
- Penerbit.
- Kategori.
- Bidang kajian.
- Deskripsi.
- Cover.
- URL dokumen resmi.
- Status publikasi.

Sediakan:
- CRUD e-book.
- Import data menggunakan CSV.
- Export data.
- Validasi duplikasi.
- Pencarian.
- Pagination.

Jangan membuat data buku palsu seolah-olah merupakan publikasi resmi DPR RI.

Untuk development, data dummy boleh digunakan tetapi harus diberi label DEMO.

## 12. TESTING

Lakukan pengujian berikut:

**Functional Testing**
- Registrasi.
- Login.
- Logout.
- CRUD e-book.
- CRUD kriteria.
- Pengaturan bobot.
- Input nilai alternatif.
- Proses rekomendasi.
- Perhitungan TOPSIS.
- Riwayat rekomendasi.
- Hak akses admin dan mahasiswa.

**TOPSIS Calculation Testing**

Buat dataset pengujian sederhana yang memungkinkan hasil perhitungan PHP dibandingkan dengan perhitungan manual.

Verifikasi:
- Normalisasi matriks.
- Matriks terbobot.
- Solusi ideal positif dan negatif.
- Jarak ideal.
- Nilai preferensi.
- Ranking akhir.

**Security Testing**
- SQL Injection.
- XSS.
- CSRF.
- Unauthorized access.
- Invalid upload.

## 13. DEVELOPMENT WORKFLOW

Kerjakan aplikasi secara bertahap.

Tahap 1 — Project Foundation
- Setup struktur folder.
- Setup konfigurasi PHP.
- Setup koneksi PostgreSQL.
- Buat schema database.
- Setup Tailwind CSS.

Tahap 2 — Authentication
- Login.
- Registrasi mahasiswa.
- Role management.
- Session security.

Tahap 3 — E-Book Management
- Landing page.
- Katalog e-book.
- Detail e-book.
- CRUD admin.

Tahap 4 — Criteria Management
- Pengelolaan delapan kriteria.
- Pengaturan bobot.
- Jenis benefit/cost.
- Sistem penilaian alternatif.

Tahap 5 — TOPSIS Engine
- Implementasi TopsisService.php.
- Perhitungan matematis.
- Validasi hasil.
- Ranking rekomendasi.
- Riwayat perhitungan.

Tahap 6 — Dashboard & Analytics
- Dashboard mahasiswa.
- Dashboard admin.
- Statistik.
- Visualisasi data.

Tahap 7 — Testing & Finalization
- Pengujian seluruh fitur.
- Perbaikan bug.
- Optimasi query.
- Responsive testing.
- Dokumentasi instalasi.

## 14. EXPECTED OUTPUT

Saya mengharapkan hasil berupa aplikasi web yang:

1. Benar-benar berfungsi dan terhubung ke PostgreSQL.
2. Menggunakan PHP Native tanpa framework backend.
3. Menggunakan Tailwind CSS untuk desain antarmuka.
4. Memiliki autentikasi mahasiswa dan administrator.
5. Memiliki fitur pengelolaan katalog e-book DPR RI.
6. Mengimplementasikan algoritma TOPSIS secara benar.
7. Menampilkan hasil rekomendasi beserta detail perhitungannya.
8. Memiliki desain profesional, modern, dan responsif.
9. Aman dan memiliki struktur kode yang mudah dipelihara.
10. Siap dijalankan secara lokal maupun dideploy ke VPS.

## 15. FINAL INSTRUCTIONS

Sebelum mulai coding:

1. Analisis seluruh kebutuhan aplikasi.
2. Buat rancangan arsitektur sistem.
3. Buat ERD dan relasi database.
4. Buat rancangan halaman dan user flow.
5. Pastikan alur algoritma TOPSIS sesuai dengan proposal penelitian.
6. Identifikasi kebutuhan data yang belum tersedia.

Jangan langsung membuat semua halaman tanpa perencanaan.

Setelah perencanaan selesai, lanjutkan implementasi secara bertahap sampai aplikasi benar-benar berjalan.

Jangan membuat tombol yang hanya menjadi dekorasi. Setiap tombol, form, filter, menu, dan fitur harus memiliki fungsi nyata.

Jangan menghilangkan fitur utama hanya demi menyederhanakan development.

Prioritaskan akurasi algoritma TOPSIS, konsistensi data, kualitas UI/UX, keamanan, dan kemudahan penggunaan.

**TARGET AKHIR: Aplikasi SPK rekomendasi e-book DPR RI yang layak digunakan sebagai implementasi penelitian skripsi Teknik Informatika, bukan sekadar website demo.**