# 03 - Arquitetura

## Decisão principal

Usar um monólito modular com Laravel + Vue + Inertia.

## Justificativa

O projeto é interno, tem urgência e precisa de telas administrativas, autenticação, permissões, formulários e geração de PDF. Separar backend e frontend em aplicações independentes logo no início aumentaria complexidade sem necessidade.

Com Laravel + Vue + Inertia:

- o backend e o frontend ficam no mesmo projeto;
- a autenticação por sessão é mais simples;
- as telas Vue recebem dados do Laravel sem criar uma API completa no MVP;
- as permissões podem usar policies do Laravel;
- os testes de fluxo ficam mais simples;
- o deploy local com Docker fica mais rápido.

## Princípios

- Código simples.
- Módulos claros.
- Regras de negócio fora dos controllers.
- Testes automatizados.
- Autorização no backend.
- Validação no backend.
- Frontend não deve ser a fonte da verdade.
- Histórico e auditoria para operações críticas.

## Organização sugerida

```txt
app/
  Domain/
    Employees/
    Tools/
    ToolLists/
    Requests/
    Deliveries/
    Incidents/
  Application/
    Employees/
    Tools/
    ToolLists/
    Requests/
    Deliveries/
    Incidents/
    Reports/
  Http/
    Controllers/
      Admin/
      Manager/
      Maintainer/
    Requests/
    Resources/
    Middleware/
  Models/
  Policies/
  Enums/
  Services/
    Pdf/
database/
  migrations/
  seeders/
  factories/
resources/
  js/
    Pages/
    Components/
    Layouts/
    Composables/
  views/
tests/
  Feature/
  Unit/
docs/
```

## Domain

Contém conceitos centrais do negócio.

Exemplos:

- status de ferramenta;
- status de requisição;
- status de entrega;
- regras de confirmação;
- regras de lista vencida;
- regras de comparação com lista padrão.

No Laravel, parte do domínio pode estar em:

```txt
app/Domain
app/Enums
app/Models
```

Para evitar complexidade desnecessária, Eloquent Models podem existir, mas regras complexas devem ir para classes de domínio ou actions.

## Application

Contém casos de uso.

Exemplos:

```txt
app/Application/Tools/CreateToolTypeAction.php
app/Application/Requests/CreateToolRequestAction.php
app/Application/Deliveries/DeliverToolAction.php
app/Application/Deliveries/ConfirmToolReceiptAction.php
app/Application/ToolLists/GenerateToolListPdfAction.php
```

Cada action deve ter responsabilidade clara.

## Http

Contém controllers, form requests e entrada/saída web.

Controllers devem:

- receber request;
- autorizar ação;
- validar entrada com Form Request;
- chamar action;
- retornar redirect ou Inertia response.

Controllers não devem:

- conter regra de negócio complexa;
- montar PDFs diretamente;
- decidir status complexos;
- alterar múltiplos modelos sem action.

## Frontend

Usar Vue com Inertia.

Organização sugerida:

```txt
resources/js/
  Pages/
    Dashboard.vue
    Tools/
    Employees/
    Requests/
    Deliveries/
    ToolLists/
  Components/
    AppLayout.vue
    StatusBadge.vue
    DataTable.vue
    ConfirmDialog.vue
    FormError.vue
  Composables/
    usePermissions.js
    useStatusLabels.js
```

## Banco de dados

Banco recomendado: PostgreSQL.

Motivos:

- robusto;
- bom para relatórios;
- ótimo com integridade relacional;
- bom suporte no Laravel;
- adequado para histórico e auditoria.

MySQL também funcionaria, mas PostgreSQL é a recomendação inicial.

## Autenticação

Usar autenticação web padrão do Laravel Starter Kit com Vue/Inertia.

Para este MVP, evitar API token se o frontend estiver no mesmo projeto. Sanctum pode ser usado futuramente se for criada uma API para app mobile ou SPA separada.

## Autorização

Usar:

- roles;
- policies;
- gates quando necessário;
- middleware para áreas principais.

Perfis iniciais:

```txt
admin
manager
pcm
maintainer
```

## Testes

Usar Pest.

### Unit tests

Para regras puras:

- cálculo de status da lista;
- transições de status;
- regras de entrega;
- regras de confirmação;
- validação de estados.

### Feature tests

Para fluxos:

- admin cria gestor;
- gestor cria manutentor;
- gestor cadastra tipo de ferramenta;
- manutentor requisita ferramenta;
- gestor aprova requisição;
- gestor entrega ferramenta;
- manutentor confirma recebimento;
- lista é atualizada;
- manutentor não acessa lista de outro.

## Status principais

### EmployeeToolListItemStatus

```txt
active
pending_confirmation
removed
returned
lost
damaged
```

### ToolRequestStatus

```txt
pending
approved
rejected
cancelled
delivered
```

### DeliveryStatus

```txt
pending_confirmation
confirmed
rejected
cancelled
```

### ToolListStatus

```txt
updated
outdated
expired
pending_confirmation
```

### IncidentStatus

```txt
open
under_review
resolved
rejected
```

## Segurança

- Nunca confiar no frontend para permissões.
- Todo controller deve validar autorização.
- Manutentor não pode acessar dados de outro manutentor.
- Operações críticas devem gerar auditoria.
- Evitar delete físico de dados importantes.
- Preferir soft deletes em entidades operacionais.
- Usar timestamps.
- Senhas devem seguir padrão seguro do Laravel.

## Deploy local para teste

Usar Laravel Sail.

Ambiente local previsto:

```txt
PHP
Laravel
PostgreSQL
Redis opcional
Node
Vite
```

## Quando criar API separada

Somente criar API separada se no futuro houver:

- aplicativo mobile;
- integração externa;
- frontend separado hospedado fora do Laravel;
- necessidade clara de consumo por terceiros.

No MVP, não criar API REST completa sem necessidade.
