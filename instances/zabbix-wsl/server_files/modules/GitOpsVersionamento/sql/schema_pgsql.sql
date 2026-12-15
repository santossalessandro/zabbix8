-- ============================================================================
-- Schema PostgreSQL do Módulo Zabbix 8.0: GITOps & Versionamento
-- Banco dedicado de módulos: modules_<ZABBIX_DB> (ex.: modules_zabbix8)
-- NUNCA escreve no banco nativo do Zabbix!
-- ============================================================================

CREATE TABLE IF NOT EXISTS gitops_repos (
    id SERIAL PRIMARY KEY,
    name VARCHAR(160) NOT NULL,
    provider VARCHAR(32) NOT NULL DEFAULT 'github',
    repo_url TEXT NOT NULL,
    branch VARCHAR(120) NOT NULL DEFAULT 'main',
    base_path VARCHAR(200) NOT NULL DEFAULT 'instances/zabbix-wsl',
    token_enc TEXT NOT NULL DEFAULT '',
    commit_author_name VARCHAR(120) NOT NULL DEFAULT 'Zabbix GitOps',
    commit_author_email VARCHAR(160) NOT NULL DEFAULT 'gitops@zabbix.local',
    verify_ssl BOOLEAN NOT NULL DEFAULT TRUE,
    enabled BOOLEAN NOT NULL DEFAULT TRUE,
    last_sync_at VARCHAR(64) NOT NULL DEFAULT '',
    last_commit_sha VARCHAR(64) NOT NULL DEFAULT '',
    last_commit_code VARCHAR(40) NOT NULL DEFAULT '',
    last_status VARCHAR(32) NOT NULL DEFAULT '',
    last_message TEXT NOT NULL DEFAULT '',
    created_at VARCHAR(64) NOT NULL DEFAULT '',
    updated_at VARCHAR(64) NOT NULL DEFAULT ''
);

CREATE TABLE IF NOT EXISTS gitops_settings (
    setting_key VARCHAR(80) PRIMARY KEY,
    value_json TEXT NOT NULL DEFAULT '{}',
    updated_by VARCHAR(120) NOT NULL DEFAULT '',
    updated_at VARCHAR(64) NOT NULL DEFAULT ''
);

CREATE TABLE IF NOT EXISTS gitops_sync_runs (
    id SERIAL PRIMARY KEY,
    repo_id INTEGER NOT NULL DEFAULT 0,
    repo_name VARCHAR(160) NOT NULL DEFAULT '',
    trigger_type VARCHAR(32) NOT NULL DEFAULT 'manual',
    actor VARCHAR(120) NOT NULL DEFAULT '',
    zabbix_author VARCHAR(160) NOT NULL DEFAULT '',
    status VARCHAR(32) NOT NULL DEFAULT 'ok',
    commit_sha VARCHAR(64) NOT NULL DEFAULT '',
    commit_code VARCHAR(40) NOT NULL DEFAULT '',
    commit_url TEXT NOT NULL DEFAULT '',
    files_changed INTEGER NOT NULL DEFAULT 0,
    categories_json TEXT NOT NULL DEFAULT '[]',
    summary TEXT NOT NULL DEFAULT '',
    details_json TEXT NOT NULL DEFAULT '{}',
    duration_ms INTEGER NOT NULL DEFAULT 0,
    created_at VARCHAR(64) NOT NULL DEFAULT '',
    created_epoch BIGINT NOT NULL DEFAULT 0
);

CREATE INDEX IF NOT EXISTS idx_gitops_runs_epoch ON gitops_sync_runs (created_epoch DESC);
CREATE INDEX IF NOT EXISTS idx_gitops_runs_repo ON gitops_sync_runs (repo_id, id DESC);

CREATE TABLE IF NOT EXISTS gitops_snapshot_hashes (
    repo_id INTEGER NOT NULL,
    file_path VARCHAR(360) NOT NULL,
    content_sha256 VARCHAR(64) NOT NULL,
    category VARCHAR(48) NOT NULL DEFAULT '',
    updated_at VARCHAR(64) NOT NULL DEFAULT '',
    PRIMARY KEY (repo_id, file_path)
);

-- Concede privilégios mínimos (sem DDL) ao papel de aplicação dos módulos, caso exista
DO $$
BEGIN
    IF EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'zbx_modules_app') THEN
        GRANT SELECT, INSERT, UPDATE, DELETE ON TABLE
            gitops_repos,
            gitops_settings,
            gitops_sync_runs,
            gitops_snapshot_hashes
        TO zbx_modules_app;
        GRANT USAGE, SELECT ON SEQUENCE
            gitops_repos_id_seq,
            gitops_sync_runs_id_seq
        TO zbx_modules_app;
    END IF;
END $$;
