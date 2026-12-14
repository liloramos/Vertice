# 09. Testes acadêmicos

A suíte `Academic` reúne seis testes de integração do backend. Cada cenário verifica uma decisão do fluxo de venda ou atendimento e seus efeitos na sessão ou no banco de dados. A [matriz](10-rastreabilidade.md) identifica as regras e os requisitos relacionados.

Após a integração pelo [PR #1](https://github.com/liloramos/Vertice/pull/1), a [execução na main](https://github.com/liloramos/Vertice/actions/runs/49259768090) concluiu os seis testes com 78 asserções, sem erros, falhas ou casos ignorados. O PHPUnit 12.5.28 registrou 0,868 s e 69 MB em PHP 8.4.28 com SQLite em memória. O workflow completo levou 23 s.

| Caso | Arquivo | Verificação central | Asserções |
|---|---|---|---:|
| [CT-ACA-001](#ct-aca-001) | [AuthenticationTest.php](../backend/tests/Academic/AuthenticationTest.php) | Sessão e senha inválida | 20 |
| [CT-ACA-002](#ct-aca-002) | [CompanyIsolationTest.php](../backend/tests/Academic/CompanyIsolationTest.php) | Consulta entre empresas | 5 |
| [CT-ACA-003](#ct-aca-003) | [OrderRegistrationTest.php](../backend/tests/Academic/OrderRegistrationTest.php) | Pedido e total | 10 |
| [CT-ACA-004](#ct-aca-004) | [PaymentIdempotencyTest.php](../backend/tests/Academic/PaymentIdempotencyTest.php) | Repetição da confirmação de Pix | 10 |
| [CT-ACA-005](#ct-aca-005) | [OrderTicketTest.php](../backend/tests/Academic/OrderTicketTest.php) | Separação das comandas | 19 |
| [CT-ACA-006](#ct-aca-006) | [AiHumanHandoffTest.php](../backend/tests/Academic/AiHumanHandoffTest.php) | Alerta e intervenção humana | 14 |
| **Total** | | **6 aprovados** | **78** |

As [figuras explicativas](evidencias/testes/figuras/README.md) apresentam as etapas dos cenários e a metodologia de automação. Os [relatórios locais e remotos](evidencias/testes/README.md) permitem comparar os resultados por commit.

## Reprodução

Siga a [preparação do backend](../README.md#execução-local-da-suíte-acadêmica). Em `backend`, o primeiro comando executa o conjunto e o segundo seleciona uma classe.

```powershell
php vendor/bin/phpunit --testsuite Academic --testdox --fail-on-empty-test-suite --fail-on-skipped --fail-on-incomplete --fail-on-risky
php vendor/bin/phpunit --testsuite Academic --filter PaymentIdempotencyTest
```

O [PHPUnit](../backend/phpunit.xml) força SQLite em memória. As classes usam `RefreshDatabase` e carregam os papéis e as permissões de teste. A [classe base](../backend/tests/TestCase.php) aplica a proteção de banco e bloqueia requisições HTTP externas sem simulação pelo cliente Laravel. As chamadas ao aplicativo passam pelo ambiente de teste do framework. Cada cenário cria seus próprios dados e pode ser executado sem a carga de demonstração.

## Cenários executados

### CT-ACA-001

**Autenticação e encerramento de sessão** · RF-001 e RNF-001.

O cenário cria uma conta de atendente vinculada a uma empresa, com e-mail fictício e senha gerada no teste. A chamada `POST /api/app/login` retorna 200 e identifica o usuário e a empresa. `GET /api/app/session` confirma a sessão. `POST /api/app/logout` retorna 200 e deixa o cliente sem autenticação. Nova tentativa de login com senha errada retorna 422 com erro em `email`. A consulta final de sessão retorna 401 e `authenticated=false`.

### CT-ACA-002

**Isolamento entre empresas** · RNE-002, RF-002, RNF-001, RNF-002 e RNF-003.

Um gerente da empresa A consulta duas conversas manuais associadas a clientes distintos, uma por empresa. `GET /api/app/conversations/{conversation}` retorna 200 e o identificador esperado para A. Para B, retorna 404 sem `data`. A conversa de B continua no banco. O recorte verifica acesso por identificador a conversas. Não percorre todos os papéis ou recursos.

### CT-ACA-003

**Pedido manual para retirada** · RNE-003, RNE-004, RF-008, RF-011, RF-012 e RNF-004.

O atendente usa um cliente cadastrado e um produto simples de R$ 15,00 em categoria ativa, com oferta semanal em todos os dias. `POST /api/app/orders/drafts` informa `payer_customer_id`, origem `manual` e modalidade `pickup`. A resposta 201 identifica o rascunho. `POST /api/app/orders/{order}/items` recebe o produto, quantidade 2 e a observação “Separar as refeições.” e retorna 200.

O teste confere empresa e pagador, um pedido, uma linha com duas unidades, preço unitário de 1.500 centavos, subtotal, total e saldo de 3.000 centavos e pagamento zero. Quantidade inválida, adicionais e frete ficam fora deste caso.

### CT-ACA-004

**Confirmação idempotente de pagamento** · RNE-006, RNE-015, RF-014, RF-015 e RNF-004.

O gerente prepara um pedido com um item de R$ 16,00 usando `OrderWorkflowService`. `PaymentWorkflowService::recordPayment` registra um Pix pendente de 1.600 centavos. O valor pago ainda é zero. Duas chamadas consecutivas a `POST /api/app/orders/{order}/payments/confirm` enviam `method=pix` e `amount_cents=1600`. Ambas retornam 200 e `data.paymentStatus=pago`.

Permanece um único pagamento, com o identificador original, confirmado pelo operador. O pedido fica com R$ 16,00 pagos e saldo zero. O cenário utiliza um valor positivo e duas requisições sequenciais. A validação de valores inválidos, o envio de comprovantes, a integração bancária e as requisições concorrentes ficam fora desse teste.

### CT-ACA-005

**Prévia da comanda** · RNE-011, RF-018 e RNF-004.

O atendente prepara dois pedidos de retirada. Cada prévia deve conter apenas os dados do pedido correspondente.

| Cliente | Item | Valor | Observação |
|---|---|---:|---|
| Cliente Ana | Refeição A | R$ 15,00 | Sem cebola. |
| Cliente Bruno | Refeição B | R$ 20,00 | Sem tomate. |

Para cada pedido, `GET /orders/{order}/ticket/preview` retorna 200. O HTML deve conter os dados correspondentes e excluir os do outro pedido.

O teste confere dois registros em `print_jobs`, associados à empresa, ao respectivo pedido e ao solicitante, em estado `previewed`. As datas de impressão das vias e dos pedidos permanecem nulas. Esta rota web é diferente da operação JSON do painel. A impressão física exige avaliação separada.

### CT-ACA-006

**Transferência para atendimento humano** · RNE-013, RF-006, RF-007, RF-024 e RNF-009.

Uma conversa automática na versão zero recebe uma mensagem sintética. O cenário habilita a política `act_safe` em ambiente isolado. Mockery substitui uma chamada a `ConversationCopilotService::analyze` por uma análise com intenção `UNKNOWN`, confiança zero, revisão obrigatória, resposta e itens vazios e indicação de indisponibilidade do provedor.

O serviço real `CopilotAutomationService::handle` processa a análise. O teste verifica a decisão de revisão, a exigência de confirmação, a sinalização na conversa e o alerta aberto `low_confidence_ai`. Nenhum pedido, pagamento ou mensagem de saída é criado. O gerente assume com `POST /api/app/conversations/{conversation}/mode`, modo `manual` e justificativa. A resposta é 200. O teste confere a atribuição ao operador, a tomada de controle, a versão 1 e a resolução do alerta.

O retorno simulado indica `PROVIDER_UNAVAILABLE` e `provider_failure`. O caso exercita decisão e transferência reais sem provocar uma falha de rede, medir a qualidade de um modelo externo ou enviar um turno posterior.

## Alcance

Os vínculos indicam aspectos observados em cada requisito. Por exemplo, RNF-004 aparece em verificações de persistência e consistência após operações bem-sucedidas. Recuperação de falhas e concorrência no PostgreSQL exigem outros experimentos. As 78 asserções não medem cobertura do código, usabilidade ou desempenho. Os resultados das suítes técnicas `Unit` e `Feature` têm [registro separado](evidencias/README.md).
