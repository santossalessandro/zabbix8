#!/bin/bash
set -e

# ============================================================
# Script de inicialização do banco de dados
# Cria os bancos zabbix8 e zabbix7 com TimescaleDB ativado
# ============================================================

echo "=========================================="
echo "  Inicializando Banco de Dados Zabbix"
echo "=========================================="

# O banco zabbix8 já foi criado pelo POSTGRES_DB
# Ativar TimescaleDB no banco zabbix8
psql -v ON_ERROR_STOP=1 --username "$POSTGRES_USER" --dbname "zabbix8" <<-EOSQL
    CREATE EXTENSION IF NOT EXISTS timescaledb;

    -- Tabela exemplo com hypertable TimescaleDB
    CREATE TABLE IF NOT EXISTS zabbix_history_tsd (
        clock integer NOT NULL,
        ns integer NOT NULL DEFAULT 0,
        itemid bigint NOT NULL,
        value double precision NOT NULL
    );

    -- Converter para hypertable (TimescaleDB)
    SELECT create_hypertable('zabbix_history_tsd', 'clock', if_not_exists => TRUE);
EOSQL

# Criar banco auxiliar zabbix7 (opcional para migrações/comparações)
psql -v ON_ERROR_STOP=1 --username "$POSTGRES_USER" <<-EOSQL
    SELECT 'CREATE DATABASE zabbix7'
    WHERE NOT EXISTS (SELECT FROM pg_database WHERE datname = 'zabbix7')\gexec
EOSQL

# Ativar TimescaleDB no banco zabbix7
psql -v ON_ERROR_STOP=1 --username "$POSTGRES_USER" --dbname "zabbix7" <<-EOSQL
    CREATE EXTENSION IF NOT EXISTS timescaledb;
EOSQL

echo "=========================================="
echo "  Bancos criados com sucesso!"
echo "  - zabbix8 (TimescaleDB: ativado)"
echo "  - zabbix7 (TimescaleDB: ativado)"
echo "=========================================="
