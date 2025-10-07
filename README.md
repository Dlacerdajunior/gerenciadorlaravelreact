# 🤖 SaaS-Robo

> Sistema SaaS para gerenciamento de robôs automatizados de consulta de Dados, com controle de usuários (Administrador e Cliente), contas, configurações e arquivos processados.

Desenvolvido com **Laravel (Backend API)** e **React (Frontend)**, seguindo boas práticas de arquitetura, autenticação por token (Sanctum) e relacionamentos via ORM Eloquent.

---

## 📌 Sumário

- [Resumo do Projeto](#-resumo-do-projeto)
- [Pré-requisitos](#-pré-requisitos)
- [Instalação Backend (Laravel)](#-instalação-backend-laravel)
- [Instalação Frontend (React)](#-instalação-frontend-react)
- [Executando o Projeto](#-executando-o-projeto)
- [Estrutura do Sistema](#-estrutura-do-sistema)
- [Controllers Implementados](#-controllers-implementados)
- [Comandos Úteis](#-comandos-úteis)
- [Rotas da API](#-rotas-da-api)
- [Licença](#-licença)

---

## 🎯 Resumo do Projeto

Este sistema permite:

- **Administradores**:
  - Gerenciar o sistema.
  - Criar, editar e desativar robôs.
- **Clientes**:
  - Criar contas (CNPJ/CPF).
  - Configurar robôs vinculados às contas.
  - Definir periodicidade de execução.
  - Visualizar arquivos gerados pelos robôs (certidões, status, etc).

O sistema é estruturado como **SaaS (Software as a Service)**, com autenticação separada por roles e controle de acesso granular.

---

## 🧰 Pré-requisitos

Antes de começar, certifique-se de ter instalado:

- ✅ **PHP 8.1+** (com extensões: `pdo_mysql`, `mbstring`, `tokenizer`, `xml`, `curl`, `openssl`)
- ✅ **Composer**
- ✅ **Node.js 16+**
- ✅ **npm ou yarn**
- ✅ **MySQL 5.7+**
- ✅ **Git**

---

## ⚙️ Instalação Backend (Laravel)

1. Clone ou entre na pasta do projeto backend:

```bash
cd saas-robo

2. Instale as dependências do PHP:

```bash
composer install

3. Gere a chave da aplicação:

```bash
php artisan key:generate

4. Instale o Laravel Sanctum (autenticação):

```bash
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"


6. Execute as migrations para criar as tabelas:

```bash
php artisan migrate

7. (Opcional) Crie um usuário admin para testes — crie um seeder ou insira manualmente no banco:

```bash
INSERT INTO users (role, email, password, created_at, updated_at)
VALUES ('admin', 'admin@saasrobo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW());
-- Senha: password (hash padrão do Laravel para "password")


---

## 🎨 Instalação Frontend (React)

1. Instale as dependências do React:

```bash
cd ../saas-robo-frontend
npm install


---

## ▶️ Executando o Projeto

1. Inicie o Backend e Frontend

```bash
cd saas-robo
php artisan serve

cd ../saas-robo-frontend
npm start

2. Acesse o sistema

Passo 3: Acesse o sistema
Abra seu navegador em:

👉 http://localhost:3000

Faça login com:

Email: admin@saasrobo.com
Senha: password


## 🛠️ Comandos Úteis

1. Inicie o Backend e Frontend

```bash
# Rodar servidor
php artisan serve

# Criar migration
php artisan make:migration create_nome_tabela_table

# Rodar migrations
php artisan migrate

# Resetar e rodar tudo
php artisan migrate:refresh

# Criar model + migration + controller
php artisan make:model Nome -mcr

# Criar seeder
php artisan make:seeder NomeSeeder
php artisan db:seed --class=NomeSeeder

# Listar rotas
php artisan route:list

# Instalar dependências
npm install

# Iniciar servidor de desenvolvimento
npm start

# Build para produção
npm run build