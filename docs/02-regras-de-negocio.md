# 02 - Regras de Negócio

## Regra central do sistema

- RN001 - O código marcado fisicamente nas ferramentas pertence ao manutentor, não à ferramenta individual.
- RN002 - O código do manutentor deve ser único no sistema.
- RN003 - O código do manutentor deve ser criado pelo gestor no cadastro do técnico.
- RN004 - Todas as ferramentas sob responsabilidade de um manutentor devem ser marcadas com o código dele.
- RN005 - Exemplo: se Nicolas tem o código `18D`, então caixa, carrinho, alicate, chaves e demais ferramentas dele são identificados como `18D`.
- RN006 - O sistema não deve modelar o código como identificador único de uma ferramenta física individual.
- RN007 - A lista individual do manutentor deve usar o código dele como identificação operacional.

## Usuários e acesso

- RN008 - Administrador cria gestores.
- RN009 - Gestor cria manutentores e PCM.
- RN010 - Manutentor só acessa sua própria lista, requisições e ocorrências.
- RN011 - PCM pode visualizar e apoiar controles conforme permissão definida.
- RN012 - Usuário inativo não pode acessar o sistema.

## Manutentor e código

- RN013 - Todo manutentor deve ter um código único de ferramentas.
- RN014 - O código não pode ser vazio.
- RN015 - O código deve ser normalizado em maiúsculas, por exemplo `18d` vira `18D`.
- RN016 - Dois manutentores não podem ter o mesmo código.
- RN017 - O código não deve ser alterado sem registro de auditoria.
- RN018 - Alterar o código de um manutentor deve indicar que as ferramentas físicas precisam ser remarcadas.
- RN019 - O código pode ser diferente da matrícula funcional, caso a empresa tenha ambos.

## Tipos de ferramentas

- RN020 - Tipo de ferramenta representa a descrição genérica da ferramenta.
- RN021 - Exemplos: Alicate Universal 8", Chave Combinada 10mm, Multímetro Digital.
- RN022 - Tipo de ferramenta não representa uma unidade física única.
- RN023 - Tipo de ferramenta pode possuir link de compra.
- RN024 - Tipo de ferramenta pode possuir observações de qualidade e segurança de alimentos.
- RN025 - Tipo de ferramenta pode ser inativado, mas não deve ser apagado se tiver histórico.

## Lista padrão por cargo

- RN026 - Lista padrão deve ser definida por cargo.
- RN027 - Lista padrão deve conter tipos de ferramentas e quantidades esperadas.
- RN028 - Lista padrão não deve conter código de manutentor.
- RN029 - Um mesmo tipo de ferramenta não deve aparecer duplicado na mesma lista padrão.
- RN030 - Quantidade esperada deve ser maior que zero.

## Lista individual do manutentor

- RN031 - Cada manutentor deve possuir uma lista individual.
- RN032 - A lista individual deve exibir o código único do manutentor.
- RN033 - A lista individual deve conter tipos de ferramentas, quantidades, condição e status.
- RN034 - A lista individual representa a responsabilidade do manutentor sobre aqueles itens marcados com seu código.
- RN035 - Um item pode estar ativo, pendente de confirmação, removido, devolvido, perdido ou avariado.
- RN036 - A lista pode ficar vencida quando ultrapassar o prazo de atualização.
- RN037 - A lista pode ficar desatualizada quando houver entrega pendente, ocorrência aberta ou diferença em relação à lista padrão.

## Requisição de ferramenta

- RN038 - Manutentor pode solicitar ferramenta para si mesmo.
- RN039 - Requisição deve informar tipo de ferramenta, quantidade e motivo.
- RN040 - Requisição começa como pendente.
- RN041 - Gestor/PCM autorizado pode aprovar ou recusar.
- RN042 - Recusa deve possuir justificativa.
- RN043 - Aprovação não adiciona ferramenta automaticamente à lista; é necessário registrar entrega e confirmação.

## Entrega de ferramenta

- RN044 - Entrega deve ser registrada por gestor/PCM autorizado.
- RN045 - Entrega deve informar manutentor destinatário, tipo de ferramenta e quantidade.
- RN046 - O código da entrega deve ser o código único do manutentor destinatário.
- RN047 - Entrega registrada fica pendente de confirmação.
- RN048 - Enquanto pendente, a ferramenta ainda não deve ser considerada responsabilidade final do manutentor.
- RN049 - Entrega cancelada não deve alterar a lista individual.

## Confirmação de recebimento

- RN050 - Somente o manutentor destinatário pode confirmar recebimento.
- RN051 - Ao confirmar, o manutentor assume responsabilidade pelos itens entregues.
- RN052 - A confirmação deve registrar data, usuário e texto de responsabilidade.
- RN053 - Após confirmação, os itens entram ou atualizam a lista individual do manutentor.
- RN054 - O aceite deve exibir: manutentor, código único, ferramenta, quantidade, condição, data, usuário que entregou e usuário que recebeu.
- RN055 - O texto de responsabilidade deve deixar claro que o manutentor é responsável por guarda, zelo, comunicação de avaria, perda ou necessidade de substituição.

## Recusa de recebimento

- RN056 - Manutentor pode recusar recebimento.
- RN057 - Recusa deve exigir justificativa.
- RN058 - Recusa não deve adicionar itens à lista individual.
- RN059 - Entrega recusada deve ficar visível para gestor/PCM.

## Avaria, perda e substituição

- RN060 - Manutentor pode informar avaria, perda ou necessidade de substituição.
- RN061 - Ocorrência deve estar vinculada ao item da lista individual ou ao tipo de ferramenta na lista do manutentor.
- RN062 - Gestor/PCM deve tratar ocorrência.
- RN063 - Ocorrência resolvida deve registrar responsável e data.
- RN064 - Avaria ou perda pode deixar a lista desatualizada até tratativa.

## PDF

- RN065 - PDF deve conter nome do manutentor.
- RN066 - PDF deve conter cargo.
- RN067 - PDF deve conter código único de ferramentas do manutentor.
- RN068 - PDF deve conter data de emissão.
- RN069 - PDF deve conter prazo de atualização.
- RN070 - PDF deve conter lista de ferramentas com tipo, quantidade, condição e status.
- RN071 - PDF deve deixar claro que o código exibido pertence ao manutentor.

## Auditoria

- RN072 - Operações críticas devem gerar registro de auditoria.
- RN073 - Operações críticas incluem criação/alteração de código do manutentor, entrega, confirmação, recusa, avaria, perda, baixa e alteração de prazo.
- RN074 - Auditoria deve registrar usuário, ação, data e dados relevantes.
