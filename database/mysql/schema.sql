-- ============================================================
-- Pustaka DPR — Sistem Pendukung Keputusan Rekomendasi E-Book DPR RI
-- Skema database MySQL 8.0.19+
-- ============================================================

-- ------------------------------------------------------------
-- Pengguna dan profil mahasiswa
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(120) NOT NULL,
    email           VARCHAR(160) NOT NULL UNIQUE,
    password_hash   TEXT NOT NULL,
    role            VARCHAR(20) NOT NULL DEFAULT 'student'
                    CHECK (role IN ('student', 'admin')),
    is_active       BOOLEAN NOT NULL DEFAULT TRUE,
    last_login_at   DATETIME(6),
    created_at      DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    updated_at      DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    KEY idx_users_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_as_ci;

CREATE TABLE IF NOT EXISTS student_profiles (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    user_id         INTEGER NOT NULL UNIQUE,
    nim             VARCHAR(30) UNIQUE,
    study_program   VARCHAR(120),
    faculty         VARCHAR(120),
    semester        SMALLINT CHECK (semester BETWEEN 1 AND 20),
    interest_field  VARCHAR(80),
    bio             TEXT,
    created_at      DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    updated_at      DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_as_ci;

-- ------------------------------------------------------------
-- Katalog e-book
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS categories (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(120) NOT NULL UNIQUE,
    slug            VARCHAR(140) NOT NULL UNIQUE,
    description     TEXT,
    created_at      DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    updated_at      DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_as_ci;

CREATE TABLE IF NOT EXISTS subjects (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(120) NOT NULL UNIQUE,
    slug            VARCHAR(140) NOT NULL UNIQUE,
    field           VARCHAR(80) NOT NULL,
    description     TEXT,
    created_at      DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    updated_at      DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    KEY idx_subjects_field (field)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_as_ci;

CREATE TABLE IF NOT EXISTS ebooks (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    external_id         VARCHAR(60) UNIQUE,
    title               VARCHAR(300) NOT NULL,
    author              VARCHAR(200),
    publisher           VARCHAR(200),
    publication_year    SMALLINT CHECK (publication_year BETWEEN 1900 AND 2100),
    category_id         INTEGER,
    description         TEXT,
    cover_url           TEXT,
    source_url          TEXT,
    page_count          INTEGER CHECK (page_count IS NULL OR page_count > 0),
    publication_status  VARCHAR(20) NOT NULL DEFAULT 'published'
                        CHECK (publication_status IN ('draft', 'published', 'archived')),
    is_featured         BOOLEAN NOT NULL DEFAULT FALSE,
    created_at          DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    updated_at          DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE SET NULL,
    KEY idx_ebooks_status (publication_status),
    KEY idx_ebooks_category (category_id),
    KEY idx_ebooks_year (publication_year),
    KEY idx_ebooks_title (title),
    KEY idx_ebooks_created (created_at DESC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_as_ci;

CREATE TABLE IF NOT EXISTS ebook_subjects (
    ebook_id        INTEGER NOT NULL,
    subject_id      INTEGER NOT NULL,
    PRIMARY KEY (ebook_id, subject_id),
    FOREIGN KEY (ebook_id) REFERENCES ebooks (id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects (id) ON DELETE CASCADE,
    KEY idx_ebook_subjects_subject (subject_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_as_ci;

-- ------------------------------------------------------------
-- Kriteria TOPSIS
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS criteria (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    code            VARCHAR(10) NOT NULL UNIQUE,
    name            VARCHAR(160) NOT NULL,
    description     TEXT,
    weight          NUMERIC(8, 4) CHECK (weight IS NULL OR weight >= 0),
    criterion_type  VARCHAR(10) NOT NULL DEFAULT 'benefit'
                    CHECK (criterion_type IN ('benefit', 'cost')),
    scoring_method  VARCHAR(20) NOT NULL DEFAULT 'admin'
                    CHECK (scoring_method IN ('admin', 'interest_match', 'field_match')),
    is_active       BOOLEAN NOT NULL DEFAULT TRUE,
    sort_order      SMALLINT NOT NULL DEFAULT 0,
    created_at      DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    updated_at      DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_as_ci;

CREATE TABLE IF NOT EXISTS criterion_weights (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    criterion_id    INTEGER NOT NULL,
    weight          NUMERIC(8, 4) NOT NULL CHECK (weight >= 0),
    note            TEXT,
    changed_by      INTEGER,
    created_at      DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    FOREIGN KEY (criterion_id) REFERENCES criteria (id) ON DELETE CASCADE,
    FOREIGN KEY (changed_by) REFERENCES users (id) ON DELETE SET NULL,
    KEY idx_criterion_weights_criterion (criterion_id, created_at DESC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_as_ci;

CREATE TABLE IF NOT EXISTS ebook_criterion_scores (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    ebook_id        INTEGER NOT NULL,
    criterion_id    INTEGER NOT NULL,
    score           NUMERIC(6, 2) NOT NULL CHECK (score >= 0),
    note            TEXT,
    updated_by      INTEGER,
    created_at      DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    updated_at      DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    UNIQUE (ebook_id, criterion_id),
    FOREIGN KEY (ebook_id) REFERENCES ebooks (id) ON DELETE CASCADE,
    FOREIGN KEY (criterion_id) REFERENCES criteria (id) ON DELETE CASCADE,
    FOREIGN KEY (updated_by) REFERENCES users (id) ON DELETE SET NULL,
    KEY idx_scores_criterion (criterion_id),
    KEY idx_scores_ebook (ebook_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_as_ci;

-- ------------------------------------------------------------
-- Interaksi mahasiswa
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS student_interests (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    user_id         INTEGER NOT NULL,
    subject_id      INTEGER NOT NULL,
    created_at      DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    UNIQUE (user_id, subject_id),
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects (id) ON DELETE CASCADE,
    KEY idx_student_interests_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_as_ci;

CREATE TABLE IF NOT EXISTS reading_histories (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    user_id         INTEGER NOT NULL,
    ebook_id        INTEGER NOT NULL,
    activity_type   VARCHAR(30) NOT NULL DEFAULT 'view'
                    CHECK (activity_type IN ('view', 'open_source', 'recommendation')),
    created_at      DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    FOREIGN KEY (ebook_id) REFERENCES ebooks (id) ON DELETE CASCADE,
    KEY idx_reading_histories_user (user_id, created_at DESC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_as_ci;

CREATE TABLE IF NOT EXISTS favorites (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    user_id         INTEGER NOT NULL,
    ebook_id        INTEGER NOT NULL,
    created_at      DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    UNIQUE (user_id, ebook_id),
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    FOREIGN KEY (ebook_id) REFERENCES ebooks (id) ON DELETE CASCADE,
    KEY idx_favorites_user (user_id, created_at DESC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_as_ci;

-- ------------------------------------------------------------
-- Riwayat perhitungan TOPSIS
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS topsis_calculations (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    user_id             INTEGER NOT NULL,
    status              VARCHAR(20) NOT NULL DEFAULT 'completed'
                        CHECK (status IN ('completed', 'failed')),
    interest_field      VARCHAR(80),
    subject_ids         JSON NOT NULL DEFAULT (JSON_ARRAY()),
    subject_names       JSON NOT NULL DEFAULT (JSON_ARRAY()),
    criteria_snapshot   JSON NOT NULL,
    weights_raw         JSON NOT NULL,
    weights_normalized  JSON NOT NULL,
    ideal_positive      JSON,
    ideal_negative      JSON,
    candidate_count     INTEGER NOT NULL DEFAULT 0,
    excluded_count      INTEGER NOT NULL DEFAULT 0,
    top_ebook_id        INTEGER,
    created_at          DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    updated_at          DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    FOREIGN KEY (top_ebook_id) REFERENCES ebooks (id) ON DELETE SET NULL,
    KEY idx_topsis_calculations_user (user_id, created_at DESC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_as_ci;

CREATE TABLE IF NOT EXISTS topsis_calculation_details (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    calculation_id      INTEGER NOT NULL,
    ebook_id            INTEGER NOT NULL,
    rank_position       INTEGER NOT NULL,
    d_plus              NUMERIC(14, 8) NOT NULL,
    d_minus             NUMERIC(14, 8) NOT NULL,
    preference          NUMERIC(14, 8) NOT NULL,
    raw_scores          JSON NOT NULL,
    normalized_scores   JSON NOT NULL,
    weighted_scores     JSON NOT NULL,
    UNIQUE (calculation_id, ebook_id),
    UNIQUE (calculation_id, rank_position),
    FOREIGN KEY (calculation_id) REFERENCES topsis_calculations (id) ON DELETE CASCADE,
    FOREIGN KEY (ebook_id) REFERENCES ebooks (id) ON DELETE CASCADE,
    KEY idx_topsis_details_calculation (calculation_id, rank_position)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_as_ci;

-- ------------------------------------------------------------
-- Log aktivitas dan pengaturan aplikasi
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS activity_logs (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    user_id         INTEGER,
    action          VARCHAR(80) NOT NULL,
    description     TEXT,
    entity_type     VARCHAR(50),
    entity_id       INTEGER,
    ip_address      VARCHAR(45),
    user_agent      TEXT,
    created_at      DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE SET NULL,
    KEY idx_activity_logs_created (created_at DESC),
    KEY idx_activity_logs_user (user_id, created_at DESC),
    KEY idx_activity_logs_action (action)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_as_ci;

CREATE TABLE IF NOT EXISTS settings (
    `key`             VARCHAR(80) PRIMARY KEY,
    value           TEXT,
    description     TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_as_ci;

-- ------------------------------------------------------------
-- Staging data hasil pengambilan dari portal e-media DPR RI
-- Tabel ini menerima data_book.sql apa adanya.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS ebook_showcase (
    id              INTEGER PRIMARY KEY,
    external_id     BIGINT,
    title           TEXT NOT NULL,
    description     TEXT,
    cover_image_url TEXT,
    source_url      TEXT,
    page_count      INTEGER,
    category        TEXT,
    published_at    DATETIME(6),
    scraped_at      DATETIME(6),
    imported_at     DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    KEY idx_ebook_showcase_external (external_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_as_ci;
