# 10 - Setup Local

## Recomendação

Usar Laravel Sail para rodar o projeto localmente com Docker.

## Dependências locais

- Docker
- Docker Compose
- Git

Com Sail, não é necessário instalar PHP, Composer, PostgreSQL e Node diretamente na máquina para começar.

## Banco de dados

Banco recomendado:

```txt
PostgreSQL
```

## Comandos previstos

> Estes comandos podem ser ajustados quando o projeto real for criado.

Criar projeto:

```bash
curl -s "https://laravel.build/controle-ferramentas?with=pgsql,redis" | bash
cd controle-ferramentas
```

Subir ambiente:

```bash
./vendor/bin/sail up -d
```

Instalar starter kit Vue:

```bash
./vendor/bin/sail composer require laravel/breeze --dev
./vendor/bin/sail artisan breeze:install vue
./vendor/bin/sail npm install
./vendor/bin/sail npm run dev
```

Rodar migrations:

```bash
./vendor/bin/sail artisan migrate
```

Rodar testes:

```bash
./vendor/bin/sail artisan test
```

Atalho opcional:

```bash
alias sail='sh $([ -f sail ] && echo sail || echo vendor/bin/sail)'
```

Depois:

```bash
sail up -d
sail artisan test
sail npm run dev
```

## Observação sobre Starter Kit

Se o Laravel Starter Kit atual já permitir criar diretamente com Vue/Inertia no instalador, preferir o caminho oficial atualizado.

## Arquivo .env

Variáveis principais:

```env
APP_NAME="Controle de Ferramentas"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=pgsql
DB_HOST=pgsql
DB_PORT=5432
DB_DATABASE=controle_ferramentas
DB_USERNAME=sail
DB_PASSWORD=password
```

## Primeiro usuário admin

Criar um seeder para usuário admin.

Exemplo de dados iniciais:

```txt
Nome: Admin
E-mail: admin@example.com
Senha: password
Role: admin
```

Em ambiente real, trocar a senha imediatamente.

## Cuidados

- Não versionar `.env`.
- Não usar senha padrão em produção.
- Não deixar APP_DEBUG=true em produção.
- Rodar testes antes de commits.
- Usar migrations para qualquer alteração de banco.
