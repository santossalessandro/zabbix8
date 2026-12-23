# Usuários, Grupos & Roles — Zabbix WSL (`zabbix-wsl/usuarios`)

Documentação determinística e 100% sanitizada de contas de usuários, grupos de acesso e funções (Roles) do Zabbix 8.0.

## 1. Somatórios de Identidade & Acesso

| Recurso | Quantidade | Detalhamento |
| :--- | ---: | :--- |
| **Usuários Cadastrados** | **3** | Super Admins: `1` · Admins: `0` · Users: `2` |
| **Grupos de Usuários (`User groups`)** | **6** | Habilitados: `5` · Desabilitados: `1` |
| **Funções (`Roles`)** | **4** | Regras de RBAC do Zabbix 8.0 |

## 2. Arquivos Versionados

- [`usuarios.yaml`](./usuarios.yaml) — Cadastro nominal de usuários (sem hashes/senhas), grupos vinculados, role e mídias sanitizadas.
- [`grupos.yaml`](./grupos.yaml) — Grupos de usuários e permissões sobre Host Groups e Template Groups.
- [`roles.yaml`](./roles.yaml) — Definições completas de Roles do Zabbix 8.0.
- [`password_and_auth_audit.yaml`](./password_and_auth_audit.yaml) — Trilha sanitizada de alterações de senhas, tokens API e políticas de autenticação.

## 3. Catálogo de Usuários

| Username | Nome Completo | Role | Tipo | Grupos Vinculados |
| :--- | :--- | :--- | :---: | :--- |
| `Admin` | Zabbix Administrator | `Super admin role` | Super Admin | Internal, Zabbix administrators |
| `Teste` | - | `User role` | User | - |
| `guest` | - | `Guest role` | User | Disabled, Guests, Internal |
