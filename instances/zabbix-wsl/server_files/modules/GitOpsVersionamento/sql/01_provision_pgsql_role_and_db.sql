-- ============================================================================
-- Script 01 (DBA / Superusuário PostgreSQL):
-- Provisionamento do Banco Dedicado e Usuário de Menor Privilégio (Least Privilege)
-- para o Módulo Zabbix 8.0: GITOps & Versionamento
--
-- IMPORTANTE:
--   1) Substitua 'TROQUE_POR_SENHA_FORTE_AQUI' antes de executar.
--   2) NUNCA utilize o banco nativo do Zabbix (ex.: zabbix / zabbix8).
--   3) Após rodar este script, aplique `sql/schema_pgsql.sql` no banco criado.
-- ============================================================================

-- 1. Criação da Role de aplicação sem privilégios administrativos (NO SUPERUSER / NO CREATEDB / NO CREATEROLE)
DO $$
BEGIN
    IF NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'zbx_gitops_app') THEN
        CREATE ROLE zbx_gitops_app WITH
            LOGIN
            NOSUPERUSER
            NOCREATEDB
            NOCREATEROLE
            NOREPLICATION
            NOBYPASSRLS
            PASSWORD 'TROQUE_POR_SENHA_FORTE_AQUI';
    END IF;
END $$;

-- 2. Criação do banco dedicado (execute fora de bloco transacional no psql)
-- CREATE DATABASE zabbix_gitops OWNER postgres ENCODING 'UTF8';

-- 3. Após conectar no banco dedicado (\c zabbix_gitops):
REVOKE ALL ON DATABASE CURRENT_DATABASE() FROM PUBLIC;
REVOKE CREATE ON SCHEMA public FROM PUBLIC;

GRANT CONNECT ON DATABASE CURRENT_DATABASE() TO zbx_gitops_app;
GRANT USAGE ON SCHEMA public TO zbx_gitops_app;

-- 4. Após executar `sql/schema_pgsql.sql`, aplique apenas permissões DML (sem DDL):
GRANT SELECT, INSERT, UPDATE, DELETE ON TABLE
    gitops_repos,
    gitops_settings,
    gitops_sync_runs,
    gitops_snapshot_hashes
TO zbx_gitops_app;

GRANT USAGE, SELECT ON SEQUENCE
    gitops_repos_id_seq,
    gitops_sync_runs_id_seq
TO zbx_gitops_app;
