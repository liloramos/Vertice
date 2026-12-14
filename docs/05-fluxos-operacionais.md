# 05. Fluxos operacionais

O Vértice acompanha o pedido, o pagamento e a impressão em registros próprios. Um pedido pode estar pronto para retirada enquanto o saldo continua pendente. A [galeria de pedidos](assets/capturas/README.md#catálogo-pedido-e-comanda) ilustra essa situação.

## Atendimento e venda

1. O funcionário entra no painel. O servidor identifica a empresa, o perfil e as permissões da conta.
2. No canal integrado, o webhook identifica a conta e registra cliente, conversa e mensagem. A automação depende das configurações da empresa e do modo da conversa. No atendimento presencial, o operador pode iniciar a venda manualmente.
3. No rascunho manual, o operador seleciona a modalidade e informa o cliente pelo cadastro ou pelo nome. Ao incluir um item, o servidor valida a empresa, a disponibilidade do produto, a composição e a quantidade.
4. O serviço calcula o subtotal dos itens e das opções, aplica os ajustes e inclui a taxa de entrega quando cabível. O saldo corresponde ao total menos os recebimentos contabilizados, com limite mínimo de zero.
5. O andamento do pedido segue as transições permitidas. A confirmação da impressão no pedido, o preparo, a retirada pronta, a saída para entrega, o encerramento e o cancelamento bloqueiam a edição comum dos itens. Um bloqueio explícito ou um pagamento confirmado também restringe alterações.
6. Para encerrar uma venda com pendência, o operador confirma a decisão. O saldo permanece em aberto até a regularização financeira.

## Exceções com impacto operacional

| Situação | Tratamento | Registro |
|---|---|---|
| Comprovante recebido | A conferência precede a confirmação do pagamento. A rejeição de uma evidência mantém o registro da cobrança. | `PaymentProof` e `Payment` |
| Repetição da confirmação integral | Em uma cobrança única, o sistema reutiliza o recebimento confirmado. Se houver ambiguidade entre cobranças, o operador precisa conferir o pedido. | Pagamentos e saldo do pedido |
| Falha na impressão | O operador registra a ocorrência e pode solicitar nova via ou justificar a dispensa, conforme suas permissões. | `PrintJob` e `PrintJobEvent` |
| IA sem decisão segura | O atendimento pode solicitar esclarecimentos. Se a análise exigir intervenção, o sistema sinaliza a conversa para que um funcionário a assuma. | `AutomationEvent` e `ConversationAlert` |
| Alteração de endereço | A aplicação verifica o cliente e a empresa, mantém a cópia do endereço no pedido e recalcula a cotação quando aplicável. | `CustomerAddress` e `DeliveryQuote` |

## Modalidades e acompanhamento

Na retirada, a equipe acompanha o pedido até que esteja pronto para coleta. Na entrega, o endereço e a distância orientam o cálculo da taxa. A empresa pode definir um valor por quilômetro com cobrança mínima ou preços por faixa de distância. A taxa entra uma única vez no total, com uma operação específica para ajuste manual.

No balcão, o caixa registra produtos por unidade ou peso e pode concluir a venda em outro momento. A identificação do comprador é opcional. Na conciliação do período, o relatório distingue as vendas registradas dos pagamentos efetivamente confirmados.

## Cenários relacionados

Os [contratos HTTP](07-api.md) descrevem as operações de cada etapa. O [registro de uma venda de R$ 30,00](09-testes.md#ct-aca-003), a [confirmação de Pix de R$ 16,00](09-testes.md#ct-aca-004) e a [prévia de duas comandas](09-testes.md#ct-aca-005) usam pedidos independentes. A [transferência para um gerente](09-testes.md#ct-aca-006) parte de uma conversa sem venda criada.
