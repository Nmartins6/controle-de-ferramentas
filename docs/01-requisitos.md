# 01 - Requisitos

## Regra de contexto essencial

O código físico das ferramentas pertence ao manutentor, não à ferramenta individual.

Exemplo:

```txt
Manutentor: Nicolas
Código único de ferramentas: 18D
Caixa de ferramentas: 18D
Carrinho de ferramentas: 18D
Alicate: 18D
Chave: 18D
```

Isso significa que o sistema deve controlar quais **tipos de ferramentas** estão na lista de cada manutentor, sempre vinculados ao código único dele.

## Requisitos funcionais

### Autenticação e usuários

- RF001 - O sistema deve permitir login.
- RF002 - O sistema deve permitir recuperação de senha.
- RF003 - O sistema deve possuir perfis de acesso.
- RF004 - O administrador deve poder criar gestores.
- RF005 - O gestor deve poder criar usuários manutentores.
- RF006 - O gestor deve poder criar usuários PCM.
- RF007 - O sistema deve permitir ativar e desativar usuários.

### Cargos e colaboradores

- RF008 - O gestor deve poder cadastrar cargos.
- RF009 - O gestor deve poder editar cargos.
- RF010 - O gestor deve poder cadastrar manutentores.
- RF011 - O manutentor deve possuir um código único de identificação de ferramentas.
- RF012 - O código único do manutentor deve ser criado pelo gestor no cadastro do técnico.
- RF013 - O código único do manutentor não pode se repetir entre colaboradores ativos ou inativos, salvo regra futura de reuso controlado.
- RF014 - O manutentor deve estar vinculado a um cargo.
- RF015 - O gestor deve poder visualizar todos os manutentores.
- RF016 - O manutentor deve visualizar apenas seus próprios dados operacionais.

### Tipos de ferramentas

- RF017 - O gestor deve poder cadastrar tipos de ferramentas.
- RF018 - Cada tipo de ferramenta deve possuir nome.
- RF019 - Cada tipo de ferramenta pode possuir categoria.
- RF020 - Cada tipo de ferramenta pode possuir descrição.
- RF021 - Cada tipo de ferramenta pode possuir link de compra.
- RF022 - Cada tipo de ferramenta pode possuir observações de segurança de alimentos.
- RF023 - O sistema não deve exigir código único por ferramenta física individual.

### Lista padrão por cargo

- RF024 - O gestor deve poder criar uma lista padrão por cargo.
- RF025 - A lista padrão deve conter tipos de ferramentas e quantidades esperadas.
- RF026 - O sistema deve indicar diferença entre lista padrão e lista real do manutentor.
- RF027 - O gestor deve poder editar a lista padrão.
- RF028 - O sistema deve preservar histórico mínimo de alterações importantes.

### Lista individual de ferramentas

- RF029 - Cada manutentor deve possuir uma lista individual de ferramentas.
- RF030 - A lista individual deve mostrar os tipos de ferramentas sob responsabilidade do manutentor.
- RF031 - A lista individual deve exibir o código único do manutentor em destaque.
- RF032 - Cada item da lista deve indicar quantidade, condição e status.
- RF033 - A lista deve possuir status.
- RF034 - A lista pode ter prazo de atualização.
- RF035 - O gestor deve poder definir prazo de atualização.
- RF036 - O sistema deve indicar listas vencidas.
- RF037 - O sistema deve indicar listas desatualizadas.
- RF038 - O manutentor deve poder solicitar atualização da própria lista.
- RF039 - O gestor deve poder aprovar atualização da lista.
- RF040 - O sistema deve gerar a lista individual em PDF.

### Requisição de ferramentas

- RF041 - O manutentor deve poder requisitar ferramenta.
- RF042 - A requisição deve permitir selecionar tipo de ferramenta.
- RF043 - A requisição deve permitir informar quantidade.
- RF044 - A requisição deve permitir descrever motivo.
- RF045 - A requisição deve possuir status.
- RF046 - O gestor/PCM deve poder aprovar ou recusar requisição.
- RF047 - O sistema deve registrar data, usuário e justificativa da decisão.
- RF048 - O sistema deve permitir transformar requisição aprovada em entrega.

### Entrega e confirmação de recebimento

- RF049 - O gestor/PCM deve poder registrar entrega de ferramenta.
- RF050 - A entrega deve vincular tipo de ferramenta, quantidade e manutentor destinatário.
- RF051 - A entrega deve herdar o código único de ferramentas do manutentor destinatário.
- RF052 - A entrega deve ficar pendente até o manutentor confirmar recebimento.
- RF053 - O manutentor deve poder aceitar recebimento.
- RF054 - O manutentor deve poder recusar recebimento com justificativa.
- RF055 - Após confirmação, os itens entregues devem entrar ou atualizar a lista individual do manutentor.
- RF056 - A confirmação deve registrar data, usuário e texto de responsabilidade.
- RF057 - O sistema deve impedir confirmação por usuário diferente do manutentor destinatário.

### Avaria, perda e substituição

- RF058 - O manutentor deve poder informar avaria de ferramenta.
- RF059 - O manutentor deve poder informar perda/extravio.
- RF060 - O manutentor deve poder solicitar substituição.
- RF061 - O gestor/PCM deve poder acompanhar ocorrências.
- RF062 - O gestor deve poder resolver ou rejeitar uma ocorrência com observação.

### PDF

- RF063 - O sistema deve gerar PDF da lista individual.
- RF064 - O PDF deve conter nome do manutentor.
- RF065 - O PDF deve conter cargo.
- RF066 - O PDF deve conter código único de ferramentas do manutentor.
- RF067 - O PDF deve conter data de emissão.
- RF068 - O PDF deve conter prazo de atualização, quando existir.
- RF069 - O PDF deve conter tipos de ferramentas, quantidade, condição e status.
- RF070 - O PDF deve conter área de assinatura/conferência, se necessário.

### Dashboard e relatórios

- RF071 - O gestor deve visualizar listas vencidas.
- RF072 - O gestor deve visualizar listas desatualizadas.
- RF073 - O gestor deve visualizar manutentores sem lista.
- RF074 - O gestor deve visualizar requisições pendentes.
- RF075 - O gestor deve visualizar entregas pendentes de confirmação.
- RF076 - O gestor deve visualizar ferramentas avariadas ou perdidas.
- RF077 - O gestor deve visualizar sugestão de compras com base em pendências e listas padrão.

## Requisitos não funcionais

- RNF001 - O sistema deve ser responsivo.
- RNF002 - O sistema deve rodar localmente com Docker.
- RNF003 - O sistema deve possuir testes automatizados.
- RNF004 - O sistema deve proteger rotas por login.
- RNF005 - O sistema deve aplicar permissões no backend.
- RNF006 - O sistema deve registrar auditoria em operações críticas.
- RNF007 - O sistema deve evitar exclusão física em registros com histórico.
- RNF008 - O sistema deve priorizar clareza e manutenção.
- RNF009 - O sistema deve permitir evolução futura sem microserviços no MVP.

## Requisitos futuros

- RFUT001 - Leitura de QR Code ou código de barras.
- RFUT002 - Assinatura digital avançada.
- RFUT003 - Notificações por e-mail ou WhatsApp.
- RFUT004 - Integração com compras.
- RFUT005 - Histórico avançado de transferência de responsabilidade.
- RFUT006 - Controle por patrimônio individual, caso a empresa passe a usar códigos únicos por ferramenta física no futuro.
