BEGIN;

UPDATE criteria
SET scoring_method = 'admin',
    description = CASE description
        WHEN 'Tingkat kecocokan topik e-book dengan subbidang minat yang dipilih mahasiswa. Dihitung otomatis dari irisan bidang kajian e-book dengan subbidang minat mahasiswa.'
        THEN 'Tingkat kesesuaian isi e-book dengan kebutuhan dan minat akademik mahasiswa, dinilai secara manual berdasarkan isi buku.'
        WHEN 'Tingkat kesesuaian bidang kajian e-book dengan bidang minat akademik mahasiswa (Hukum atau Ilmu Sosial Politik). Dihitung otomatis dari proporsi bidang kajian e-book yang sesuai.'
        THEN 'Tingkat relevansi pembahasan e-book terhadap bidang kajian, dinilai secara manual berdasarkan isi buku.'
        ELSE description
    END
WHERE code IN ('C1', 'C2') AND scoring_method IN ('interest_match', 'field_match');

COMMIT;
