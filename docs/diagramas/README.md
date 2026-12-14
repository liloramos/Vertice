# Diagramas acadêmicos do Vértice

O [conjunto acadêmico em Draw.io](Vertice_Diagramas_Academicos.drawio) reúne 23 pranchas. O [DER físico revisado](banco-de-dados/DER_Fisico_Vertice_Revisado.drawio) acrescenta a vista integral e 11 recortes. A seleção usa exclusivamente o pacote revisado fornecido pela equipe.

Escolha uma categoria para abrir o SVG ampliável, a imagem PNG quando disponível e os arquivos de edição. As classes e os fluxogramas têm fontes DOT para Graphviz. Os processos têm fontes BPMN. A modelagem descreve a solução e deve ser lida junto à [matriz](../10-rastreabilidade.md) e às [evidências de execução](../evidencias/README.md).

## Organização das figuras

- [Arquitetura](arquitetura/README.md)
- [Banco de dados](banco-de-dados/README.md)
- [Casos de uso](casos-de-uso/README.md)
- [Classes](classes/README.md)
- [BPMN](bpmn/README.md)
- [Fluxogramas](fluxogramas/README.md)

O material de origem referencia a especificação, a matriz e serviços da revisão `a817d8d`. Confira as [decisões da versão acadêmica](../02-arquitetura.md) ao interpretar integrações ou dados de demonstração. Para o documento institucional, mantenha legendas externas conforme o modelo da instituição.

## Fronteiras, atores e casos de uso

| Participante ou sistema | Interações a representar |
|---|---|
| Cliente | Enviar mensagem, escolher itens, informar entrega, anexar evidência e pedir atendimento humano. |
| Atendente | Autenticar, localizar cliente, assumir conversa, registrar ou alterar pedido, conferir pendências e solicitar comanda conforme permissão. |
| Gerência | Administrar usuários, catálogo, componentes, preços, horários, impressão e entrega. Consultar caixa e relatórios e revisar pagamentos. |
| Superadministrador | Acessar funções de gestão conforme permissões. Somente o superadministrador global sem vínculo pode escolher a empresa operacional. O vinculado permanece em sua empresa. |
| Serviços externos | WhatsApp, provedor de interpretação, geocodificação e rotas. Tratar implementações simuladas como alternativas técnicas do mesmo contrato. |
| Navegador e operador de impressão | Exibir a via, abrir o diálogo, comunicar falha ou confirmar. Não inferir sucesso físico pela abertura da prévia. |

A cozinha e o caixa podem ser representados como responsabilidades de processo. Os perfis persistidos em [Role](../../backend/app/Models/Role.php) são `super_admin`, `admin_gerente` e `atendente`.

## Processos, decisões e eventos

| Processo | Entrada e participantes | Decisões, exceções e término |
|---|---|---|
| Autenticação | Funcionário, navegador, sessão e empresa | Credencial válida, usuário ativo, vínculo e autorização. Distinguir acesso negado de recurso alheio. |
| Atendimento | Conta, webhook, `ProcessWhatsAppWebhookEvent`, cliente e conversa | Mensagem atual ou repetida, modo manual ou automático, versão ainda válida, política habilitada, esclarecimento ou revisão. |
| Automação | `ProcessCopilotAutomation`, `ConversationCopilotService`, `CopilotAutomationAuthorityPolicy` e `CopilotAutomationService` | Registrar decisão, limitar ações, sinalizar exceção e permitir retomada humana. Mudar o modo incrementa a versão e invalida trabalho antigo. |
| Montagem | Atendente, produto, componentes, pedido | Modalidade, quantidade, composição, disponibilidade e ajustes. Tratar rejeição e nova escolha. |
| Financeiro | Cobrança, comprovante, operador e histórico | Conferir evidência, rejeitar, confirmar, tratar repetição ou anular. Distinguir saldo pendente, crédito e recebimento. |
| Comanda | Pedido, modelo, via, navegador e operador | Prévia, impressão, falha, nova via ou dispensa justificada. Preparo corre em dimensão própria. |
| Entrega e retirada | Cliente, endereço, cotação, operador | Verificar vínculo e modalidade. Calcular por quilômetro ou faixa. Conferir taxa, saída, entrega ou retirada. Tratar encerramento com saldo. |
| Balcão | Operador de caixa, catálogo e pedido | Permitir comprador não identificado, quantidade ou peso, rascunho elegível, finalização e consulta no período. |

## Classes e cardinalidades a representar

- `Company` possui muitos clientes, produtos e pedidos. `Customer` admite vários `CustomerAddress` e `Conversation`. `Conversation` admite diversas mensagens e alertas. A referência de pedido ativo tem função diferente do histórico de pedidos da conversa.
- `Order` tem uma empresa, zero ou um pagador e zero ou uma conversa. Pode começar sem itens. `OrderItem` registra produto, preço e escolhas, com zero ou muitas opções. Distinguir preço no catálogo e preço registrado na venda.
- `Order` admite vários `Payment` e `PrintJob`. `PaymentProof` referencia a cobrança. `PrintJobEvent` referencia a via. Representar a cópia anterior em uma reimpressão e a associação dos movimentos de crédito com o cliente.
- Relacionar os serviços aos modelos no diagrama de classes. Reservar ao modelo de dados as chaves, nulabilidade e restrições das [migrações](../../backend/database/migrations). O [inventário de dados](../06-banco-de-dados.md) delimita as entidades.

## Dimensões de estado

| Objeto | Estados de referência |
|---|---|
| Conversa | `manual`, `assisted`, `automatic`. Revisão humana e atribuição são campos adicionais. |
| Pedido | `draft`, `confirmed`, `awaiting_payment`, `ready_to_print`, `in_preparation`, `ready_for_pickup`, `out_for_delivery`, `finished` e `cancelled`, entre outros. Conferir `validTransitions` e `transitionOperationallyByHuman`. |
| Pagamento | `pending`, `awaiting_proof`, `proof_received`, `confirmed`, `rejected`, `cancelled`. |
| Impressão | `pending`, `previewed`, `queued`, `printing`, `printed`, `failed`, `reprint_requested`, `printer_unavailable`, `manual_confirmed` e `waived` no pedido. |
| Entrega | `address_pending`, `quoted`, `out_for_delivery` e `delivered`. |

A listagem não implica transições diretas entre todos os estados. Antes de desenhar, validar guardas, responsabilidades, cardinalidades opcionais e exceções com a [matriz](../10-rastreabilidade.md) e os modelos do professor.
