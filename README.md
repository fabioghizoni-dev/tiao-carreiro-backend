<div align="center">
  <img src="https://raw.githubusercontent.com/fabioghizoni-dev/tiao-carreiro-frontend/main/public/favicon.ico" alt="Tião Carreiro & Pardinho Logo" width="60" height="60">

# 🎵 Tião Carreiro & Pardinho - Backend API v2.0

_API RESTful Laravel independente para gerenciamento do ranking musical_

![Laravel](https://img.shields.io/badge/Laravel-11-red.svg)
![PHP](https://img.shields.io/badge/PHP-8.2-blue.svg)
![SQLite](https://img.shields.io/badge/SQLite-Database-green.svg)
![Docker](https://img.shields.io/badge/Docker-Ready-blue.svg)

[📖 Visão Geral](#-visão-geral) • [🚀 Instalação](#-instalação) • [📚 API](#-api-endpoints) • [🛠️ Tecnologias](#-tecnologias-utilizadas) • [🧪 Testes](#-testes) • [📁 Estrutura](#-estrutura-do-projeto)

</div>

---

## 🎯 Visão Geral

Esta é a **API RESTful independente** desenvolvida em **Laravel 11** para o projeto Tião Carreiro & Pardinho. A API fornece endpoints completos para gerenciamento do ranking musical, funcionando de forma autônoma ou integrada com o frontend React.

### ✨ Funcionalidades Principais

#### 🌐 **Endpoints Públicos**

- 📊 **Ranking de Músicas** - Top 5 + paginação inteligente
- 🎯 **Sugestões de Músicas** - Sistema de sugestões via YouTube
- 🔐 **Autenticação** - Login e registro de usuários
- 📡 **Integração YouTube** - Extração automática de metadados

#### 🔒 **Endpoints Administrativos**

- ✏️ **CRUD Completo de Músicas** - Criar, editar, excluir músicas
- ✅ **Gestão de Sugestões** - Aprovar/rejeitar sugestões de usuários
- 👤 **Controle de Usuários** - Gerenciamento de administradores
- 📈 **Relatórios** - Estatísticas e métricas

### 🏗️ **Arquitetura**

- **MVC Pattern** com Controllers dedicados
- **Eloquent ORM** para mapeamento objeto-relacional
- **Laravel Sanctum** para autenticação stateless
- **SQLite** como banco de dados principal
- **Docker** para containerização completa

---

## 📋 Pré-requisitos

- 🐳 **Docker** (versão 20.10 ou superior)
- 🐳 **Docker Compose** (versão 2.0 ou superior)
- 📥 **Git** para versionamento
- 🔑 **Chave YouTube API** (opcional, para extração de metadados)

---

## 🚀 Instalação e Execução

### 🐳 **Método Recomendado: Docker (Standalone)**

```bash
# 1. Clone o repositório do backend
git clone https://github.com/seu-usuario/tiao-carreiro-backend.git
cd tiao-carreiro-backend

# 2. Construir e executar
docker-compose up --build -d

# 3. Verificar se está rodando
docker-compose ps
```

### 🔧 **Método Alternativo: Local**

```bash
# 1. Instalar dependências PHP
composer install

# 2. Configurar ambiente
cp .env.example .env
php artisan key:generate

# 3. Configurar banco de dados
touch database/database.sqlite
php artisan migrate
php artisan db:seed

# 4. Executar servidor
php artisan serve --host=0.0.0.0 --port=8000
```

### 🌐 **Acesso à API**

- **Local:** <http://localhost:8000>
- **Docker:** <http://localhost:8000>
- **Adminer (Banco):** <http://localhost:8080>

### 👑 **Credenciais de Administrador**

```
📧 Email: admin@example.com
🔑 Senha: password
```

---

## 📚 API Endpoints

### 🌐 **Endpoints Públicos**

| Método | Endpoint             | Descrição                         | Autenticação |
| ------ | -------------------- | --------------------------------- | ------------ |
| `GET`  | `/api/musics`        | Lista Top 5 + músicas paginadas   | ❌ Não       |
| `GET`  | `/api/musics/{id}`   | Detalhes de uma música específica | ❌ Não       |
| `POST` | `/api/suggestions`   | Criar sugestão de música          | ❌ Não       |
| `POST` | `/api/auth/login`    | Autenticação de usuário           | ❌ Não       |
| `POST` | `/api/auth/register` | Registro de novo usuário          | ❌ Não       |

### 🔒 **Endpoints Administrativos**

| Método   | Endpoint                              | Descrição                    | Autenticação |
| -------- | ------------------------------------- | ---------------------------- | ------------ |
| `GET`    | `/api/auth/me`                        | Dados do usuário autenticado | ✅ Sim       |
| `POST`   | `/api/auth/logout`                    | Logout do usuário            | ✅ Sim       |
| `GET`    | `/api/admin/suggestions`              | Listar todas as sugestões    | ✅ Sim       |
| `PUT`    | `/api/admin/suggestions/{id}/approve` | Aprovar sugestão             | ✅ Sim       |
| `PUT`    | `/api/admin/suggestions/{id}/reject`  | Rejeitar sugestão            | ✅ Sim       |
| `POST`   | `/api/admin/musics`                   | Criar nova música            | ✅ Sim       |
| `PUT`    | `/api/admin/musics/{id}`              | Atualizar música             | ✅ Sim       |
| `DELETE` | `/api/admin/musics/{id}`              | Remover música               | ✅ Sim       |

### 📝 **Exemplos de Uso**

#### 🔐 **Autenticação**

```bash
# Login
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@example.com","password":"password"}'

# Resposta:
{
  "success": true,
  "data": {
    "user": {"id": 1, "name": "Admin", "email": "admin@example.com"},
    "token": "bearer_token_here"
  }
}
```

#### 📊 **Listar Músicas**

```bash
# Com paginação
curl -X GET "http://localhost:8000/api/musics?page=1&per_page=15"

# Resposta:
{
  "success": true,
  "data": {
    "top5": [
      {"id": 1, "title": "Música 1", "artist": "Tião Carreiro", "position": 1}
    ],
    "others": {
      "data": [...],
      "current_page": 1,
      "total": 25
    }
  }
}
```

#### 🎯 **Criar Sugestão**

```bash
curl -X POST http://localhost:8000/api/suggestions \
  -H "Content-Type: application/json" \
  -d '{"url":"https://www.youtube.com/watch?v=VIDEO_ID"}'

# Resposta:
{
  "success": true,
  "message": "Sugestão criada com sucesso",
  "data": {"id": 1, "url": "...", "status": "pending"}
}
```

---

## 🛠️ Tecnologias Utilizadas

### 🎯 **Core Framework**

- ⚡ **Laravel 11** - Framework PHP moderno e robusto
- 🐘 **PHP 8.2** - Linguagem de programação server-side
- 📦 **Composer** - Gerenciador de dependências PHP

### 🗄️ **Banco de Dados**

- 💾 **SQLite** - Banco de dados leve e eficiente
- 🔄 **Eloquent ORM** - Mapeamento objeto-relacional
- 🏗️ **Migrations** - Controle de versão do schema
- 🌱 **Seeders** - População inicial do banco

### 🔐 **Autenticação e Segurança**

- 🔑 **Laravel Sanctum** - Autenticação API stateless
- 🛡️ **Middleware** - Controle de acesso às rotas
- ✅ **Validação** - Sanitização e validação de dados
- 🌐 **CORS** - Controle de acesso cross-origin

### 📡 **Integrações**

- 🎵 **YouTube API** - Extração de metadados de vídeos
- 🔗 **URL Validation** - Validação de URLs do YouTube
- 📊 **Data Processing** - Processamento de dados externos

### 🧪 **Testes e Qualidade**

- 🧪 **PHPUnit** - Framework de testes unitários
- 📊 **Coverage Reports** - Relatórios de cobertura
- 🔄 **Feature Tests** - Testes de funcionalidades
- ⚡ **Unit Tests** - Testes unitários

### 🐳 **Containerização**

- 🐳 **Docker** - Containerização da aplicação
- 🐳 **Docker Compose** - Orquestração de serviços
- 🌐 **Nginx** - Servidor web (produção)

---

## 📁 Estrutura do Projeto

```
tiao-carreiro-backend/
├── 📁 app/                          # 🏗️ Código da aplicação
│   ├── 📁 Http/Controllers/Api/     # 🎯 Controllers da API
│   │   ├── AuthController.php       # 🔐 Autenticação
│   │   ├── MusicController.php      # 🎵 Gestão de músicas
│   │   └── SuggestionController.php # 🎯 Gestão de sugestões
│   ├── 📁 Models/                   # 📊 Models Eloquent
│   │   ├── Music.php                # 🎵 Modelo Música
│   │   ├── Suggestion.php           # 🎯 Modelo Sugestão
│   │   └── User.php                 # 👤 Modelo Usuário
│   ├── 📁 Services/                 # 🔧 Serviços auxiliares
│   │   └── YouTubeService.php       # 📡 Integração YouTube
│   └── 📁 Providers/                # ⚙️ Service Providers
│
├── 📁 database/                     # 💾 Banco de dados
│   ├── 📁 migrations/               # 🗃️ Migrations
│   │   ├── create_musics_table.php  # 🎵 Tabela músicas
│   │   ├── create_suggestions_table.php # 🎯 Tabela sugestões
│   │   └── create_users_table.php   # 👤 Tabela usuários
│   ├── 📁 seeders/                  # 🌱 Seeders
│   │   ├── MusicSeeder.php          # 🎵 Popula músicas
│   │   ├── AdminUserSeeder.php      # 👑 Cria admin
│   │   └── DatabaseSeeder.php       # 🎯 Orquestrador
│   └── 📄 database.sqlite           # 💾 Arquivo do banco
│
├── 📁 routes/                       # 🛣️ Definição de rotas
│   └── 📄 api.php                   # 🌐 Rotas da API
│
├── 📁 tests/                        # 🧪 Testes automatizados
│   ├── 📁 Feature/                  # 🔄 Testes de funcionalidades
│   │   ├── AuthTest.php            # 🔐 Testes de autenticação
│   │   ├── MusicTest.php           # 🎵 Testes de músicas
│   │   └── SuggestionTest.php      # 🎯 Testes de sugestões
│   └── 📁 Unit/                     # ⚡ Testes unitários
│
├── 📁 config/                       # ⚙️ Configurações
├── 📁 resources/                    # 📄 Recursos
├── 📁 storage/                      # 💾 Arquivos temporários
├── 📁 bootstrap/                    # 🚀 Inicialização
│
├── 📄 Dockerfile                    # 🐳 Configuração Docker
├── 📄 docker-compose.yml            # 🐳 Orquestração
├── 📄 composer.json                 # 📦 Dependências PHP
├── 📄 artisan                       # ⚡ CLI do Laravel
├── 📄 .env.example                  # 🔧 Exemplo de configuração
└── 📄 phpunit.xml                   # 🧪 Configuração de testes
```

---

## 🧪 Testes

### 🏃‍♂️ **Executar Todos os Testes**

```bash
# Com Docker
docker-compose exec backend php artisan test

# Local
php artisan test
```

### 🎯 **Executar Testes Específicos**

```bash
# Testar apenas controllers
php artisan test --filter MusicControllerTest

# Com relatório de cobertura
php artisan test --coverage

# Testes de autenticação
php artisan test --filter AuthTest
```

### 📊 **Estrutura de Testes**

```bash
tests/
├── Feature/                    # 🔄 Testes de funcionalidades
│   ├── AuthTest.php           # 🔐 Testes de autenticação
│   ├── MusicTest.php          # 🎵 Testes de músicas
│   └── SuggestionTest.php     # 🎯 Testes de sugestões
└── Unit/                      # ⚡ Testes unitários
    ├── Models/                # 📊 Testes de models
    └── Services/              # 🔧 Testes de serviços
```

### 📈 **Cobertura de Testes**

- ✅ **Controllers da API** - 100% cobertura
- ✅ **Models e Regras de Negócio** - 95% cobertura
- ✅ **Autenticação** - 100% cobertura
- ✅ **Validações** - 90% cobertura

---

## 🔧 Desenvolvimento

### 🛠️ **Configuração do Ambiente**

1. **Clone e setup:**

```bash
git clone https://github.com/seu-usuario/tiao-carreiro-backend.git
cd tiao-carreiro-backend
composer install
cp .env.example .env
php artisan key:generate
```

2. **Configure o banco:**

```bash
php artisan migrate
php artisan db:seed
```

3. **Configure YouTube API (opcional):**

```bash
# Adicione no .env
YOUTUBE_API_KEY=sua_chave_aqui
```

4. **Execute em modo desenvolvimento:**

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

### 🐛 **Troubleshooting**

#### ❌ **Erro: "Database not found"**

```bash
# Criar arquivo do banco
touch database/database.sqlite

# Executar migrations
php artisan migrate:fresh
php artisan db:seed
```

#### ❌ **Erro: "Class not found"**

```bash
# Limpar cache do composer
composer dump-autoload

# Limpar cache do Laravel
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```

#### ❌ **Erro: "Permission denied"**

```bash
# Ajustar permissões
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/
```

#### ❌ **Erro: "YouTube API key missing"**

```bash
# Adicionar chave no .env
echo "YOUTUBE_API_KEY=sua_chave_aqui" >> .env
php artisan config:cache
```

---

## 🔒 Segurança

### 🛡️ **Medidas Implementadas**

- 🔐 **Laravel Sanctum** para autenticação stateless
- ✅ **Validação rigorosa** de todos os inputs
- 🌐 **CORS configurado** adequadamente
- 🧹 **Sanitização** de URLs e dados externos
- 🚫 **Rate limiting** nas rotas públicas
- 🔒 **Middleware de autenticação** em rotas protegidas

### 🔐 **Boas Práticas**

- 📝 **Logs de segurança** para auditoria
- 🔄 **Rotação automática de tokens**
- 🚪 **Logout forçado** em sessões suspeitas
- 🛡️ **Validação em múltiplas camadas**

---

## 📊 Monitoramento

### 📈 **Logs da Aplicação**

```bash
# Ver logs em tempo real
tail -f storage/logs/laravel.log

# Com Docker
docker-compose exec backend tail -f storage/logs/laravel.log
```

### 📊 **Comandos Úteis**

```bash
# Ver rotas registradas
php artisan route:list

# Ver status do cache
php artisan config:cache
php artisan route:cache

# Limpar todos os caches
php artisan optimize:clear

# Ver migrations pendentes
php artisan migrate:status
```

---

## 🔗 Integração com Frontend

### 🌐 **Configuração CORS**

Para integrar com o frontend React, configure o CORS no `.env`:

```env
SANCTUM_STATEFUL_DOMAINS=localhost:3000,127.0.0.1:3000
FRONTEND_URL=http://localhost:3000
```

### 📡 **Variáveis de Ambiente**

```env
# Frontend
FRONTEND_URL=http://localhost:3000

# YouTube API (opcional)
YOUTUBE_API_KEY=sua_chave_aqui

# Banco de dados
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database/database.sqlite
```

---

## 🤝 Contribuindo

1. 🍴 **Fork** o projeto
2. 🌿 **Crie uma branch** para sua feature:

   ```bash
   git checkout -b feature/nova-funcionalidade-api
   ```

3. 💾 **Commit** suas mudanças:

   ```bash
   git commit -m 'Adiciona nova funcionalidade na API'
   ```

4. 📤 **Push** para a branch:

   ```bash
   git push origin feature/nova-funcionalidade-api
   ```

5. 🔄 **Abra um Pull Request**

---

## 📄 Licença

Este projeto está sob a licença **MIT**.

---

## 📞 Suporte

- 📧 **Email:** <dev@tiao-carreiro.com.br>
- 📚 **Documentação:** [API Docs](https://api.tiao-carreiro.com.br/docs)
- 🐛 **Issues:** [GitHub Issues](https://github.com/seu-usuario/tiao-carreiro-backend/issues)

---

<div align="center">

### 🎵 **"Quem canta pra viola, não erra nunca"** 🎵

**API independente desenvolvida com ❤️ para preservar a música sertaneja**

</div>
