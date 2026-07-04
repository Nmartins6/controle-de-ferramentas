# 04 - Modelagem de Dados

Este documento descreve a modelagem sugerida para o sistema.

## Decisão principal de modelagem

O sistema **não** deve tratar o código marcado na ferramenta como código único da ferramenta física.

O código pertence ao manutentor.

Exemplo:

```txt
Manutentor: Nicolas
Código único de ferramentas: 18D
Caixa de ferramentas: 18D
Carrinho de ferramentas: 18D
Alicate: 18D
Chave: 18D
```

Portanto, a modelagem deve diferenciar:

- `ToolType`: tipo genérico da ferramenta;
- `EmployeeProfile.tool_code`: código único do manutentor;
- `EmployeeToolListItem`: ferramenta/tipo de ferramenta sob responsabilidade de um manutentor;
- `ToolDeliveryItem`: item entregue ao manutentor, ainda pendente ou confirmado.

Não criar `asset_code` único por ferramenta física no MVP.

## Entidades

## User

Representa um usuário com login.

Campos sugeridos:

```txt
id
name
email
password
role
active
email_verified_at
remember_token
created_at
updated_at
```

Roles:

```txt
admin
manager
pcm
maintainer
```

Relacionamentos:

- pode ter um EmployeeProfile;
- pode criar registros;
- pode aprovar requisições;
- pode registrar entregas.

## EmployeeProfile

Representa o perfil operacional do colaborador/manutentor.

Campos sugeridos:

```txt
id
user_id
tool_code
employee_registration
position_id
department
shift
active
created_at
updated_at
```

Observações:

- `tool_code` é o código único marcado nas ferramentas do manutentor, por exemplo `18D`.
- `employee_registration` é opcional e representa matrícula funcional, caso exista.
- `tool_code` deve ser único.
- `tool_code` deve ser normalizado em maiúsculas.

Relacionamentos:

- pertence a User;
- pertence a Position;
- possui EmployeeToolList;
- possui ToolRequests;
- possui ToolDeliveries;
- possui ToolIncidents.

## Position

Representa cargo/função.

Exemplos:

- Mecânico;
- Eletricista;
- Eletromecânico;
- Lubrificador;
- Soldador.

Campos sugeridos:

```txt
id
name
description
active
created_at
updated_at
```

Relacionamentos:

- possui EmployeeProfiles;
- possui StandardToolKits.

## ToolCategory

Categoria de ferramenta.

Exemplos:

- Alicates;
- Chaves;
- Medição;
- Corte;
- Solda;
- Iluminação;
- Segurança;
- Elétrica;
- Mecânica.

Campos sugeridos:

```txt
id
name
description
active
created_at
updated_at
```

## ToolType

Representa o tipo/modelo genérico da ferramenta.

Exemplos:

- Alicate Universal 8";
- Chave Combinada 10mm;
- Multímetro Digital;
- Lanterna Recarregável;
- Marreta 1kg.

Campos sugeridos:

```txt
id
tool_category_id
name
description
default_unit
purchase_url
minimum_quality_notes
food_safety_notes
active
created_at
updated_at
```

Relacionamentos:

- pertence a ToolCategory;
- aparece em StandardToolKitItems;
- aparece em EmployeeToolListItems;
- aparece em ToolRequestItems;
- aparece em ToolDeliveryItems.

## StandardToolKit

Lista padrão por cargo.

Campos sugeridos:

```txt
id
position_id
name
description
active
created_at
updated_at
```

Relacionamentos:

- pertence a Position;
- possui StandardToolKitItems.

## StandardToolKitItem

Item esperado na lista padrão.

Campos sugeridos:

```txt
id
standard_tool_kit_id
tool_type_id
expected_quantity
required
notes
created_at
updated_at
```

Relacionamentos:

- pertence a StandardToolKit;
- pertence a ToolType.

## EmployeeToolList

Lista individual do manutentor.

Campos sugeridos:

```txt
id
employee_profile_id
status
review_due_at
last_reviewed_at
notes
created_at
updated_at
```

Status sugeridos:

```txt
updated
outdated
expired
pending_confirmation
```

Relacionamentos:

- pertence a EmployeeProfile;
- possui EmployeeToolListItems.

## EmployeeToolListItem

Representa um tipo de ferramenta sob responsabilidade do manutentor.

Importante: o código exibido para esse item é o `tool_code` do manutentor dono da lista.

Campos sugeridos:

```txt
id
employee_tool_list_id
tool_type_id
quantity
condition
status
brand
model
notes
added_by_user_id
confirmed_at
removed_at
removal_reason
created_at
updated_at
```

Status sugeridos:

```txt
active
pending_confirmation
removed
returned
lost
damaged
```

Condições sugeridas:

```txt
new
good
used
damaged
unsafe
```

Relacionamentos:

- pertence a EmployeeToolList;
- pertence a ToolType;
- foi adicionado por User;
- pode possuir ocorrências.

## ToolRequest

Requisição feita por manutentor.

Campos sugeridos:

```txt
id
requester_employee_profile_id
status
reason
manager_notes
decided_by_user_id
decided_at
created_at
updated_at
```

Status sugeridos:

```txt
pending
approved
rejected
cancelled
delivered
```

Relacionamentos:

- pertence ao solicitante;
- possui ToolRequestItems;
- pode gerar ToolDelivery.

## ToolRequestItem

Item da requisição.

Campos sugeridos:

```txt
id
tool_request_id
tool_type_id
quantity
notes
created_at
updated_at
```

Relacionamentos:

- pertence a ToolRequest;
- pertence a ToolType.

## ToolDelivery

Registro de entrega.

Campos sugeridos:

```txt
id
tool_request_id
delivered_to_employee_profile_id
delivered_by_user_id
status
delivered_at
confirmed_at
rejected_at
rejection_reason
responsibility_text
created_at
updated_at
```

Status sugeridos:

```txt
pending_confirmation
confirmed
rejected
cancelled
```

Relacionamentos:

- pode estar vinculada a ToolRequest;
- possui ToolDeliveryItems;
- entregue por User;
- entregue para EmployeeProfile.

## ToolDeliveryItem

Item entregue ao manutentor.

Campos sugeridos:

```txt
id
tool_delivery_id
tool_type_id
quantity
condition
brand
model
notes
created_at
updated_at
```

Observações:

- Não possui `asset_code`.
- O código operacional da ferramenta entregue é derivado de `ToolDelivery.delivered_to_employee_profile.tool_code`.
- Após confirmação, este item deve criar ou atualizar um EmployeeToolListItem.

Relacionamentos:

- pertence a ToolDelivery;
- pertence a ToolType.

## ToolIncident

Ocorrência de avaria, perda ou problema.

Campos sugeridos:

```txt
id
employee_tool_list_item_id
employee_profile_id
reported_by_user_id
type
status
description
manager_notes
resolved_by_user_id
resolved_at
created_at
updated_at
```

Types:

```txt
damage
loss
maintenance_needed
replacement_needed
other
```

Status:

```txt
open
under_review
resolved
rejected
```

Relacionamentos:

- pertence a EmployeeToolListItem;
- pertence a EmployeeProfile;
- informado por User;
- pode ser resolvido por User.

## AuditLog

Registro de auditoria.

Campos sugeridos:

```txt
id
user_id
action
auditable_type
auditable_id
old_values
new_values
ip_address
user_agent
created_at
```

## Relacionamentos principais

```txt
User 1 - 0..1 EmployeeProfile
Position 1 - N EmployeeProfile
Position 1 - N StandardToolKit
StandardToolKit 1 - N StandardToolKitItem
ToolCategory 1 - N ToolType
ToolType 1 - N StandardToolKitItem
ToolType 1 - N EmployeeToolListItem
EmployeeProfile 1 - 1 EmployeeToolList
EmployeeToolList 1 - N EmployeeToolListItem
EmployeeProfile 1 - N ToolRequest
ToolRequest 1 - N ToolRequestItem
ToolRequest 0..1 - 1 ToolDelivery
ToolDelivery 1 - N ToolDeliveryItem
ToolType 1 - N ToolDeliveryItem
EmployeeToolListItem 1 - N ToolIncident
```

## Índices importantes

Criar índices para:

```txt
users.email
employee_profiles.tool_code
employee_profiles.position_id
tool_types.name
tool_requests.status
tool_deliveries.status
employee_tool_lists.status
employee_tool_lists.review_due_at
employee_tool_list_items.status
tool_incidents.status
```

## Restrições importantes

- `users.email` deve ser único.
- `employee_profiles.tool_code` deve ser único.
- `standard_tool_kit_items` não deve repetir `tool_type_id` na mesma lista padrão.
- `employee_tool_list_items` não deve repetir `tool_type_id` ativo na mesma lista individual sem necessidade; preferir atualizar quantidade.
- `tool_delivery_items.quantity` deve ser maior que zero.
- `tool_request_items.quantity` deve ser maior que zero.
- Uma entrega confirmada deve atualizar a lista do manutentor destinatário.
- Uma entrega recusada não deve atualizar a lista do manutentor.

## Campos que não devem existir no MVP

Evitar no MVP:

```txt
tool_assets.asset_code
tool_assets.current_employee_profile_id
```

Esses campos só fariam sentido se a empresa controlasse cada ferramenta física com patrimônio individual único. Pelo cenário atual, o código identifica o técnico responsável.
