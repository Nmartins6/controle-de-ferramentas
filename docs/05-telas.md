# 05 - Telas Principais

## Layout geral

O sistema deve ter um layout simples, limpo e operacional.

Sugestão de menu lateral:

```txt
Dashboard
Minha Lista
Requisições
Entregas
Ferramentas
Tipos de Ferramentas
Listas Padrão
Manutentores
Cargos
Ocorrências
Relatórios
Usuários
Configurações
```

O menu deve mudar conforme o perfil do usuário.

## Telas públicas

### Login

Campos:

- e-mail;
- senha;
- lembrar de mim;
- link de recuperação de senha.

### Recuperação de senha

Fluxo padrão do Laravel.

## Telas do Administrador

### Dashboard Admin

Indicadores:

- total de gestores;
- total de usuários;
- usuários ativos/inativos;
- últimos acessos ou cadastros.

### Gestão de usuários

Ações:

- criar gestor;
- editar usuário;
- ativar/desativar usuário;
- redefinir senha.

## Telas do Gestor

### Dashboard do Gestor

Cards principais:

- listas vencidas;
- listas desatualizadas;
- manutentores sem lista;
- requisições pendentes;
- entregas aguardando confirmação;
- ferramentas avariadas;
- ferramentas perdidas;
- tipos de ferramentas cadastrados;
- ferramentas nas listas dos manutentores.

Tabelas de atenção:

- requisições pendentes;
- listas com prazo vencido;
- entregas não confirmadas;
- ocorrências abertas.

### Manutentores

Lista com:

- nome;
- código único de ferramentas;
- matrícula funcional, se existir;
- cargo;
- status da lista;
- prazo de atualização;
- quantidade de ferramentas;
- pendências.

Ações:

- criar manutentor;
- editar;
- acessar lista;
- definir prazo de atualização;
- gerar PDF.

### Cadastro de manutentor

Campos:

- nome;
- e-mail;
- código único de ferramentas;
- matrícula funcional, se existir;
- cargo;
- setor;
- turno;
- ativo/inativo.

### Cargos

Lista de cargos.

Ações:

- criar cargo;
- editar cargo;
- ativar/inativar;
- acessar lista padrão.

### Lista padrão por cargo

Campos:

- cargo;
- ferramenta esperada;
- quantidade;
- obrigatória;
- observações.

Ações:

- adicionar item;
- remover item;
- alterar quantidade;
- comparar com listas individuais.

### Tipos de ferramentas

Lista com:

- nome;
- categoria;
- descrição;
- link de compra;
- ativo/inativo.

Ações:

- criar tipo;
- editar;
- inativar;
- ver quais manutentores possuem esse tipo de ferramenta.

### Ferramentas por manutentor

Lista com:

- manutentor;
- código único de ferramentas;
- tipo de ferramenta;
- quantidade;
- marca/modelo, se informado;
- condição;
- status.

Ações:

- acessar lista do manutentor;
- ver histórico de entregas;
- marcar avaria;
- marcar perda;
- baixar item da lista;
- registrar entrega.

### Requisições

Lista com:

- solicitante;
- ferramenta solicitada;
- quantidade;
- motivo;
- status;
- data;
- decisão.

Ações:

- aprovar;
- recusar;
- gerar entrega.

### Entregas

Lista com:

- manutentor;
- ferramenta;
- código único do manutentor;
- entregue por;
- data de entrega;
- status;
- confirmação.

Ações:

- cancelar;
- reenviar pendência;
- visualizar aceite.

### Ocorrências

Lista com:

- ferramenta;
- código único do manutentor;
- manutentor;
- tipo;
- status;
- data;
- descrição.

Ações:

- avaliar;
- resolver;
- rejeitar;
- substituir ferramenta;
- baixar ferramenta.

### Relatórios

Relatórios iniciais:

- ferramentas por manutentor;
- manutentores por ferramenta;
- listas vencidas;
- requisições pendentes;
- entregas aguardando confirmação;
- ferramentas avariadas/perdidas;
- sugestão de compras por lista padrão.

## Telas do PCM

### Dashboard PCM

Similar ao dashboard do gestor, mas com ações limitadas conforme permissão.

### Requisições

Pode acompanhar e, se autorizado, aprovar/recusar.

### Entregas

Pode registrar entrega se autorizado.

### Relatórios

Pode gerar relatórios operacionais.

## Telas do Manutentor

### Minha Lista

Mostra:

- ferramentas sob responsabilidade;
- código único do manutentor;
- tipo;
- condição;
- data de recebimento;
- status;
- observações.

Ações:

- baixar PDF;
- solicitar atualização;
- informar avaria;
- informar perda;
- solicitar substituição.

### Minhas Requisições

Mostra:

- ferramenta solicitada;
- motivo;
- status;
- data;
- resposta do gestor.

Ações:

- criar requisição;
- cancelar requisição pendente.

### Nova Requisição

Campos:

- tipo de ferramenta;
- quantidade;
- motivo;
- observações.

### Confirmações pendentes

Mostra entregas aguardando aceite.

Ações:

- confirmar recebimento;
- recusar recebimento com justificativa.

Texto sugerido de confirmação:

```txt
Confirmo que recebi a(s) ferramenta(s) listada(s), identificada(s) pelo meu código único de ferramentas, e estou ciente da minha responsabilidade de guarda, zelo e comunicação imediata em caso de avaria, perda ou necessidade de substituição.
```

### Informar ocorrência

Campos:

- ferramenta;
- tipo de ocorrência;
- descrição;
- foto opcional futuramente.

## Design sugerido

Visual operacional e limpo:

- fundo claro;
- azul escuro ou grafite para navegação;
- verde para status OK;
- amarelo para atenção;
- vermelho para vencido/perdido/avariado;
- cinza para inativo/baixado.

Evitar visual muito chamativo. O sistema precisa parecer confiável e profissional.
