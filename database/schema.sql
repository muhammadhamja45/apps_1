-- ============================================================
-- Pustaka DPR — Sistem Pendukung Keputusan Rekomendasi E-Book DPR RI
-- Skema database PostgreSQL
-- ============================================================

BEGIN;

CREATE OR REPLACE FUNCTION set_updated_at()
RETURNS TRIGGER AS $$
BEGIN
    NEW.updated_at = NOW();
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

-- ------------------------------------------------------------
-- Pengguna dan profil mahasiswa
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id              SERIAL PRIMARY KEY,
    name            VARCHAR(120) NOT NULL,
    email           VARCHAR(160) NOT NULL UNIQUE,
    password_hash   TEXT NOT NULL,
    role            VARCHAR(20) NOT NULL DEFAULT 'student'
                    CHECK (role IN ('student', 'admin')),
    is_active       BOOLEAN NOT NULL DEFAULT TRUE,
    last_login_at   TIMESTAMPTZ,
    created_at      TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at      TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_users_role ON users (role);

CREATE TABLE IF NOT EXISTS student_profiles (
    id              SERIAL PRIMARY KEY,
    user_id         INTEGER NOT NULL UNIQUE REFERENCES users (id) ON DELETE CASCADE,
    nim             VARCHAR(30) UNIQUE,
    study_program   VARCHAR(120),
    faculty         VARCHAR(120),
    semester        SMALLINT CHECK (semester BETWEEN 1 AND 20),
    interest_field  VARCHAR(80),
    bio             TEXT,
    created_at      TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at      TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

-- ------------------------------------------------------------
-- Katalog e-book
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS categories (
    id              SERIAL PRIMARY KEY,
    name            VARCHAR(120) NOT NULL UNIQUE,
    slug            VARCHAR(140) NOT NULL UNIQUE,
    description     TEXT,
    created_at      TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at      TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS subjects (
    id              SERIAL PRIMARY KEY,
    name            VARCHAR(120) NOT NULL UNIQUE,
    slug            VARCHAR(140) NOT NULL UNIQUE,
    field           VARCHAR(80) NOT NULL,
    description     TEXT,
    created_at      TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at      TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_subjects_field ON subjects (field);

CREATE TABLE IF NOT EXISTS ebooks (
    id                  SERIAL PRIMARY KEY,
    external_id         VARCHAR(60) UNIQUE,
    title               VARCHAR(300) NOT NULL,
    author              VARCHAR(200),
    publisher           VARCHAR(200),
    publication_year    SMALLINT CHECK (publication_year BETWEEN 1900 AND 2100),
    category_id         INTEGER REFERENCES categories (id) ON DELETE SET NULL,
    description         TEXT,
    cover_url           TEXT,
    source_url          TEXT,
    page_count          INTEGER CHECK (page_count IS NULL OR page_count > 0),
    publication_status  VARCHAR(20) NOT NULL DEFAULT 'published'
                        CHECK (publication_status IN ('draft', 'published', 'archived')),
    is_featured         BOOLEAN NOT NULL DEFAULT FALSE,
    created_at          TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at          TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_ebooks_status ON ebooks (publication_status);
CREATE INDEX IF NOT EXISTS idx_ebooks_category ON ebooks (category_id);
CREATE INDEX IF NOT EXISTS idx_ebooks_year ON ebooks (publication_year);
CREATE INDEX IF NOT EXISTS idx_ebooks_title ON ebooks (LOWER(title));
CREATE INDEX IF NOT EXISTS idx_ebooks_created ON ebooks (created_at DESC);

CREATE TABLE IF NOT EXISTS ebook_subjects (
    ebook_id        INTEGER NOT NULL REFERENCES ebooks (id) ON DELETE CASCADE,
    subject_id      INTEGER NOT NULL REFERENCES subjects (id) ON DELETE CASCADE,
    PRIMARY KEY (ebook_id, subject_id)
);

CREATE INDEX IF NOT EXISTS idx_ebook_subjects_subject ON ebook_subjects (subject_id);

-- ------------------------------------------------------------
-- Kriteria TOPSIS
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS criteria (
    id              SERIAL PRIMARY KEY,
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
    created_at      TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at      TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS criterion_weights (
    id              SERIAL PRIMARY KEY,
    criterion_id    INTEGER NOT NULL REFERENCES criteria (id) ON DELETE CASCADE,
    weight          NUMERIC(8, 4) NOT NULL CHECK (weight >= 0),
    note            TEXT,
    changed_by      INTEGER REFERENCES users (id) ON DELETE SET NULL,
    created_at      TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_criterion_weights_criterion ON criterion_weights (criterion_id, created_at DESC);

CREATE TABLE IF NOT EXISTS ebook_criterion_scores (
    id              SERIAL PRIMARY KEY,
    ebook_id        INTEGER NOT NULL REFERENCES ebooks (id) ON DELETE CASCADE,
    criterion_id    INTEGER NOT NULL REFERENCES criteria (id) ON DELETE CASCADE,
    score           NUMERIC(6, 2) NOT NULL CHECK (score >= 0),
    note            TEXT,
    updated_by      INTEGER REFERENCES users (id) ON DELETE SET NULL,
    created_at      TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at      TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    UNIQUE (ebook_id, criterion_id)
);

CREATE INDEX IF NOT EXISTS idx_scores_criterion ON ebook_criterion_scores (criterion_id);
CREATE INDEX IF NOT EXISTS idx_scores_ebook ON ebook_criterion_scores (ebook_id);

-- ------------------------------------------------------------
-- Interaksi mahasiswa
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS student_interests (
    id              SERIAL PRIMARY KEY,
    user_id         INTEGER NOT NULL REFERENCES users (id) ON DELETE CASCADE,
    subject_id      INTEGER NOT NULL REFERENCES subjects (id) ON DELETE CASCADE,
    created_at      TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    UNIQUE (user_id, subject_id)
);

CREATE INDEX IF NOT EXISTS idx_student_interests_user ON student_interests (user_id);

CREATE TABLE IF NOT EXISTS reading_histories (
    id              SERIAL PRIMARY KEY,
    user_id         INTEGER NOT NULL REFERENCES users (id) ON DELETE CASCADE,
    ebook_id        INTEGER NOT NULL REFERENCES ebooks (id) ON DELETE CASCADE,
    activity_type   VARCHAR(30) NOT NULL DEFAULT 'view'
                    CHECK (activity_type IN ('view', 'open_source', 'recommendation')),
    created_at      TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_reading_histories_user ON reading_histories (user_id, created_at DESC);

CREATE TABLE IF NOT EXISTS favorites (
    id              SERIAL PRIMARY KEY,
    user_id         INTEGER NOT NULL REFERENCES users (id) ON DELETE CASCADE,
    ebook_id        INTEGER NOT NULL REFERENCES ebooks (id) ON DELETE CASCADE,
    created_at      TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    UNIQUE (user_id, ebook_id)
);

CREATE INDEX IF NOT EXISTS idx_favorites_user ON favorites (user_id, created_at DESC);

-- ------------------------------------------------------------
-- Riwayat perhitungan TOPSIS
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS topsis_calculations (
    id                  SERIAL PRIMARY KEY,
    user_id             INTEGER NOT NULL REFERENCES users (id) ON DELETE CASCADE,
    status              VARCHAR(20) NOT NULL DEFAULT 'completed'
                        CHECK (status IN ('completed', 'failed')),
    interest_field      VARCHAR(80),
    subject_ids         JSONB NOT NULL DEFAULT '[]'::JSONB,
    subject_names       JSONB NOT NULL DEFAULT '[]'::JSONB,
    criteria_snapshot   JSONB NOT NULL,
    weights_raw         JSONB NOT NULL,
    weights_normalized  JSONB NOT NULL,
    ideal_positive      JSONB,
    ideal_negative      JSONB,
    candidate_count     INTEGER NOT NULL DEFAULT 0,
    excluded_count      INTEGER NOT NULL DEFAULT 0,
    top_ebook_id        INTEGER REFERENCES ebooks (id) ON DELETE SET NULL,
    created_at          TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at          TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_topsis_calculations_user ON topsis_calculations (user_id, created_at DESC);

CREATE TABLE IF NOT EXISTS topsis_calculation_details (
    id                  SERIAL PRIMARY KEY,
    calculation_id      INTEGER NOT NULL REFERENCES topsis_calculations (id) ON DELETE CASCADE,
    ebook_id            INTEGER NOT NULL REFERENCES ebooks (id) ON DELETE CASCADE,
    rank_position       INTEGER NOT NULL,
    d_plus              NUMERIC(14, 8) NOT NULL,
    d_minus             NUMERIC(14, 8) NOT NULL,
    preference          NUMERIC(14, 8) NOT NULL,
    raw_scores          JSONB NOT NULL,
    normalized_scores   JSONB NOT NULL,
    weighted_scores     JSONB NOT NULL,
    UNIQUE (calculation_id, ebook_id),
    UNIQUE (calculation_id, rank_position)
);

CREATE INDEX IF NOT EXISTS idx_topsis_details_calculation ON topsis_calculation_details (calculation_id, rank_position);

-- ------------------------------------------------------------
-- Log aktivitas dan pengaturan aplikasi
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS activity_logs (
    id              SERIAL PRIMARY KEY,
    user_id         INTEGER REFERENCES users (id) ON DELETE SET NULL,
    action          VARCHAR(80) NOT NULL,
    description     TEXT,
    entity_type     VARCHAR(50),
    entity_id       INTEGER,
    ip_address      VARCHAR(45),
    user_agent      TEXT,
    created_at      TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_activity_logs_created ON activity_logs (created_at DESC);
CREATE INDEX IF NOT EXISTS idx_activity_logs_user ON activity_logs (user_id, created_at DESC);
CREATE INDEX IF NOT EXISTS idx_activity_logs_action ON activity_logs (action);

CREATE TABLE IF NOT EXISTS settings (
    key             VARCHAR(80) PRIMARY KEY,
    value           TEXT,
    description     TEXT
);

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
    published_at    TIMESTAMPTZ,
    scraped_at      TIMESTAMPTZ,
    imported_at     TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_ebook_showcase_external ON ebook_showcase (external_id);

-- ------------------------------------------------------------
-- Trigger updated_at
-- ------------------------------------------------------------
DROP TRIGGER IF EXISTS trg_users_updated ON users;
CREATE TRIGGER trg_users_updated BEFORE UPDATE ON users
FOR EACH ROW EXECUTE FUNCTION set_updated_at();

DROP TRIGGER IF EXISTS trg_student_profiles_updated ON student_profiles;
CREATE TRIGGER trg_student_profiles_updated BEFORE UPDATE ON student_profiles
FOR EACH ROW EXECUTE FUNCTION set_updated_at();

DROP TRIGGER IF EXISTS trg_categories_updated ON categories;
CREATE TRIGGER trg_categories_updated BEFORE UPDATE ON categories
FOR EACH ROW EXECUTE FUNCTION set_updated_at();

DROP TRIGGER IF EXISTS trg_subjects_updated ON subjects;
CREATE TRIGGER trg_subjects_updated BEFORE UPDATE ON subjects
FOR EACH ROW EXECUTE FUNCTION set_updated_at();

DROP TRIGGER IF EXISTS trg_ebooks_updated ON ebooks;
CREATE TRIGGER trg_ebooks_updated BEFORE UPDATE ON ebooks
FOR EACH ROW EXECUTE FUNCTION set_updated_at();

DROP TRIGGER IF EXISTS trg_criteria_updated ON criteria;
CREATE TRIGGER trg_criteria_updated BEFORE UPDATE ON criteria
FOR EACH ROW EXECUTE FUNCTION set_updated_at();

DROP TRIGGER IF EXISTS trg_ebook_scores_updated ON ebook_criterion_scores;
CREATE TRIGGER trg_ebook_scores_updated BEFORE UPDATE ON ebook_criterion_scores
FOR EACH ROW EXECUTE FUNCTION set_updated_at();

DROP TRIGGER IF EXISTS trg_topsis_calculations_updated ON topsis_calculations;
CREATE TRIGGER trg_topsis_calculations_updated BEFORE UPDATE ON topsis_calculations
FOR EACH ROW EXECUTE FUNCTION set_updated_at();

COMMIT;
