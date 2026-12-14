# 07. API e contratos de operação

O painel acessa o Laravel por requisições HTTP na mesma origem. O [inventário de rotas](especificacao/rotas.md) relaciona os métodos, os caminhos, os controladores e os mecanismos de autorização. O comando `php artisan route:list --json` em `backend` gera a lista de rotas.

## Sessão do painel

O cliente envia `Accept: application/json` e preserva cookies na mesma origem. Antes da autenticação, consulta `GET /api/app/csrf-token` e envia `csrf_token` no cabeçalho `X-CSRF-TOKEN` das escritas. `POST /api/app/login` recebe `email`, `password` e `remember` opcional. O servidor exige conta ativa, regenera a sessão e retorna `authenticated` e `user`. `GET /api/app/session` recupera o usuário. `POST /api/app/logout` invalida a sessão e renova o token.

## Operações selecionadas

Os caminhos desta tabela têm prefixo `/api/app`. Os parâmetros entre chaves representam identificadores persistidos. Os exemplos omitem credenciais, cookies e tokens.

| Operação | Entrada essencial | Efeito ou saída |
|---|---|---|
| `GET /operational-snapshot` | Sessão | Dados operacionais da empresa para o painel |
| `GET /menu/day` | Sessão e contexto da empresa | Cardápio estruturado usado na seleção de produtos do dia |
| `GET /conversations/{conversation}` | Permissão de leitura | `data` com histórico e alertas. Recurso de outra empresa recebe 404 no controlador |
| `POST /conversations/{conversation}/mode` | `mode` e `reason` opcional | Modo `manual`, `assisted` ou `automatic` |
| `POST /orders/drafts` | Informar `payer_customer_id` válido ou `customer_name_snapshot`. O canal manual e a retirada são os padrões | 201 e pedido em `data` |
| `POST /orders/{order}/items` | `product_id`, `quantity` de 1 a 50 e escolhas do produto | Pedido recalculado. O servidor resolve o preço |
| `POST /orders/{order}/payments/confirm` | `method` e, quando informado, `amount_cents` inteiro positivo | Resumo atualizado. Erros de domínio podem retornar 422 |
| `POST /orders/{order}/ticket-preview` | Pedido da empresa e `printing.view` | `data.order` e `data.preview` com identificador, estado, HTML e URL |
| `POST /orders/{order}/finalize` | `confirm_pending_payment` quando houver saldo | Encerramento condicionado às regras operacionais |
| `GET /financial-overview` | `finance.view` e papel autorizado | Visão financeira |
| `GET /reports/operational` | `reports.view` e papel autorizado | Indicadores do período |

## Prévia HTML da comanda

O [CT-ACA-005](09-testes.md#ct-aca-005) usa [`GET /orders/{order}/ticket/preview`](../backend/routes/web.php#L383), fora do prefixo `/api/app`. A rota exige sessão, conta ativa, verificação, acesso à empresa e `printing.view`. O [controlador](../backend/app/Http/Controllers/Printing/OrderTicketPreviewController.php) entrega HTML. A geração registra a prévia e mantém a impressão em aberto. A operação POST da tabela devolve JSON e segue outro contrato.

## Outros limites da API

- Em [api.php](../backend/routes/api.php), o webhook admite verificação GET e recebimento POST em `/api/webhooks/whatsapp/meta` e no caminho compatível sem `/meta`. Essas rotas não usam o login de funcionário. A demonstração não registra uma assinatura externa.
- Em [web.php](../backend/routes/web.php), `POST /orders/{order}/print/waive` exige `reason` e `printing.manage`. Falha e reimpressão usam `/print-jobs/{printJob}/failed` e `/print-jobs/{printJob}/reprint`. Essas rotas ficam fora do prefixo do painel e exigem verificação de conta.
- O [PaymentWorkflowService](../backend/app/Services/Payments/PaymentWorkflowService.php) registra cobranças com `recordPayment` e aplica o crédito do cliente à venda com `applyCreditToOrder`.

O servidor diferencia ausência de sessão (401), falta de autorização (403), recurso indisponível no contexto consultado (404) e dados inválidos (422). No [teste de isolamento](09-testes.md#ct-aca-002), o gerente possui a permissão de leitura. A resposta 404 ocorre ao consultar o identificador de uma conversa de outra empresa.
