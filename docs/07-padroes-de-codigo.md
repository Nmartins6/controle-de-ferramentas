# 07 - Padrões de Código

## Linguagem

- Código em inglês.
- Documentação de negócio em português.
- Commits em inglês ou português, mas manter consistência.

## Laravel

Usar padrões do Laravel sempre que possível.

Preferir:

- Form Requests para validação.
- Policies para autorização.
- Actions para casos de uso.
- Enums para status.
- Factories para testes.
- Seeders para dados iniciais.
- Migrations pequenas e claras.
- Soft deletes em entidades operacionais importantes.

Evitar:

- regra de negócio complexa no controller;
- queries grandes duplicadas em vários lugares;
- validação apenas no frontend;
- strings soltas para status;
- permissões feitas apenas em Vue;
- models gigantes com todas as regras do sistema.

## Nomes sugeridos

### Models

```txt
User
EmployeeProfile
Position
ToolCategory
ToolType
StandardToolKit
StandardToolKitItem
EmployeeToolList
EmployeeToolListItem
ToolRequest
ToolRequestItem
ToolDelivery
ToolDeliveryItem
ToolIncident
AuditLog
```

### Enums

```txt
UserRole
EmployeeToolListItemStatus
ToolCondition
ToolRequestStatus
ToolDeliveryStatus
ToolListStatus
ToolIncidentType
ToolIncidentStatus
```

### Actions

```txt
CreateEmployeeAction
CreateToolTypeAction
CreateStandardToolKitAction
CreateToolRequestAction
ApproveToolRequestAction
RejectToolRequestAction
DeliverToolAction
ConfirmToolReceiptAction
RejectToolReceiptAction
ReportToolIncidentAction
ResolveToolIncidentAction
GenerateEmployeeToolListPdfAction
```

### Controllers

```txt
DashboardController
EmployeeController
PositionController
ToolCategoryController
ToolTypeController
StandardToolKitController
EmployeeToolListController
ToolRequestController
ToolDeliveryController
ToolIncidentController
ReportController
```

### Form Requests

```txt
StoreEmployeeRequest
UpdateEmployeeRequest
StoreToolTypeRequest
StoreToolRequestRequest
ApproveToolRequestRequest
RejectToolRequestRequest
StoreToolDeliveryRequest
ConfirmToolReceiptRequest
ReportToolIncidentRequest
```

## Controllers

Controllers devem ser curtos.

Exemplo de responsabilidade:

```php
public function store(StoreToolTypeRequest $request, CreateToolTypeAction $action)
{
    $this->authorize('create', ToolType::class);

    $action->execute($request->validated());

    return redirect()->route('tool-types.index')
        ->with('success', 'Tipo de ferramenta cadastrado com sucesso.');
}
```

## Actions

Actions devem concentrar fluxos de negócio.

Exemplo:

```php
final class ConfirmToolReceiptAction
{
    public function execute(ToolDelivery $delivery, User $user): void
    {
        // validar se o usuário pode confirmar
        // atualizar entrega
        // atualizar itens entregues
        // adicionar ou atualizar itens na lista do manutentor
        // registrar auditoria
    }
}
```

## Validações

Validações de entrada ficam em Form Requests.

Regras de estado ficam em Actions/Domain.

Exemplo:

- "campo reason é obrigatório" => Form Request.
- "somente o manutentor destinatário pode confirmar recebimento" => Action/Domain.

## Autorização

Usar Policies.

Exemplos:

```txt
ToolRequestPolicy
ToolDeliveryPolicy
EmployeeToolListPolicy
ToolIncidentPolicy
```

## Testes

Usar Pest.

### Organização

```txt
tests/
  Unit/
    Domain/
    Actions/
  Feature/
    Auth/
    Employees/
    Tools/
    Requests/
    Deliveries/
    ToolLists/
```

### Padrão de nomes

```txt
it('allows a manager to create a tool type')
it('prevents a maintainer from viewing another maintainer tool list')
it('adds delivered items to the maintainer list when receipt is confirmed')
```

## Banco

### Migrations

- Uma migration por mudança lógica.
- Usar foreign keys.
- Usar indexes em campos de busca.
- Usar enums com cuidado; preferir string + Enum PHP para flexibilidade.
- Evitar apagar dados importantes.

### Soft delete

Usar soft delete em:

- listas individuais e itens de ferramentas;
- tipos de ferramentas;
- cargos;
- perfis de colaboradores;
- listas operacionais, quando fizer sentido.

## Status

Status devem usar Enum PHP.

Não usar strings soltas como:

```php
$status = 'approved';
```

Preferir:

```php
$status = ToolRequestStatus::Approved;
```

## Frontend

Usar Vue com componentes reutilizáveis.

Componentes sugeridos:

```txt
StatusBadge.vue
AppTable.vue
Pagination.vue
ConfirmDialog.vue
FormInput.vue
FormSelect.vue
FormTextarea.vue
EmptyState.vue
DangerButton.vue
PrimaryButton.vue
```

## Design

- Foco em clareza operacional.
- Não exagerar em animações.
- Priorizar tabelas legíveis.
- Status com cores consistentes.
- Feedback claro após ações.

## Commits

Formato recomendado:

```txt
feat(scope): message
fix(scope): message
test(scope): message
docs(scope): message
refactor(scope): message
chore(scope): message
```

Exemplos:

```txt
feat(tools): add tool type registration
test(deliveries): cover receipt confirmation
docs(project): add business rules
fix(requests): prevent invalid status transition
```

## Checklist para pull request ou revisão

- [ ] Tarefa pequena e focada.
- [ ] Testes criados.
- [ ] Permissões verificadas.
- [ ] Validações no backend.
- [ ] Status usando Enum.
- [ ] Sem regra crítica apenas no frontend.
- [ ] Sem dados sensíveis expostos.
- [ ] Sem dependência nova sem justificativa.
- [ ] Documentação atualizada se necessário.
