# 08 - Prompts para Codex

## Prompt base para qualquer tarefa

```txt
Leia o AGENTS.md e os documentos em docs relacionados a esta tarefa.

Tarefa:
[descrever tarefa]

Contexto:
O projeto Controle de Ferramentas usa Laravel, Vue, Inertia, PostgreSQL, Sail e Pest.
A arquitetura é um monólito modular com DDD leve.
Controllers devem ser finos.
Regras de negócio devem ficar em Actions/Domain.
Autorização deve ser feita no backend com Policies.
Testes devem ser criados com Pest.

Antes de implementar:
1. Analise a estrutura atual.
2. Explique o plano.
3. Liste arquivos que serão criados/alterados.
4. Liste testes necessários.
5. Aguarde minha aprovação.

Não altere arquivos ainda.
```

## Criar setup inicial

```txt
Crie o projeto Controle de Ferramentas do zero usando Laravel, Vue, Inertia, PostgreSQL, Sail e Pest.

Critérios:
- Projeto deve rodar localmente com Docker/Sail.
- Login deve funcionar.
- Vue/Inertia deve estar configurado.
- Pest deve estar configurado.
- Banco deve usar PostgreSQL.
- Não implementar regras de negócio ainda.
- Criar README inicial com comandos.

Antes de executar comandos ou alterar arquivos, explique o plano.
```

## Implementar roles

```txt
Implemente os perfis admin, manager, pcm e maintainer.

Critérios:
- Criar Enum UserRole.
- Adicionar role ao usuário.
- Criar seed de usuário admin.
- Criar middleware/policies iniciais se necessário.
- Impedir acesso indevido às áreas protegidas.
- Criar testes com Pest.

Não implemente cadastro de ferramentas nesta tarefa.
```

## Cadastro de cargos

```txt
Implemente o cadastro de cargos.

Critérios:
- Model Position.
- Migration.
- Factory.
- Controller.
- Form Requests.
- Páginas Vue/Inertia para listar, criar e editar.
- Apenas manager/admin podem gerenciar.
- Não permitir exclusão física se houver vínculo futuro.
- Criar testes de feature.

Siga os padrões de docs/07-padroes-de-codigo.md.
```

## Cadastro de manutentores

```txt
Implemente o cadastro de manutentores.

Critérios:
- Model EmployeeProfile.
- Vínculo com User.
- Vínculo com Position.
- Campo tool_code único, criado pelo gestor, representando o código marcado nas ferramentas do manutentor.
- Criar lista individual automaticamente.
- Manager/admin podem criar.
- Maintainer não pode criar.
- Criar testes de validação e autorização.

Não implemente ferramentas ainda.
```

## Cadastro de tipos de ferramentas

```txt
Implemente categorias e tipos de ferramentas.

Critérios:
- ToolCategory.
- ToolType.
- Campos conforme docs/04-modelagem-dados.md.
- Link de compra opcional.
- Inativação em vez de exclusão física.
- Páginas Vue/Inertia.
- Testes de feature.

Não implemente entrega ainda.
```

## Cadastro de tipos de ferramentas

```txt
Implemente o cadastro de tipos de ferramentas.

Contexto importante:
O código marcado nas ferramentas pertence ao manutentor, não à tipo de ferramenta individual.
Não crie ToolAsset nem asset_code único por ferramenta no MVP.

Critérios:
- Model ToolCategory, se ainda não existir.
- Model ToolType.
- ToolType deve ter nome, descrição, categoria opcional, link de compra opcional e observações de segurança.
- Manager/admin podem criar.
- Maintainer não pode criar.
- Inativar em vez de excluir fisicamente quando houver histórico.
- Criar testes com Pest.

Não implemente requisição ou entrega nesta tarefa.
```

## Lista padrão por cargo

```txt
Implemente lista padrão por cargo.

Critérios:
- StandardToolKit.
- StandardToolKitItem.
- Vínculo com Position.
- Vínculo com ToolType.
- Quantidade esperada maior que zero.
- Não permitir duplicar ToolType na mesma lista.
- Manager/admin podem gerenciar.
- Criar testes.

Não implemente comparação com lista individual ainda, apenas estrutura e CRUD.
```

## Requisição de ferramenta

```txt
Implemente o fluxo de requisição de ferramenta pelo manutentor.

Critérios:
- ToolRequest.
- ToolRequestItem.
- Status inicial pending.
- Manutentor pode criar requisição para si.
- Gestor/PCM pode visualizar pendentes.
- Motivo obrigatório.
- Testes de permissão, validação e criação.

Não implemente entrega nesta tarefa.
```

## Aprovar/recusar requisição

```txt
Implemente aprovação e recusa de requisições.

Critérios:
- Apenas manager/admin ou PCM autorizado podem decidir.
- Aprovação muda status para approved.
- Recusa exige justificativa e muda status para rejected.
- Registrar decided_by_user_id e decided_at.
- Manutentor deve visualizar status.
- Criar testes de transição de status e autorização.

Não implemente entrega ainda.
```

## Entrega de ferramenta

```txt
Implemente registro de entrega de ferramenta.

Critérios:
- ToolDelivery.
- ToolDeliveryItem.
- Gestor seleciona tipo de ferramenta e quantidade.
- Entrega fica pending_confirmation até aceite do manutentor.
- A entrega deve mostrar o tool_code do manutentor destinatário.
- Não criar validação baseada em ToolAssetStatus, pois o MVP não controla patrimônio individual por ferramenta física.
- Registrar delivered_by_user_id e delivered_at.
- Criar testes.

Não implemente confirmação ainda.
```

## Confirmação de recebimento

```txt
Implemente confirmação de recebimento pelo manutentor.

Critérios:
- Apenas o manutentor destinatário pode confirmar.
- Entrega muda para confirmed.
- Itens entregues entram ou atualizam a EmployeeToolList do manutentor.
- A lista usa o tool_code do manutentor como código operacional.
- Registrar confirmed_at.
- Registrar texto de responsabilidade.
- Criar testes cobrindo o fluxo completo.

Essa é uma regra crítica: não deixe somente no frontend.
```

## Geração de PDF

```txt
Implemente geração de PDF da lista individual.

Critérios:
- Gestor pode gerar PDF de qualquer manutentor.
- Manutentor pode gerar apenas o próprio PDF.
- PDF deve conter dados do manutentor, cargo, código único do manutentor, data e ferramentas.
- Não expor dados indevidos.
- Criar service/action para geração.
- Controller deve ser fino.
- Criar testes básicos de autorização.
```

## Dashboard do gestor

```txt
Implemente dashboard do gestor.

Indicadores:
- listas vencidas;
- listas desatualizadas;
- requisições pendentes;
- entregas aguardando confirmação;
- ferramentas avariadas;
- ferramentas perdidas;
- manutentores sem lista;
- tipos de ferramentas cadastrados;
- ferramentas nas listas dos manutentores.

Critérios:
- Dados devem vir do backend.
- Tela Vue/Inertia deve ser simples e responsiva.
- Criar testes para consultas principais.
```

## Revisar diff

```txt
Revise o diff atual como um revisor sênior.

Procure:
- violação de arquitetura;
- regras de negócio no controller;
- falta de teste;
- autorização faltando;
- validação faltando;
- risco de dados indevidos;
- nomes ruins;
- tool_code duplicado no cadastro de manutentor;
- dependências desnecessárias.

Não altere arquivos. Apenas liste problemas e sugestões.
```

## Corrigir erro

```txt
Estou recebendo este erro:

[colar erro completo]

Contexto:
[colar comando usado e o que eu esperava]

Tarefa:
Analise a causa provável e proponha correção mínima.
Antes de alterar arquivos, explique:
1. causa provável;
2. arquivos envolvidos;
3. solução proposta;
4. testes que devem ser rodados.
```

## Refatorar

```txt
Refatore o código abaixo/módulo abaixo sem alterar comportamento.

Objetivos:
- melhorar nomes;
- reduzir duplicação;
- manter testes passando;
- não alterar contratos públicos;
- não mudar banco;
- não criar dependências novas.

Antes de alterar, diga o plano.
```
