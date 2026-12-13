# 09. Validação acadêmica

**Os seis casos aguardam implementação manual, execução e revisão pela equipe.** Não há testes vazios contabilizados como aprovados. A responsabilidade individual de execução está por definir. A [suíte técnica](evidencias/README.md) é uma referência de regressão independente.

## Preparação comum

Em `backend/tests/Academic`, usar classes `*Test.php` derivadas de `Tests\TestCase` com `RefreshDatabase`. Construir dados sintéticos em cada caso. Usar o ambiente de [testes isolados](08-seguranca.md) e impedir qualquer requisição externa. Cada caso descreve preparação, ação e verificação. Os caminhos relativos começam em `/api/app`.

```powershell
php vendor/bin/phpunit --filter test_phpunit_uses_the_isolated_in_memory_database
php vendor/bin/phpunit --testsuite Academic
php -d memory_limit=512M vendor/bin/phpunit --testsuite Unit,Feature
```

## CT-ACA-001 — Autenticação

RNE-014 · RF-001 · RNF-001

- **Preparar** uma empresa e conta ativa com endereço `operador@example.test`, papel autorizado e hash de senha gerada durante o teste. Começar sem sessão.
- **Agir** com `POST /login`, informando e-mail e senha válida. Consultar `GET /session`, sair por `POST /logout` e tentar novo login com senha incorreta.
- **Verificar** 200, `authenticated=true` e identidade da conta e da empresa corretas no primeiro acesso. Após logout, sessão ausente. Na tentativa inválida, esperar 422 com erro de `email`, usuário visitante e sessão protegida respondendo 401. O [teste técnico de sessão](../backend/tests/Feature/Auth/AppSessionTest.php) especifica o contrato.

## CT-ACA-002 — Isolamento entre empresas

RNE-002 e RNE-014 · RF-002 · RNF-001, RNF-002 e RNF-003

- **Preparar** empresas A e B, clientes, conversas e mensagens diferentes. Autenticar funcionário ativo de A com `whatsapp.view`. Usar um marcador exclusivo no texto de B.
- **Agir** com `GET /conversations/{conversation}`, primeiro com o identificador de A e depois com o de B.
- **Verificar** 200 e `data.id` de A na primeira resposta. Na segunda, 404 sem o marcador, o nome nem o contato de B. Um 403 por falta de permissão impediria avaliar a comparação de empresa em `assertConversationBelongsToCompany`.

## CT-ACA-003 — Registro e cálculo

RNE-003 e RNE-004 · RF-008, RF-011 e RF-012 · RNF-004

- **Preparar** funcionário de A e produto simples de A por 1.500 centavos, ativo e disponível no dia, sem grupos obrigatórios, adicionais, taxa ou ajustes. Fixar a data de disponibilidade.
- **Agir** com `POST /orders/drafts` usando `customer_name_snapshot=Cliente Alfa`, `origin_channel=manual` e `fulfillment_type=pickup`. Guardar `data.id` da resposta 201. Em `POST /orders/{order}/items` enviar `product_id` da fixture e `quantity=2`.
- **Verificar** 200, uma linha com duas unidades, `subtotal_cents` e `total_cents` iguais a 3.000, `amount_paid_cents=0` e `amount_due_cents=3000`. A apresentação converte para reais, portanto `data.total` deve representar 30. Repetir com quantidade zero deve retornar 422 e preservar os valores.

## CT-ACA-004 — Confirmação sem duplicidade

RNE-006, RNE-008 e RNE-015 · RF-014 e RF-015 · RNF-004

- **Preparar** pedido de A de 3.000 centavos em `awaiting_payment`, Pix habilitado e operador ativo. Registrar uma única cobrança Pix por `PaymentWorkflowService::recordPayment` e associar evidência sintética por `attachProof`. Guardar os identificadores. Antes da confirmação o saldo devido continua integral.
- **Agir** duas vezes com `POST /orders/{order}/payments/confirm`, `method=pix` e `amount_cents=3000`.
- **Verificar** 200 e `data.paymentStatus=pago` nas duas respostas. Deve existir apenas o pagamento original, confirmado pelo usuário, com a mesma prova vinculada, total pago de 3.000 e saldo zero. Conferir que nenhum crédito extra foi gerado. O teste sequencial não prova exclusão mútua entre transações simultâneas.

## CT-ACA-005 — Pedido e comanda

RNE-011 · RF-018 · RNF-004

- **Preparar** uma empresa com impressão configurada, funcionário com `printing.view` e dois pedidos elegíveis para prévia. Usar pagadores Alfa e Beta, produtos distintos e observações exclusivas, por exemplo “sem cebola” e “sem molho”.
- **Agir** com `POST /orders/{order}/ticket-preview` para cada identificador. Não acionar o diálogo de impressão.
- **Verificar** 200, `data.order.id` e identificadores de `data.preview.id` distintos entre as respostas. Consultar cada `PrintJob` por esse identificador e conferir `order_id` e `company_id`. O HTML deve conter o pagador, itens, quantidade e instrução correspondentes e excluir os marcadores do outro pedido. A prévia não comprova saída em papel.

## CT-ACA-006 — Falha de IA e intervenção humana

RNE-013 · RF-006, RF-007 e RF-024 · RNF-009

- **Preparar** uma conversa `automatic`, última mensagem `inbound` atual sem evento anterior, operador com `whatsapp.view` e `whatsapp.manage` e versão de automação conhecida. Apenas na aplicação de teste, habilitar a avaliação em memória e `rollout=act_safe` para a empresa conforme `enableActSafe` do [teste de automação](../backend/tests/Feature/Ai/CopilotAutomationServiceTest.php). Manter transporte fake e `allow_auto_send=false`.
- **Simular** em dois turnos independentes. No primeiro, associar ao contrato `ConversationCopilotProviderInterface` um dublê que lance exceção controlada em `analyze`. Usar texto ambíguo sem regra determinística e confirmar que o dublê foi chamado. Observar o tratamento de falha em `ConversationCopilotService`, inclusive `provider_failure` quando o caminho de recuperação semântica for utilizado. Uma clarificação recuperável pode ser a resposta.
- **Provocar revisão** no outro turno, com mensagem atual e análise determinística de intenção `HUMAN_REQUEST`, `requires_human_review=true` e `draft_order.items` vazio. Para a transferência explícita, incluir `metadata.reply_source=explicit_handoff`, `metadata.handoff_reason=operational_exception` e uma resposta `suggested_reply` não vazia. Usar `FakeConversationCopilotProvider` com fixture ou controlar a saída de `ConversationCopilotService::analyze` no limite da política. Exercitar a entrada real `CopilotAutomationService::handle(messageId, expectedAutomationVersion)`. A chamada isolada ao endpoint de análise não exerce a decisão operacional.
- **Verificar** evento com decisão de revisão, `human_review_required=true` e alerta `low_confidence_ai` associado à conversa e à mensagem. Conferir `data.alerts` via `GET /conversations/{conversation}`. Assumir com `POST /conversations/{conversation}/mode`, `mode=manual` e justificativa. Esperar 200 e `data.automationMode=manual` na nova consulta. Não aceitar confirmação financeira nem pedido indevido. Conferir atribuição ao operador, incremento de `automation_version` e resolução do alerta de transferência. Confirmar que o modo manual bloqueia nova atuação automática. Não exigir que qualquer exceção abra alerta imediatamente.

## Registro posterior

Para cada caso, registrar versão, ambiente, responsável, dados sintéticos, resultado observado, divergências e referência da execução. Evitar dados de sessão e conteúdo de conversas reais. Uma suíte sem casos descobertos permanece pendente.
