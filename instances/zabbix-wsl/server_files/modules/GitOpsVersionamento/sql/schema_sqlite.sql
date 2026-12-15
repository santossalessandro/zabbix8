-- ============================================================================
-- Schema SQLite 3 do Módulo Zabbix 8.0: GITOps & Versionamento
-- Arquivo isolado fora do DocumentRoot: /var/lib/zabbix/gitops/gitops_versionamento.sqlite
-- Permissões exigidas no SO: diretório 0700, arquivo 0600 (dono: usuário do PHP-FPM, ex.: zabbix)
-- ============================================================================

PRAGMA journal_mode = WAL;
PRAGMA synchronous = NORMAL;
PRAGMA foreign_keys = ON;
PRAGMA secure_delete = ON;
PRAGMA busy_timeout = 5000;

CREATE TABLE IF NOT EXISTS gitops_repos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    provider TEXT NOT NULL DEFAULT 'github',
    repo_url TEXT NOT NULL,
    branch TEXT NOT NULL DEFAULT 'main',
    base_path TEXT NOT NULL DEFAULT 'instances/zabbix-wsl',
    token_enc TEXT NOT NULL DEFAULT '',
    commit_author_name TEXT NOT NULL DEFAULT 'Zabbix GitOps',
    commit_author_email TEXT NOT NULL DEFAULT 'gitops@zabbix.local',
    verify_ssl INTEGER NOT NULL DEFAULT 1,
    enabled INTEGER NOT NULL DEFAULT 1,
    last_sync_at TEXT NOT NULL DEFAULT '',
    last_commit_sha TEXT NOT NULL DEFAULT '',
    last_commit_code TEXT NOT NULL DEFAULT '',
    last_status TEXT NOT NULL DEFAULT '',
    last_message TEXT NOT NULL DEFAULT '',
    created_at TEXT NOT NULL DEFAULT '',
    updated_at TEXT NOT NULL DEFAULT ''
);

CREATE TABLE IF NOT EXISTS gitops_settings (
    setting_key TEXT PRIMARY KEY,
    value_json TEXT NOT NULL DEFAULT '{}',
    updated_by TEXT NOT NULL DEFAULT '',
    updated_at TEXT NOT NULL DEFAULT ''
);

CREATE TABLE IF NOT EXISTS gitops_sync_runs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    repo_id INTEGER NOT NULL DEFAULT 0,
    repo_name TEXT NOT NULL DEFAULT '',
    trigger_type TEXT NOT NULL DEFAULT 'manual',
    actor TEXT NOT NULL DEFAULT '',
    zabbix_author TEXT NOT NULL DEFAULT '',
    status TEXT NOT NULL DEFAULT 'ok',
    commit_sha TEXT NOT NULL DEFAULT '',
    commit_code TEXT NOT NULL DEFAULT '',
    commit_url TEXT NOT NULL DEFAULT '',
    files_changed INTEGER NOT NULL DEFAULT 0,
    categories_json TEXT NOT NULL DEFAULT '[]',
    summary TEXT NOT NULL DEFAULT '',
    details_json TEXT NOT NULL DEFAULT '{}',
    duration_ms INTEGER NOT NULL DEFAULT 0,
    created_at TEXT NOT NULL DEFAULT '',
    created_epoch INTEGER NOT NULL DEFAULT 0
);

CREATE INDEX IF NOT EXISTS idx_gitops_runs_epoch ON gitops_sync_runs (created_epoch DESC);
CREATE INDEX IF NOT EXISTS idx_gitops_runs_repo ON gitops_sync_runs (repo_id, id DESC);

CREATE TABLE IF NOT EXISTS gitops_snapshot_hashes (
    repo_id INTEGER NOT NULL,
    file_path TEXT NOT NULL,
    content_sha256 TEXT NOT NULL,
    category TEXT NOT NULL DEFAULT '',
    updated_at TEXT NOT NULL DEFAULT '',
    PRIMARY KEY (repo_id, file_path)
);
