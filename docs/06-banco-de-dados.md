# 06. Banco de dados

O ambiente acadêmico usa o PostgreSQL local `vertice_tcc`. Na [verificação de 12/12/2026](evidencias/historico-2026-12-12.md), a consulta ao esquema público encontrou 66 tabelas e o histórico registrava 81 migrações executadas. O [catálogo físico](especificacao/dados.md) detalha as tabelas e suas chaves estrangeiras. Uma migração pode alterar uma tabela já existente. A fonte do esquema são as [migrações](../backend/database/migrations) e os [modelos](../backend/app/Models).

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

Os campos monetários terminados em `_cents` representam centavos. `OrderWorkflowService::recalculateTotals` soma os totais das linhas, ajustes e taxa de entrega. `PaymentWorkflowService` usa transações e `lockForUpdate` ao confirmar e ao aplicar crédito. A validação de empresa complementa a integridade referencial. Uma chave estrangeira válida por si só não comprova que o registro pertence ao operador.

O [seeder acadêmico](../backend/database/seeders/AcademicDemoSeeder.php) exige ambiente local, confirma a conexão prevista e recusa a sobreposição de dados operacionais. Em uma transação, executa a base, o catálogo estruturado, a configuração administrativa, os horários, as respostas de demonstração e, por último, o [complemento de domingo](../backend/database/seeders/AcademicMenuSeeder.php). A ordem importa porque a carga estruturada chama `RestaurantBaseSeeder` e reinicializa os horários. O slug técnico foi preservado para os relacionamentos dos seeders.

A [suíte acadêmica](09-testes.md) cria os dados de cada cenário em SQLite em memória. Diferenças de concorrência, tipos SQL e bloqueios precisam de avaliação separada em PostgreSQL descartável.
