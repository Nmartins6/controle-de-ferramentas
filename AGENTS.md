# AGENTS.md

Este arquivo orienta agentes de IA, como Codex, a trabalhar neste projeto com segurança, qualidade e consistência.

## Nome do projeto

Controle de Ferramentas

## Objetivo

Criar um sistema interno para controle de ferramentas de manutenção em uma empresa alimentícia, com rastreabilidade por código único do manutentor, requisições, entregas, confirmação de recebimento, listas individuais e geração de PDF.

Regra central: o código físico marcado nas ferramentas pertence ao manutentor, não à ferramenta individual. Exemplo: se Nicolas possui o código `18D`, caixa, carrinho, alicate e demais ferramentas dele são marcados com `18D`. Esse código deve ser único por manutentor.

## Stack

- PHP
- Laravel
- Vue
- Inertia
- PostgreSQL
- Docker / Laravel Sail
- Pest
- Tailwind CSS
- Arquitetura: monólito modular com DDD leve

## Regras obrigatórias para agentes

1. Antes de implementar qualquer tarefa, leia os documentos em `docs/`.
2. Antes de alterar arquivos, explique o plano.
3. Liste os arquivos que pretende criar ou alterar.
4. Faça mudanças pequenas e focadas.
5. Não implemente módulos fora do escopo da tarefa.
6. Não remova arquivos sem justificar.
7. Não altere regras de negócio sem avisar.
8. Não altere contratos públicos sem atualizar testes.
9. Não ignore testes falhando.
10. Não adicione dependências sem justificar.
11. Não coloque regra de negócio complexa em controllers.
12. Não misture regras de autorização com validação de formulário.
13. Não exponha dados de outros manutentores para usuário sem permissão.
14. Toda feature relevante deve ter teste.
15. Toda migration deve preservar integridade de dados.
16. Use nomes claros em português ou inglês de forma consistente.
17. Prefira inglês no código e português na documentação de negócio.
18. Não crie abstrações exageradas antes de existir necessidade real.
19. Não criar microserviços.
20. Não criar API separada no MVP sem necessidade.

## Arquitetura desejada

O projeto deve seguir um monólito modular. Exemplo de organização:

```txt
app/
  Domain/
    Tools/
    Employees/
    Requests/
    Deliveries/
    Lists/
  Application/
    Tools/
    Employees/
    Requests/
    Deliveries/
    Lists/
  Infrastructure/
    Pdf/
    Persistence/
  Http/
    Controllers/
    Requests/
    Resources/
    Middleware/
  Models/
  Policies/
  Enums/
```

## Camadas

### Domain

Contém regras centrais do negócio.

Pode conter:

- entidades de domínio;
- value objects;
- enums;
- regras de status;
- métodos que expressam comportamento de negócio.

Não deve depender de:

- controllers;
- banco de dados;
- Eloquent diretamente em regras complexas;
- Vue;
- request HTTP.

### Application

Contém casos de uso.

Exemplos:

- `CreateToolTypeAction`
- `RequestToolAction`
- `DeliverToolAction`
- `ConfirmToolReceiptAction`
- `GenerateEmployeeToolListPdfAction`

### Infrastructure

Contém detalhes externos.

Exemplos:

- geração de PDF;
- persistência específica;
- serviços de arquivo;
- integrações futuras.

### Http

Contém entrada e saída web.

Exemplos:

- controllers;
- form requests;
- resources;
- middleware.

## Padrões de teste

Use Pest.

Tipos de teste:

- Unit: regras puras e value objects.
- Feature: fluxos HTTP, permissões, banco e telas principais.
- Browser/E2E: apenas quando necessário futuramente.

Todo fluxo crítico deve ter teste:

- login;
- criação de manutentor;
- criação de tipo de ferramenta;
- vínculo de ferramenta à lista do manutentor usando o código único dele;
- requisição de ferramenta;
- entrega;
- confirmação de recebimento;
- geração de PDF;
- bloqueio de acesso indevido.

## Padrão de commits

Use Conventional Commits:

```txt
feat(tools): add tool type registration
fix(requests): prevent unauthorized approval
test(deliveries): cover receipt confirmation flow
docs(project): update business rules
refactor(lists): simplify list status calculation
```

## Checklist antes de finalizar uma tarefa

- [ ] Código implementado.
- [ ] Testes criados ou atualizados.
- [ ] `php artisan test` passando.
- [ ] Migrations revisadas.
- [ ] Permissões revisadas.
- [ ] Nenhuma regra de negócio importante ficou só no frontend.
- [ ] Documentação atualizada, se necessário.
- [ ] Mudanças explicadas no final.

## Prompt padrão para iniciar uma tarefa

```txt
Leia o AGENTS.md e os arquivos em docs relacionados à tarefa.
Analise o projeto atual sem alterar arquivos.
Depois explique:
1. qual é o entendimento da tarefa;
2. quais arquivos serão alterados;
3. quais testes serão criados;
4. quais riscos existem;
5. qual será a ordem de implementação.

Não implemente nada antes desse plano.
```
