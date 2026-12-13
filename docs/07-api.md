# 07. API e contratos de operação

O [inventário de rotas](especificacao/rotas.md) relaciona método, caminho, controlador e middleware da versão examinada. Para reproduzir a consulta, execute `php artisan route:list --json` em `backend`.

## Sessão do painel

O cliente envia `Accept: application/json` e preserva cookies na mesma origem. Antes da autenticação, consulta `GET /api/app/csrf-token` e envia `csrf_token` no cabeçalho `X-CSRF-TOKEN` das escritas. `POST /api/app/login` recebe `email`, `password` e `remember` opcional. O servidor exige conta ativa, regenera a sessão e retorna `authenticated` e `user`. `GET /api/app/session` recupera o usuário. `POST /api/app/logout` invalida a sessão e renova o token.

## Operações selecionadas

Os caminhos desta tabela têm prefixo `/api/app`. As chaves entre chaves indicam identificadores persistidos. Os exemplos omitem credenciais, cookies e tokens.

| Operação | Entrada essencial | Efeito ou saída |
|---|---|---|
| `GET /operational-snapshot` | Sessão | Dados operacionais da empresa para o painel |
| `GET /conversations/{conversation}` | Permissão de leitura | `data` com histórico e alertas. Recurso de outra empresa recebe 404 no controlador |
| `POST /conversations/{conversation}/mode` | `mode` e `reason` opcional | Modo `manual`, `assisted` ou `automatic` |
| `POST /orders/drafts` | Informar `payer_customer_id` válido ou `customer_name_snapshot`. O canal manual e a retirada são os padrões | 201 e pedido em `data` |
| `POST /orders/{order}/items` | `product_id`, `quantity` de 1 a 50 e escolhas do produto | Pedido recalculado. O servidor resolve o preço |
| `POST /orders/{order}/payments/confirm` | `method` e, quando informado, `amount_cents` inteiro positivo | Resumo atualizado. Erros de domínio podem retornar 422 |
| `POST /orders/{order}/ticket-preview` | Pedido da empresa e `printing.view` | `data.order` e `data.preview` com identificador, estado, HTML e URL |
| `POST /orders/{order}/finalize` | `confirm_pending_payment` quando houver saldo | Encerramento condicionado às regras operacionais |
| `GET /financial-overview` | `finance.view` e papel autorizado | Visão financeira |
| `GET /reports/operational` | `reports.view` e papel autorizado | Indicadores do período |

## Outros limites da API

- Em [api.php](../backend/routes/api.php), o webhook admite verificação GET e recebimento POST em `/api/webhooks/whatsapp/meta` e no caminho compatível sem `/meta`. Essas rotas não usam o login de funcionário. A demonstração não registra uma assinatura externa.
- Em [web.php](../backend/routes/web.php), `POST /orders/{order}/print/waive` exige `reason` e `printing.manage`. Falha e reimpressão usam `/print-jobs/{printJob}/failed` e `/print-jobs/{printJob}/reprint`. Essas rotas ficam fora do prefixo do painel e exigem verificação de conta.
- A criação de cobrança e o uso de crédito podem ser examinados nos métodos `recordPayment` e `applyCreditToOrder` de [PaymentWorkflowService](../backend/app/Services/Payments/PaymentWorkflowService.php). A matriz identifica esses pontos sem supor uma rota exclusiva.

A distinção entre 401, 403, 404 e 422 depende da verificação que interrompe a requisição. Para testar isolamento por empresa, conceda a permissão de leitura ao usuário de teste antes de consultar o recurso externo.
