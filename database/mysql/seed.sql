-- ============================================================
-- Data awal Pustaka DPR
-- ============================================================

START TRANSACTION;

INSERT INTO settings (`key`, value, description) VALUES
    ('score_min', '1', 'Nilai minimum skala penilaian alternatif'),
    ('score_max', '5', 'Nilai maksimum skala penilaian alternatif'),
    ('demo_scores', '0', 'Penanda apakah database berisi data penilaian DEMO'),
    ('app_initialized_at', CAST(NOW() AS CHAR), 'Waktu inisialisasi aplikasi')
ON DUPLICATE KEY UPDATE `key` = `key`;

INSERT INTO categories (name, slug, description) VALUES
    ('Buku Penerbitan', 'buku-penerbitan', 'Publikasi resmi yang diterbitkan oleh Sekretariat Jenderal DPR RI melalui portal e-media.')
ON DUPLICATE KEY UPDATE slug = slug;

INSERT INTO subjects (name, slug, field, description) VALUES
    ('Hukum', 'hukum', 'Hukum', 'Kajian hukum, perundang-undangan, peradilan, dan penegakan hukum.'),
    ('Politik', 'politik', 'Ilmu Sosial Politik', 'Kajian politik, demokrasi, pemilu, partai, dan diplomasi parlemen.'),
    ('Pemerintahan', 'pemerintahan', 'Ilmu Sosial Politik', 'Kajian pemerintahan, tata kelola, birokrasi, dan kelembagaan negara.'),
    ('Kebijakan Publik', 'kebijakan-publik', 'Ilmu Sosial Politik', 'Kajian kebijakan, anggaran, regulasi, dan pelayanan publik.'),
    ('Sosial', 'sosial', 'Ilmu Sosial Politik', 'Kajian masyarakat, kesejahteraan sosial, pemberdayaan, dan budaya.'),
    ('Ekonomi', 'ekonomi', 'Ilmu Sosial Politik', 'Kajian ekonomi, fiskal, keuangan, UMKM, dan pembangunan.')
ON DUPLICATE KEY UPDATE slug = slug;

INSERT INTO criteria (code, name, description, weight, criterion_type, scoring_method, sort_order) VALUES
    ('C1', 'Kesesuaian minat mahasiswa',
     'Tingkat kesesuaian isi e-book dengan kebutuhan dan minat akademik mahasiswa, dinilai secara manual berdasarkan isi buku.',
     NULL, 'benefit', 'admin', 1),
    ('C2', 'Relevansi bidang kajian',
     'Tingkat relevansi pembahasan e-book terhadap bidang kajian, dinilai secara manual berdasarkan isi buku.',
     NULL, 'benefit', 'admin', 2),
    ('C3', 'Kedalaman materi',
     'Tingkat kedalaman pembahasan materi dalam e-book berdasarkan penilaian akademik administrator.',
     NULL, 'benefit', 'admin', 3),
    ('C4', 'Kemutakhiran tahun terbit',
     'Tingkat kemutakhiran publikasi berdasarkan tahun terbit e-book.',
     NULL, 'benefit', 'admin', 4),
    ('C5', 'Relevansi akademik',
     'Tingkat kegunaan e-book sebagai referensi kegiatan akademik mahasiswa.',
     NULL, 'benefit', 'admin', 5),
    ('C6', 'Kelengkapan materi',
     'Tingkat kelengkapan cakupan pembahasan dalam e-book.',
     NULL, 'benefit', 'admin', 6),
    ('C7', 'Kemudahan dipahami',
     'Tingkat keterbacaan dan kemudahan pemahaman isi e-book.',
     NULL, 'benefit', 'admin', 7),
    ('C8', 'Aksesibilitas e-book',
     'Tingkat kemudahan akses dokumen e-book melalui sumber resmi DPR RI.',
     NULL, 'benefit', 'admin', 8)
ON DUPLICATE KEY UPDATE code = code;

INSERT INTO users (name, email, password_hash, role) VALUES
    ('Administrator', 'admin@pustakadpr.test', '$2y$12$ReUstZJdRmRe9EFlBhORkODTRq27utDRnAb.W02qX4.B3Ud4bCeE6', 'admin')
ON DUPLICATE KEY UPDATE email = email;

COMMIT;
