CREATE TABLE IF NOT EXISTS urls (
    id bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    name varchar(255) NOT NULL UNIQUE,
    created_at timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS url_checks (
    id bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    url_id bigint NOT NULL REFERENCES urls (id) ON DELETE CASCADE,
    status_code integer,
    h1 text,
    title text,
    description text,
    created_at timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS url_checks_url_id_created_at_id_idx
    ON url_checks (url_id, created_at DESC, id DESC);
