# Controle de Ferramentas

Sistema interno para controle, requisição, entrega, conferência e emissão de listas de ferramentas utilizadas por manutentores em uma empresa do ramo alimentício.

## Objetivo

Dar ao gestor e ao PCM uma visão confiável sobre:

- quais ferramentas cada manutentor possui, identificadas pelo código único dele;
- quais listas estão atualizadas ou vencidas;
- quais funcionários estão sem lista;
- quais ferramentas foram requisitadas;
- quais ferramentas foram entregues;
- quais ferramentas foram aceitas pelo manutentor;
- quais ferramentas estão avariadas, extraviadas ou pendentes;
- quais ferramentas precisam ser compradas.

## Contexto

Por segurança de alimentos, cada mecânico, eletricista ou eletromecânico possui um **código único de identificação de ferramentas** criado pelo gestor no cadastro do técnico. Esse código identifica o responsável, não a ferramenta individual.

Exemplo: o técnico Nicolas possui o código `18D`. A caixa de ferramentas, o carrinho, o alicate, a chave e demais itens sob responsabilidade dele são marcados fisicamente com `18D`.

Hoje esse controle depende de documentos físicos transportados pela fábrica. O sistema deve centralizar esse controle, gerar listas em PDF e formalizar a responsabilidade de entrega/recebimento.

## Público-alvo

- Administrador do sistema
- Gestor de manutenção
- PCM
- Manutentor

## Stack recomendada

- Backend: PHP + Laravel
- Frontend: Vue + Inertia
- Banco de dados: PostgreSQL
- Ambiente local: Docker com Laravel Sail
- Testes: Pest + testes de Feature e Unit
- Autenticação: autenticação web por sessão no Laravel Starter Kit
- Autorização: roles, policies e gates
- PDF: biblioteca Laravel compatível com geração de PDF
- Arquitetura: monólito modular com DDD leve

## Por que monólito modular?

Para este projeto, o ideal não é começar com backend e frontend totalmente separados. O sistema precisa ser entregue rápido, terá login, telas administrativas, formulários, PDFs e regras de negócio internas. Laravel + Vue + Inertia permite desenvolver tudo em um único projeto, com menos configuração e menos risco de duplicar validações entre API e frontend.

O código deve ser organizado em módulos para não virar bagunça.

## MVP recomendado

Embora a ideia seja ter “tudo”, a primeira versão útil deve focar no fluxo central:

1. Login e perfis de acesso.
2. Cadastro de usuários, cargos e manutentores.
3. Cadastro de tipos de ferramentas.
4. Cadastro de tipos de ferramentas e vínculo com o código único do manutentor.
5. Lista padrão de ferramentas por cargo.
6. Lista individual de ferramentas por manutentor.
7. Requisição de ferramenta pelo manutentor.
8. Entrega de ferramenta pelo gestor/PCM.
9. Confirmação de recebimento pelo manutentor.
10. Controle de atualização/vencimento da lista.
11. Geração da lista em PDF.
12. Dashboard básico para o gestor.

## Perfis

### Administrador

- Cria gestores.
- Gerencia configurações globais.
- Pode visualizar tudo.
- Pode ativar/desativar usuários.

### Gestor

- Cria e gerencia manutentores.
- Cria cargos.
- Cria lista padrão por cargo.
- Cadastra tipos de ferramentas e controla quais ferramentas cada manutentor recebeu.
- Entrega ferramentas.
- Define prazos de atualização de listas.
- Visualiza dashboards e relatórios.
- Aprova ou recusa requisições.

### PCM

- Visualiza listas e status.
- Apoia requisições e pendências.
- Pode registrar entrega se autorizado pelo gestor.
- Pode gerar relatórios operacionais.

### Manutentor

- Visualiza sua própria lista.
- Solicita ferramenta.
- Solicita criação ou atualização da lista.
- Confirma recebimento de ferramenta.
- Informa avaria, perda ou necessidade de substituição.
- Gera/baixa sua lista em PDF.

## Comandos previstos

> Os comandos finais podem mudar conforme o projeto for criado.

```bash
./vendor/bin/sail up -d
./vendor/bin/sail artisan migrate
./vendor/bin/sail artisan test
./vendor/bin/sail npm run dev
```

## Status

Pré-projeto em planejamento.

## Documentação

Consulte a pasta `docs/`.
