# 00 - Visão Geral

## Nome

Controle de Ferramentas

## Resumo

Sistema interno para controle de ferramentas utilizadas por mecânicos, eletricistas e eletromecânicos em uma empresa do ramo alimentício.

Cada manutentor possui um **código único de identificação de ferramentas**. Esse código é criado pelo gestor no cadastro do técnico e deve ser marcado em todas as ferramentas sob responsabilidade dele.

Exemplo: o técnico Nicolas possui o código `18D`. A caixa de ferramentas, o carrinho, o alicate, a chave e demais ferramentas dele são marcados com `18D`.

Portanto, o código identifica o **responsável**, não uma ferramenta individual. O sistema deve permitir controlar listas, requisições, entregas, avarias, pendências e confirmação de recebimento usando esse código como referência operacional.

## Problema

Hoje o controle depende de documentos físicos transportados pela fábrica. Isso dificulta:

- saber se a lista está atualizada;
- saber quem está com qual ferramenta;
- rastrear ferramentas entregues a cada código/manutentor;
- confirmar responsabilidade do colaborador;
- controlar avarias ou perdas;
- enxergar quem está sem ferramenta obrigatória;
- identificar necessidade de compra;
- padronizar ferramentas por cargo.

## Objetivos

### Objetivo principal

Dar ao gestor controle total da situação das ferramentas dos manutentores.

### Objetivos secundários

- Facilitar requisição de ferramentas.
- Reduzir perda de informação.
- Formalizar entrega e recebimento.
- Gerar lista individual em PDF.
- Controlar pendências e atrasos.
- Permitir lista padrão por cargo.
- Apoiar decisões de compra.

## Usuários

### Administrador

Responsável por criar gestores e manter o sistema.

### Gestor

Responsável por gerenciar colaboradores, ferramentas, listas, entregas e relatórios.

### PCM

Responsável por apoiar controle, planejamento, pendências e relatórios.

### Manutentor

Responsável por consultar sua lista, solicitar ferramentas, confirmar recebimento e informar avarias.

## Escopo do MVP

O MVP deve entregar o fluxo essencial:

1. Autenticação.
2. Perfis de acesso.
3. Cadastro de cargos.
4. Cadastro de manutentores.
5. Cadastro de tipos de ferramentas.
6. Cadastro de tipos de ferramentas, sem código individual por item físico.
7. Lista padrão por cargo.
8. Lista individual por manutentor.
9. Solicitação de ferramenta.
10. Entrega de ferramenta.
11. Confirmação de recebimento.
12. Registro de avaria/perda.
13. Controle de listas vencidas/desatualizadas.
14. Geração de PDF.
15. Dashboard do gestor.

## Fora do escopo inicial

- Integração com ERP externo.
- Integração com compras.
- Integração com WhatsApp.
- Aplicativo mobile nativo.
- Leitura de código de barras ou QR Code.
- Assinatura digital avançada.
- Controle financeiro completo.
- Multiempresa.
- Microserviços.
- BI avançado.

Esses itens podem ser avaliados em versões futuras.

## Indicadores de sucesso

O sistema será útil se o gestor conseguir responder rapidamente:

- Quem está sem lista?
- Quem está com lista vencida?
- Quem possui determinado tipo de ferramenta?
- Quem recebeu uma ferramenta recentemente?
- Quais ferramentas estão pendentes de entrega, aceite, reposição ou atualização?
- Quais ferramentas precisam ser compradas?
- Quais manutentores não confirmaram recebimento?
- Quais ferramentas foram avariadas ou perdidas?
