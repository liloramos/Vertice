# 06. Banco de dados

O Vértice utiliza PostgreSQL e organiza os dados operacionais por empresa. O esquema de demonstração `vertice_tcc` reúne 66 tabelas, 909 colunas e 160 chaves estrangeiras. As 81 migrações aplicadas até [12/12/2026](evidencias/historico-2026-12-12.md) incluem a criação e a evolução das tabelas.

As [migrações](../backend/database/migrations) definem a estrutura física. Os [modelos Eloquent](../backend/app/Models) representam as entidades e seus relacionamentos na aplicação. O [catálogo físico](especificacao/dados.md) detalha as referências entre tabelas.

| Domínio | Relações e dados relevantes |
|---|---|
| Empresa | `Company` agrupa usuários, configurações, horários e perfis. Um usuário pode ter `company_id` nulo, como o superadministrador da demonstração. Papéis e permissões são entidades separadas. |
| CRM | Um cliente pode ter vários endereços e conversas. `Conversation` referencia empresa e cliente. `Message` referencia a conversa. Alertas, mídias e eventos registram ocorrências relacionadas. |
| Catálogo | Categorias agrupam produtos. Grupos de opções relacionam produtos a componentes ou outros produtos. O cardápio semanal, as exceções do dia e as disponibilidades condicionam a oferta. |
| Pedido | `orders.company_id` é obrigatório. `payer_customer_id` e `conversation_id` admitem nulo. Um pedido pode ter vários `OrderItem`, cada um com opções, quantidade e valores da venda. `OrderStatusHistory` registra transições. |
| Financeiro | Um pedido admite vários pagamentos. Evidências pertencem a uma cobrança. `CustomerCreditMovement` explica variações no saldo de crédito. |
| Produção | Cada `PrintJob` representa uma via, com HTML, pedido, estado e número de cópia. `PrintJobEvent` registra ocorrências. Uma nova via pode apontar para a anterior. |
| Entrega | `CustomerAddress` é o cadastro editável. O pedido preserva uma cópia dos dados da entrega. `DeliverySetting` define a política e `DeliveryQuote` registra a cotação. |
| Automação | `AiAutomationSetting` guarda a configuração por empresa e provedor. `AutomationEvent` registra a decisão. `ConversationAlert` representa a pendência operacional. |

O [MER, o DER revisado e os recortes por domínio](diagramas/banco-de-dados/README.md) complementam o inventário com um dicionário de 909 colunas e 160 referências físicas.

## Integridade

Os campos monetários terminados em `_cents` representam centavos. `OrderWorkflowService::recalculateTotals` soma os totais das linhas, ajustes e taxa de entrega. `PaymentWorkflowService` usa transações e `lockForUpdate` ao confirmar e ao aplicar crédito. As chaves estrangeiras garantem a existência dos registros vinculados. A aplicação também verifica se os recursos pertencem à empresa do operador.

O [seeder acadêmico](../backend/database/seeders/AcademicDemoSeeder.php) exige ambiente local, confirma a conexão prevista e recusa a sobreposição de dados operacionais. Em uma transação, executa a base, o catálogo estruturado, a configuração administrativa, os horários, as respostas de demonstração e, por último, o [complemento de domingo](../backend/database/seeders/AcademicMenuSeeder.php). A ordem importa porque a carga estruturada chama `RestaurantBaseSeeder` e reinicializa os horários. As cargas utilizam o mesmo identificador textual da empresa para associar os registros.

A [suíte acadêmica](09-testes.md) cria os dados de cada cenário em SQLite em memória. Diferenças de concorrência, tipos SQL e bloqueios precisam de avaliação separada em PostgreSQL descartável.
