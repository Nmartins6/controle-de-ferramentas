# Controle de Ferramentas

Sistema interno para controle de ferramentas de manutenção, com listas por manutentor, requisições, entregas, confirmação de recebimento, ocorrências, PDF e dashboard operacional.

## Problema

Em ambientes industriais, especialmente no ramo alimentício, ferramentas precisam ser rastreáveis, organizadas e associadas ao responsável. O processo manual com planilhas ou documentos físicos dificulta saber:

- qual manutentor está responsável por quais ferramentas;
- quais listas estão atualizadas, vencidas ou em revisão;
- quais ferramentas foram requisitadas, entregues ou recusadas;
- quais ocorrências de avaria, perda ou desgaste estão abertas;
- quais itens precisam de reposição, compra ou conferência.

O sistema centraliza esse fluxo e reduz a dependência de controles físicos transportados pela fábrica.

## Regra Central

O código físico marcado nas ferramentas pertence ao manutentor, não à ferramenta individual.

Exemplo: se o manutentor Nicolas possui o código `18D`, a caixa, o carrinho, o alicate, as chaves e demais ferramentas sob responsabilidade dele são marcados fisicamente como `18D`.

Por isso:

- `tool_code` fica no `EmployeeProfile`;
- não existe `ToolAsset`;
- não existe código individual por ferramenta;
- listas, requisições, entregas e ocorrências usam `ToolType`, quantidade e manutentor.

## Funcionalidades

- Autenticação web por sessão.
- Perfis de acesso: `admin`, `manager`, `pcm`, `maintainer`.
- Cadastro de cargos.
- Cadastro de manutentores com `tool_code` único e normalizado em maiúsculas.
- Cadastro de categorias e tipos de ferramentas.
- Listas padrão de ferramentas por cargo.
- Listas individuais por manutentor.
- Aplicação de lista padrão à lista individual.
- Requisições de ferramentas.
- Aprovação, recusa e cancelamento de requisições.
- Entregas de ferramentas.
- Confirmação ou recusa de recebimento pelo manutentor.
- Atualização da lista individual apenas após confirmação de recebimento.
- Ocorrências de ferramenta.
- Geração de PDF da lista individual.
- Dashboard operacional para gestor, admin e PCM.
- Dashboard simplificado para manutentor.
- Seeds de demonstração realistas.

## Stack

- Laravel 12
- Vue 3
- Inertia
- PostgreSQL
- Docker / Laravel Sail
- Pest
- Tailwind CSS
- DomPDF via `barryvdh/laravel-dompdf`

## Requisitos

- Docker
- Docker Compose
- Git

Com Laravel Sail, não é necessário instalar PHP, Composer, Node ou PostgreSQL diretamente na máquina para rodar o projeto localmente.

## Instalação

Clone o projeto e entre na pasta:

```bash
git clone <url-do-repositorio>
cd controle-ferramentas-preprojeto
```

Instale as dependências PHP, se a pasta `vendor` ainda não existir:

```bash
docker run --rm \
  -u "$(id -u):$(id -g)" \
  -v "$(pwd):/var/www/html" \
  -w /var/www/html \
  laravelsail/php84-composer:latest \
  composer install --ignore-platform-reqs
```

Copie o arquivo de ambiente e gere a chave da aplicação:

```bash
cp .env.example .env
./vendor/bin/sail artisan key:generate
```

Confira no `.env` se o banco está configurado para Sail/PostgreSQL:

```env
DB_CONNECTION=pgsql
DB_HOST=pgsql
DB_PORT=5432
DB_DATABASE=controle_ferramentas
DB_USERNAME=sail
DB_PASSWORD=password
```

## Subir com Sail

```bash
./vendor/bin/sail up -d
```

A aplicação ficará disponível em:

```txt
http://localhost
```

Para acompanhar containers:

```bash
./vendor/bin/sail ps
```

## Migrations e Seeds

Para preparar o banco com dados de demonstração:

```bash
./vendor/bin/sail artisan migrate:fresh --seed
```

Esse comando recria o banco e popula dados realistas para apresentação do MVP.

## Testes

```bash
./vendor/bin/sail artisan test
```

A suíte usa Pest e cobre os fluxos principais de autorização, manutenção de dados, requisições, entregas, ocorrências, PDF, dashboard e seeds.

## Build Frontend

Para gerar o build de produção:

```bash
./vendor/bin/sail npm run build
```

Para desenvolvimento com Vite:

```bash
./vendor/bin/sail npm run dev
```

## Usuários de Demonstração

Após `migrate:fresh --seed`, os usuários abaixo estarão disponíveis.

Senha para todos:

```txt
password
```

| Perfil | Nome | E-mail |
| --- | --- | --- |
| Admin | Administrador | `admin@example.com` |
| Manager | Marina Gestora | `manager@example.com` |
| PCM | Paulo PCM | `pcm@example.com` |
| Maintainer | Nicolas | `nicolas@example.com` |
| Maintainer | João | `joao@example.com` |
| Maintainer | Carlos | `carlos@example.com` |

Dados principais:

- Nicolas: código `18D`, cargo Eletromecânico.
- João: código `22A`, cargo Mecânico.
- Carlos: código `15C`, cargo Eletricista.

## Fluxo Sugerido de Demonstração

1. Entrar como `admin@example.com`.
2. Ver o dashboard operacional.
3. Acessar o manutentor Nicolas, código `18D`.
4. Visualizar a lista individual do Nicolas.
5. Gerar o PDF da lista individual.
6. Criar uma requisição de ferramenta.
7. Aprovar a requisição como admin ou manager.
8. Criar uma entrega vinculada à requisição aprovada.
9. Entrar como Nicolas (`nicolas@example.com`).
10. Confirmar o recebimento da entrega.
11. Verificar que a lista individual foi atualizada após o aceite.
12. Abrir uma ocorrência para uma ferramenta da lista.

## Estrutura Básica

```txt
app/
  Application/        Casos de uso por módulo
  Enums/              Perfis, permissões, status e motivos
  Http/
    Controllers/      Entradas web/Inertia
    Requests/         Validação e autorização de formulário
  Models/             Models Eloquent
  Policies/           Regras de autorização
database/
  factories/          Factories para testes
  migrations/         Estrutura do banco
  seeders/            Seeds, incluindo dados demo
resources/
  js/                 Vue/Inertia
  views/pdf/          Templates de PDF
routes/
  web.php             Rotas autenticadas do sistema
  auth.php            Rotas de autenticação
tests/
  Feature/            Testes de fluxo e autorização
  Unit/               Testes unitários
docs/                 Documentação do pré-projeto e decisões
```

## Comandos Úteis

Subir ambiente:

```bash
./vendor/bin/sail up -d
```

Parar ambiente:

```bash
./vendor/bin/sail down
```

Recriar banco com dados demo:

```bash
./vendor/bin/sail artisan migrate:fresh --seed
```

Rodar testes:

```bash
./vendor/bin/sail artisan test
```

Build frontend:

```bash
./vendor/bin/sail npm run build
```

Servidor Vite:

```bash
./vendor/bin/sail npm run dev
```

Abrir Tinker:

```bash
./vendor/bin/sail artisan tinker
```

Limpar caches:

```bash
./vendor/bin/sail artisan optimize:clear
```

## Segurança e Permissões

- Registro público desabilitado.
- Exclusão da própria conta desabilitada.
- Autorização crítica feita no backend com policies/gates.
- PCM visualiza dados operacionais, mas não executa ações de gestor.
- Manutentor visualiza apenas seus próprios dados operacionais.
- Admin e manager não podem confirmar recebimento no lugar do manutentor.
- Confirmação de recebimento só pode ser feita pelo manutentor destinatário.
- Entrega não altera a lista individual antes da confirmação.
- Recusa de entrega não altera a lista individual.
- Aprovação de requisição não altera a lista individual automaticamente.
- PDF e dashboard não alteram dados.

## Status do MVP

MVP funcional para demonstração e validação do fluxo operacional completo.

Implementado:

- autenticação;
- perfis de acesso;
- cadastros base;
- listas padrão e individuais;
- requisições;
- entregas;
- confirmação/recusa;
- ocorrências;
- PDF;
- dashboard;
- seeds de demonstração;
- testes automatizados dos principais fluxos.

## Próximas Melhorias Possíveis

- Notificações para requisições, entregas e ocorrências.
- Upload de fotos nas ocorrências.
- Relatórios avançados.
- Filtros mais ricos nas listagens.
- Melhorias visuais e componentes reutilizáveis.
- Auditoria detalhada das operações críticas.
- Deploy em ambiente de homologação/produção.

## Documentação Complementar

Consulte a pasta `docs/` para visão de negócio, requisitos, regras, arquitetura, modelagem, telas, backlog e decisões técnicas.
