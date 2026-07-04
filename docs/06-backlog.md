# 06 - Backlog

## Estratégia

Implementar por módulos pequenos, sempre com testes.

Cada tarefa deve seguir:

1. Analisar arquivos.
2. Criar teste.
3. Implementar o mínimo.
4. Rodar testes.
5. Refatorar.
6. Atualizar documentação se necessário.

## EPIC 00 - Setup inicial

### TASK 00.01 - Criar projeto Laravel com Vue

Escopo:

- Criar projeto Laravel.
- Instalar starter kit com Vue/Inertia.
- Configurar banco PostgreSQL.
- Configurar Sail.
- Configurar Pest.
- Criar layout base.

Critérios de aceite:

- Projeto sobe localmente.
- Login funciona.
- Testes iniciais passam.
- Vue/Inertia funcionando.
- Banco configurado.

Prompt Codex:

```txt
Crie o setup inicial do projeto Controle de Ferramentas usando Laravel, Vue, Inertia, PostgreSQL, Sail e Pest.
Antes de implementar, explique o plano e os comandos que serão usados.
Não implemente regras de negócio ainda.
```

## EPIC 01 - Perfis e permissões

### TASK 01.01 - Criar roles de usuário

Escopo:

- Criar enum de roles.
- Adicionar campo role no usuário.
- Criar seed de admin.
- Criar helpers/policies iniciais.

Critérios de aceite:

- Usuário tem role.
- Admin pode acessar área administrativa.
- Manutentor não acessa área de gestor.
- Testes cobrindo acesso permitido e negado.

Prompt Codex:

```txt
Implemente roles admin, manager, pcm e maintainer.
Crie enum, migration se necessário, seed de admin e testes de autorização.
Não crie ainda cadastro de ferramentas.
```

## EPIC 02 - Cargos e manutentores

### TASK 02.01 - Cadastro de cargos

Critérios de aceite:

- Gestor cria cargo.
- Gestor edita cargo.
- Cargo pode ser inativado.
- Manutentor não acessa cadastro de cargo.
- Testes de feature criados.

### TASK 02.02 - Cadastro de manutentores

Critérios de aceite:

- Gestor cria manutentor.
- Manutentor tem usuário, código único de ferramentas e cargo.
- `tool_code` é obrigatório e único.
- `tool_code` é normalizado em maiúsculas.
- Matrícula funcional é opcional, caso a empresa use.
- Manutentor pode fazer login.
- Criar lista individual automaticamente.
- Testes cobrindo validação, código duplicado e permissões.

## EPIC 03 - Ferramentas

### TASK 03.01 - Categorias de ferramentas

Critérios de aceite:

- Gestor cria categoria.
- Gestor edita categoria.
- Categoria pode ser inativada.
- Categoria não deve ser apagada fisicamente se usada.

### TASK 03.02 - Tipos de ferramentas

Critérios de aceite:

- Gestor cria tipo de ferramenta.
- Tipo possui nome, categoria, descrição e link de compra opcional.
- Nome obrigatório.
- Categoria opcional ou obrigatória conforme decisão do projeto.
- Testes criados.


## EPIC 04 - Lista padrão

### TASK 04.01 - Criar lista padrão por cargo

Critérios de aceite:

- Gestor cria lista padrão para cargo.
- Adiciona tipo de ferramenta e quantidade esperada.
- Quantidade deve ser maior que zero.
- Não deve duplicar o mesmo tipo na mesma lista.
- Testes criados.

## EPIC 05 - Lista individual

### TASK 05.01 - Criar lista individual ao criar manutentor

Critérios de aceite:

- Ao criar manutentor, criar lista individual vazia.
- Lista começa como desatualizada ou atualizada conforme regra definida.
- Testes criados.

### TASK 05.02 - Visualizar lista individual

Critérios de aceite:

- Gestor visualiza lista de qualquer manutentor.
- Manutentor visualiza somente a própria lista.
- PCM visualiza conforme permissão.
- Testes de autorização criados.

### TASK 05.03 - Definir prazo de atualização

Critérios de aceite:

- Gestor define prazo.
- Lista vencida aparece como vencida.
- Teste da regra de vencimento.

## EPIC 06 - Requisições

### TASK 06.01 - Manutentor solicita ferramenta

Critérios de aceite:

- Manutentor cria requisição.
- Deve informar tipo de ferramenta, quantidade e motivo.
- Requisição começa pendente.
- Gestor vê requisições pendentes.
- Testes criados.

### TASK 06.02 - Aprovar ou recusar requisição

Critérios de aceite:

- Gestor aprova.
- Gestor recusa com justificativa.
- Manutentor vê decisão.
- Testes de permissão e status.

## EPIC 07 - Entrega e confirmação

### TASK 07.01 - Registrar entrega

Critérios de aceite:

- Gestor seleciona manutentor destinatário.
- Gestor seleciona tipo de ferramenta e quantidade.
- Entrega fica `pending_confirmation`.
- A entrega exibe o `tool_code` do manutentor destinatário.
- Não criar `ToolAsset` nem código individual por ferramenta física.
- Testes criados.

### TASK 07.02 - Confirmar recebimento

Critérios de aceite:

- Manutentor confirma entrega recebida.
- Itens entregues entram ou atualizam a lista individual.
- Lista individual mantém os itens vinculados ao `tool_code` do manutentor.
- Data/hora de confirmação registrada.
- Texto de responsabilidade registrado.
- Testes criados.

### TASK 07.03 - Recusar recebimento

Critérios de aceite:

- Manutentor pode recusar com justificativa.
- Entrega fica rejected.
- Itens recusados não entram na lista individual.
- Gestor visualiza recusa.
- Testes criados.

## EPIC 08 - Ocorrências

### TASK 08.01 - Informar avaria/perda

Critérios de aceite:

- Manutentor cria ocorrência.
- Deve informar ferramenta e descrição.
- Gestor visualiza ocorrência aberta.
- Testes criados.

### TASK 08.02 - Resolver ocorrência

Critérios de aceite:

- Gestor resolve ocorrência.
- Pode marcar item da lista como avariado, perdido, baixado ou substituído.
- Histórico registrado.
- Testes criados.

## EPIC 09 - PDF

### TASK 09.01 - Gerar lista individual em PDF

Critérios de aceite:

- Gestor gera PDF de qualquer manutentor.
- Manutentor gera PDF da própria lista.
- PDF mostra dados principais.
- PDF não expõe dados indevidos.
- Testes básicos de autorização criados.

## EPIC 10 - Dashboard

### TASK 10.01 - Dashboard do gestor

Critérios de aceite:

- Mostrar listas vencidas.
- Mostrar requisições pendentes.
- Mostrar entregas pendentes.
- Mostrar ferramentas avariadas/perdidas.
- Mostrar manutentores sem lista ou com lista desatualizada.
- Testes de consulta principais.

## Ordem recomendada de implementação

```txt
00 - Setup
01 - Roles
02 - Cargos
03 - Manutentores
04 - Categorias
05 - Tipos de ferramentas
07 - Lista padrão
08 - Lista individual
09 - Requisição
10 - Entrega
11 - Confirmação
12 - Ocorrências
13 - PDF
14 - Dashboard
```
