# Controle Financeiro

Aplicativo web em PHP para controle de financas pessoais, com autenticacao de usuario e operacoes CRUD completas.

## Funcionalidades

- **Login e Cadastro**: Sistema de autenticacao com senha criptografada (bcrypt)
- **Dashboard**: Resumo financeiro com totais de receitas, despesas e saldo
- **Transacoes**: Listagem com filtros por tipo e categoria
- **CRUD completo**: Incluir, editar e excluir transacoes
- **Interface responsiva**: Layout adaptavel para desktop e mobile

## Requisitos

- PHP 8.0+
- MySQL 8.0+
- Extensoes PHP: `pdo_mysql`, `mbstring`

## Instalacao

### 1. Clonar o repositorio

```bash
git clone https://github.com/AllissonCampos/controle-financeiro.git
cd controle-financeiro
```

### 2. Criar o banco de dados

```bash
mysql -u root -p < database.sql
```

### 3. Configurar a conexao com o banco

Edite o arquivo `config/database.php` e ajuste as credenciais:

```php
$host = 'localhost';
$dbname = 'controle_financeiro';
$username = 'root';
$password = 'sua_senha';
```

### 4. Iniciar o servidor PHP

```bash
php -S localhost:8000
```

### 5. Acessar o aplicativo

Abra o navegador e acesse: `http://localhost:8000/login.php`

## Estrutura do Projeto

```
controle-financeiro/
├── assets/
│   └── css/
│       └── style.css
├── config/
│   ├── database.php
│   └── session.php
├── includes/
│   ├── header.php
│   └── footer.php
├── cadastro.php
├── database.sql
├── editar_transacao.php
├── excluir_transacao.php
├── index.php
├── login.php
├── logout.php
├── nova_transacao.php
├── transacoes.php
└── README.md
```

## Tecnologias

- **PHP 8.x** - Backend
- **MySQL 8.x** - Banco de dados
- **PDO** - Acesso ao banco de dados (prepared statements)
- **HTML5/CSS3** - Frontend
- **password_hash/password_verify** - Criptografia de senhas
