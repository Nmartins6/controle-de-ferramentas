# 09 - Relatórios e Dashboard

## Dashboard do gestor

O dashboard deve responder rapidamente às perguntas principais do gestor.

## Cards principais

### Listas vencidas

Mostra quantidade de listas com prazo de atualização vencido.

Objetivo:

- forçar atualização;
- evitar listas físicas desatualizadas.

### Listas desatualizadas

Mostra listas que possuem pendências, entregas não confirmadas ou divergências.

### Manutentores sem lista

Mostra colaboradores cadastrados sem lista individual criada.

### Requisições pendentes

Mostra solicitações aguardando decisão.

### Entregas aguardando confirmação

Mostra entregas feitas pelo gestor/PCM que ainda não foram confirmadas pelo manutentor.

### Ferramentas avariadas

Mostra ferramentas marcadas como avariadas ou com ocorrência aberta.

### Ferramentas perdidas

Mostra ferramentas informadas como perdidas/extraviadas.

### Tipos de ferramentas cadastrados

Mostra quantidade de tipos de ferramentas ativos e inativos.

### Ferramentas nas listas

Mostra ferramentas atualmente registradas nas listas dos manutentores.

## Tabelas de atenção

### Top 10 listas vencidas

Colunas:

```txt
Manutentor
Código do manutentor
Cargo
Vencimento
Dias vencida
Ação
```

### Requisições pendentes

Colunas:

```txt
Solicitante
Ferramenta
Quantidade
Motivo
Data
Ação
```

### Entregas pendentes

Colunas:

```txt
Manutentor
Ferramenta
Código do manutentor
Entregue por
Data
Dias pendente
Ação
```

### Ocorrências abertas

Colunas:

```txt
Ferramenta
Código do manutentor
Manutentor
Tipo
Data
Status
Ação
```

## Relatórios iniciais

## REL001 - Lista individual de ferramentas

Objetivo:

Mostrar todas as ferramentas sob responsabilidade de um manutentor.

Filtros:

- manutentor;
- cargo;
- status;
- data.

Exportação:

- PDF.

## REL002 - Ferramentas por colaborador

Objetivo:

Gestor visualiza a distribuição das ferramentas.

Colunas:

```txt
Manutentor
Código do manutentor
Cargo
Ferramenta
Código do manutentor
Status
Data de recebimento
```

## REL003 - Colaborador por ferramenta

Objetivo:

Encontrar rapidamente quais manutentores possuem determinado tipo de ferramenta.

Filtros:

- tipo de ferramenta;
- código do manutentor;
- status.

Colunas:

```txt
Tipo
Código do manutentor
Status
Responsável atual
Cargo
Última movimentação
```

## REL004 - Requisições pendentes

Objetivo:

Acompanhar solicitações abertas.

Colunas:

```txt
Solicitante
Cargo
Ferramenta solicitada
Quantidade
Motivo
Data
Status
```

## REL005 - Entregas aguardando confirmação

Objetivo:

Evitar entrega sem aceite formal.

Colunas:

```txt
Manutentor
Ferramenta
Código do manutentor
Entregue por
Data da entrega
Dias pendente
```

## REL006 - Ferramentas avariadas/perdidas

Objetivo:

Apoiar reposição, baixa e tratativa.

Colunas:

```txt
Ferramenta
Código do manutentor
Status
Responsável
Data da ocorrência
Descrição
Situação
```

## REL007 - Sugestão de compras

Objetivo:

Comparar lista padrão por cargo com lista real dos manutentores.

Exemplo:

```txt
Cargo: Eletricista
Ferramenta: Alicate amperímetro
Quantidade esperada: 5
Quantidade entregue: 3
Déficit: 2
Link de compra: disponível
```

## Observação

No MVP, não é necessário criar BI complexo. O foco deve ser:

- dashboard operacional;
- PDF da lista individual;
- consultas rápidas;
- relatórios simples com filtros.
