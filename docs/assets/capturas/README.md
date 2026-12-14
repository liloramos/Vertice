# Galeria do painel

As 16 telas ilustram operações do Vértice com contas e clientes de demonstração. Selecione uma captura para ampliar. Cada seção apresenta exemplos de momentos diferentes da operação.

No atendimento, a mudança de modo mostra como o operador controla a automação. No financeiro, os valores pertencem aos pedidos de demonstração. O [teste de idempotência](../../09-testes.md#ct-aca-004) usa um pedido independente com Pix de R$ 16,00.

## Acesso e operação

| Tela | O que observar |
|---|---|
| [![Acesso ao Vértice](login.png)](login.png) | **Acesso ao Vértice** — Conta de demonstração e senha em branco. |
| [![Painel inicial](dashboard.png)](dashboard.png) | **Painel inicial** — Uma conversa recente, sem vendas no período exibido. |
| [![Usuários e permissões](usuarios.png)](usuarios.png) | **Usuários e permissões** — Contas de teste, perfis e estado de acesso. |
| [![Ficha de cliente](clientes.png)](clientes.png) | **Ficha de cliente** — Cliente de exemplo sem telefone e sem saldo de crédito. |

## Atendimento e CRM

| Tela | O que observar |
|---|---|
| [![Histórico da conversa](conversas.png)](conversas.png) | **Histórico da conversa** — Mensagem recebida e atendimento com IA assistida. |
| [![Retorno ao modo automático](confirmar-automatico.png)](confirmar-automatico.png) | **Retorno ao modo automático** — O navegador solicita a confirmação do operador. |
| [![Conversa acompanhada](modo-automatico.png)](modo-automatico.png) | **Conversa acompanhada** — O painel indica o modo automático e orienta sobre a intervenção manual. |

## Catálogo, pedido e comanda

| Tela | O que observar |
|---|---|
| [![Cadastro de produto](novo-produto.png)](novo-produto.png) | **Cadastro de produto** — Campos de preço e categoria, ativação e disponibilidade padrão. |
| [![Abertura do pedido](novo-pedido.png)](novo-pedido.png) | **Abertura do pedido** — Seleção do cliente, modalidade de retirada, responsável e observação. |
| [![Prévia HTML](previa-comanda.png)](previa-comanda.png) | **Prévia HTML** — Pedido de teste com componentes e adicional. A prévia mostra R$ 16,00 em itens e R$ 7,00 em adicionais. |
| [![Pedido em preparo](em-preparo.png)](em-preparo.png) | **Pedido em preparo** — Item selecionado e situação financeira pendente. |
| [![Pedido pronto](pronto.png)](pronto.png) | **Pedido pronto** — O estado operacional avançou e o pagamento segue pendente. |

## Caixa e conferência financeira

| Tela | O que observar |
|---|---|
| [![Venda de balcão](caixa.png)](caixa.png) | **Venda de balcão** — Seleção por unidade ou peso, carrinho vazio e comprador opcional. |
| [![Fila de pagamentos](pagamentos-pendentes.png)](pagamentos-pendentes.png) | **Fila de pagamentos** — Exemplo de pendência de R$ 8,01 aguardando conferência humana. |
| [![Detalhe financeiro](pagamento-confirmado.png)](pagamento-confirmado.png) | **Detalhe financeiro** — O valor confirmado de R$ 8,01 corresponde à taxa de entrega, com itens zerados. |
| [![Financeiro do período](financeiro.png)](financeiro.png) | **Financeiro do período** — Filtros de consulta e recebimento demonstrativo de R$ 16,01. |
