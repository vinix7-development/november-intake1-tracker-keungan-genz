-- Web-App Tracker Keuangan Pribadi & Pencegahan Utang Paylater Gen Z: skema awal (nominal dalam rupiah, BIGINT)
CREATE TABLE users (
    id             BIGSERIAL PRIMARY KEY,
    name           TEXT NOT NULL,
    email          TEXT NOT NULL UNIQUE,
    password_hash  TEXT NOT NULL,
    xp             INTEGER NOT NULL DEFAULT 0,
    ratio_warn     SMALLINT NOT NULL DEFAULT 20,   -- % kuning
    ratio_danger   SMALLINT NOT NULL DEFAULT 30,   -- % merah
    created_at     TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE TABLE categories (
    id       BIGSERIAL PRIMARY KEY,
    user_id  BIGINT REFERENCES users(id) ON DELETE CASCADE,  -- NULL = kategori bawaan
    name     TEXT NOT NULL,
    kind     TEXT NOT NULL CHECK (kind IN ('income', 'expense'))
);

CREATE TABLE transactions (
    id           BIGSERIAL PRIMARY KEY,
    user_id      BIGINT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    category_id  BIGINT NOT NULL REFERENCES categories(id),
    amount       BIGINT NOT NULL CHECK (amount > 0),
    kind         TEXT NOT NULL CHECK (kind IN ('income', 'expense')),
    note         TEXT,
    occurred_on  DATE NOT NULL,
    created_at   TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE TABLE budgets (
    id           BIGSERIAL PRIMARY KEY,
    user_id      BIGINT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    category_id  BIGINT NOT NULL REFERENCES categories(id),
    month        DATE NOT NULL,          -- tanggal 1 tiap bulan
    limit_amount BIGINT NOT NULL CHECK (limit_amount > 0),
    UNIQUE (user_id, category_id, month)
);

CREATE TABLE paylater_loans (
    id               BIGSERIAL PRIMARY KEY,
    user_id          BIGINT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    provider         TEXT NOT NULL,       -- diisi manual oleh pengguna
    item             TEXT NOT NULL,
    principal        BIGINT NOT NULL CHECK (principal > 0),
    total_payable    BIGINT NOT NULL CHECK (total_payable >= principal),
    tenor_months     SMALLINT NOT NULL CHECK (tenor_months > 0),
    first_due_date   DATE NOT NULL,
    status           TEXT NOT NULL DEFAULT 'active' CHECK (status IN ('active', 'paid_off')),
    created_at       TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE TABLE paylater_installments (
    id          BIGSERIAL PRIMARY KEY,
    loan_id     BIGINT NOT NULL REFERENCES paylater_loans(id) ON DELETE CASCADE,
    seq         SMALLINT NOT NULL,
    due_date    DATE NOT NULL,
    amount      BIGINT NOT NULL CHECK (amount > 0),
    paid_at     TIMESTAMPTZ,
    UNIQUE (loan_id, seq)
);

CREATE TABLE achievements (
    id          BIGSERIAL PRIMARY KEY,
    user_id     BIGINT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    code        TEXT NOT NULL,           -- mis. 'streak_7', 'bebas_paylater_bulan', 'lunas'
    ref_id      BIGINT,                  -- mis. loan_id untuk badge 'lunas'
    xp          INTEGER NOT NULL DEFAULT 0,
    earned_at   TIMESTAMPTZ NOT NULL DEFAULT now(),
    UNIQUE NULLS NOT DISTINCT (user_id, code, ref_id)
);

CREATE INDEX idx_tx_user_date ON transactions (user_id, occurred_on DESC);
CREATE INDEX idx_inst_due_unpaid ON paylater_installments (due_date) WHERE paid_at IS NULL;
