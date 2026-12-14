# 05. Fluxos operacionais

## Atendimento e venda

1. O funcionário autentica-se. O servidor consulta a conta ativa e fornece empresa, papéis e permissões. O painel consulta a visão operacional dessa empresa.
2. No canal integrado, o webhook identifica a conta e o fluxo registra cliente, conversa e mensagem. O operador também pode iniciar uma venda manual. A entrada automatizada depende da configuração da empresa e da conversa.
3. No pedido, selecione a modalidade e o pagador quando aplicável. No rascunho manual, identifique o cliente pelo cadastro ou pelo nome informado no pedido. O servidor verifica o vínculo do produto, a composição e a quantidade. A disponibilidade do dia pode restringir as escolhas.
4. O serviço soma os valores dos itens, incluindo suas opções, e incorpora ajustes e taxa. O saldo é o maior valor entre zero e o total menos os recebimentos contabilizados.
5. A mudança de estado depende das transições permitidas. Impressão confirmada no estado do pedido, preparo, retirada pronta, saída para entrega, encerramento e cancelamento integram a lista de estados bloqueados. O campo de bloqueio de edição e a existência de pagamento confirmado também restringem a alteração dos itens. Encerrar com pendência requer decisão explícita e mantém o saldo devido.

## Exceções com impacto operacional

| Situação | Tratamento esperado | Registro a consultar |
|---|---|---|
| Comprovante recebido | Conferir a cobrança antes de confirmar. Rejeitar uma evidência não equivale a apagar a cobrança. | `PaymentProof` e `Payment` |
| Repetição integral da confirmação | Reutilizar o recebimento já confirmado no cenário de cobrança única. Cobranças ambíguas exigem revisão. | Pagamentos do pedido e saldo |
| Falha na impressão | Registrar a ocorrência, solicitar nova via ou justificar dispensa com autorização. O preparo tem transições próprias. | `PrintJob` e `PrintJobEvent` |
| IA sem decisão segura | Verificar a sinalização, assumir a conversa e responder manualmente. Uma pergunta incompleta pode pedir esclarecimento sem transferir o atendimento. | `AutomationEvent` e `ConversationAlert` |
| Alteração de endereço | Verificar cliente e empresa, conferir a cópia do endereço do pedido e recalcular a cotação quando aplicável. | `CustomerAddress` e `DeliveryQuote` |

## Modalidades e acompanhamento

Na retirada, acompanhe a disponibilidade para coleta. Na entrega, valide o endereço e a distância antes de aceitar a taxa. O serviço de preços admite valor por quilômetro com mínimo ou faixas de distância. A taxa entra uma vez no total. A substituição manual tem rota própria.

No balcão, consulte produtos elegíveis por unidade ou peso. É possível trabalhar com rascunho e finalizar posteriormente. Uma venda sem identificação dispensa o endereço de entrega. Para conciliar o período, compare pedidos com recebimentos confirmados no financeiro e com os indicadores do relatório, preservando a distinção entre venda e pagamento.

As [rotas](07-api.md) permitem conferir cada etapa. Para conferir a persistência, siga o [registro de uma venda de R$ 30,00](09-testes.md#ct-aca-003). A [confirmação de Pix de R$ 16,00](09-testes.md#ct-aca-004) e a [prévia de duas comandas](09-testes.md#ct-aca-005) usam pedidos independentes. A [transferência para um gerente](09-testes.md#ct-aca-006) parte de uma conversa sem venda criada.
