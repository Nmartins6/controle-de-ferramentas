# 11 - Decisões Técnicas

## DT001 - Laravel + Vue + Inertia

Decisão:

Usar Laravel com Vue e Inertia.

Motivo:

- reduz complexidade;
- entrega mais rápida;
- autenticação mais simples;
- menos duplicação entre backend e frontend;
- bom para sistema interno.

## DT002 - PostgreSQL

Decisão:

Usar PostgreSQL.

Motivo:

- robustez;
- integridade relacional;
- bom para relatórios;
- boa escolha para sistemas internos com histórico.

## DT003 - Laravel Sail

Decisão:

Usar Sail para ambiente local.

Motivo:

- gratuito;
- funciona no Linux;
- usa Docker;
- reduz problemas de versão local;
- facilita subir banco e aplicação.

## DT004 - Pest

Decisão:

Usar Pest para testes.

Motivo:

- sintaxe simples;
- ótimo para Laravel;
- boa experiência para TDD;
- facilita leitura dos testes.

## DT005 - Monólito modular

Decisão:

Não separar backend e frontend em projetos diferentes no MVP.

Motivo:

- menor complexidade;
- menos setup;
- menos autenticação duplicada;
- menor risco de atrasar;
- mais adequado para projeto interno.

## DT006 - Roles simples no início

Decisão:

Começar com enum de roles.

Roles:

```txt
admin
manager
pcm
maintainer
```

Motivo:

- suficiente para o MVP;
- fácil de testar;
- fácil de entender.

Futuro:

Se precisar de permissões configuráveis, avaliar pacote ou tabela de permissions.

## DT007 - Código do manutentor vs ferramenta física

Decisão:

Não criar código único por ferramenta física no MVP. O código marcado nas ferramentas pertence ao manutentor e fica em `EmployeeProfile.tool_code`.

Exemplo: se Nicolas possui o código `18D`, todas as ferramentas sob responsabilidade dele são marcadas como `18D`.

Motivo:

- reflete o processo real da empresa;
- simplifica a operação;
- evita modelar patrimônio individual que não existe hoje;
- lista padrão usa ToolType;
- requisição usa ToolType;
- entrega usa ToolType + quantidade + manutentor;
- rastreabilidade operacional acontece pelo código único do manutentor.

## DT008 - Confirmação de recebimento obrigatória

Decisão:

Entrega não entra como responsabilidade final até o manutentor confirmar.

Motivo:

- segurança jurídica/operacional;
- rastreabilidade;
- evita entrega sem aceite;
- deixa pendências visíveis.

## DT009 - Auditoria

Decisão:

Registrar operações críticas.

Motivo:

- controle operacional;
- segurança;
- histórico;
- responsabilidade.

Operações críticas:

- entrega;
- confirmação;
- recusa;
- avaria;
- perda;
- baixa;
- alteração de prazo;
- mudança de responsável.
