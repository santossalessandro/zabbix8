-- ============================================================================
-- Schema MySQL 8.0 / MariaDB 10.6+ do Módulo Zabbix 8.0: GITOps & Versionamento
-- Banco dedicado isolado do banco nativo do Zabbix (ex.: zabbix_gitops)
--
-- Provisionamento prévio pelo DBA (Menor Privilégio):
--   CREATE DATABASE IF NOT EXISTS zabbix_gitops CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
--   CREATE USER IF NOT EXISTS 'zbx_gitops_app'@'%' IDENTIFIED BY 'TROQUE_POR_SENHA_FORTE_AQUI';
--   GRANT SELECT, INSERT, UPDATE, DELETE ON zabbix_gitops.* TO 'zbx_gitops_app'@'%';
--   FLUSH PRIVILEGES;
-- ============================================================================

CREATE TABLE IF NOT EXISTS gitops_repos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(160) NOT NULL,
    provider VARCHAR(32) NOT NULL DEFAULT 'github',
    repo_url TEXT NOT NULL,
    branch VARCHAR(120) NOT NULL DEFAULT 'main',
    base_path VARCHAR(200) NOT NULL DEFAULT 'instances/zabbix-wsl',
    token_enc TEXT NOT NULL,
    commit_author_name VARCHAR(120) NOT NULL DEFAULT 'Zabbix GitOps',
    commit_author_email VARCHAR(160) NOT NULL DEFAULT 'gitops@zabbix.local',
    verify_ssl TINYINT(1) NOT NULL DEFAULT 1,
    enabled TINYINT(1) NOT NULL DEFAULT 1,
    last_sync_at VARCHAR(64) NOT NULL DEFAULT '',
    last_commit_sha VARCHAR(64) NOT NULL DEFAULT '',
    last_commit_code VARCHAR(40) NOT NULL DEFAULT '',
    last_status VARCHAR(32) NOT NULL DEFAULT '',
    last_message TEXT NOT NULL,
    created_at VARCHAR(64) NOT NULL DEFAULT '',
    updated_at VARCHAR(64) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS gitops_settings (
    setting_key VARCHAR(80) PRIMARY KEY,
    value_json LONGTEXT NOT NULL,
    updated_by VARCHAR(120) NOT NULL DEFAULT '',
    updated_at VARCHAR(64) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS gitops_sync_runs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    repo_id INT NOT NULL DEFAULT 0,
    repo_name VARCHAR(160) NOT NULL DEFAULT '',
    trigger_type VARCHAR(32) NOT NULL DEFAULT 'manual',
    actor VARCHAR(120) NOT NULL DEFAULT '',
    zabbix_author VARCHAR(160) NOT NULL DEFAULT '',
    status VARCHAR(32) NOT NULL DEFAULT 'ok',
    commit_sha VARCHAR(64) NOT NULL DEFAULT '',
    commit_code VARCHAR(40) NOT NULL DEFAULT '',
    commit_url TEXT NOT NULL,
    files_changed INT NOT NULL DEFAULT 0,
    categories_json TEXT NOT NULL,
    summary TEXT NOT NULL,
    details_json LONGTEXT NOT NULL,
    duration_ms INT NOT NULL DEFAULT 0,
    created_at VARCHAR(64) NOT NULL DEFAULT '',
    created_epoch BIGINT NOT NULL DEFAULT 0,
    INDEX idx_gitops_runs_epoch (created_epoch DESC),
    INDEX idx_gitops_runs_repo (repo_id, id DESC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS gitops_snapshot_hashes (
    repo_id INT NOT NULL,
    file_path VARCHAR(360) NOT NULL,
    content_sha256 VARCHAR(64) NOT NULL,
    category VARCHAR(48) NOT NULL DEFAULT '',
    updated_at VARCHAR(64) NOT NULL DEFAULT '',
    PRIMARY KEY (repo_id, file_path)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
