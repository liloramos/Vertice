# Modelagem do Vértice

Os diagramas mostram como os funcionários, os serviços e os dados participam de uma venda. O [conjunto acadêmico em Draw.io](Vertice_Diagramas_Academicos.drawio) reúne 23 pranchas. O [DER físico em Draw.io](banco-de-dados/DER_Fisico_Vertice_Revisado.drawio) contém a vista integral do banco e 11 recortes por domínio.

| Modelo | Pergunta de projeto |
|---|---|
| [Arquitetura](arquitetura/README.md) | Como o painel se comunica com o Laravel, o banco e os provedores externos? |
| [Banco de dados](banco-de-dados/README.md) | Como a empresa, o cliente e o pedido se relacionam com os demais registros? |
| [Casos de uso](casos-de-uso/README.md) | Quais operações estão disponíveis para cada participante? |
| [Classes](classes/README.md) | Como os modelos e serviços distribuem as responsabilidades de cada domínio? |
| [BPMN](bpmn/README.md) | Quem executa cada atividade e em que situações o fluxo muda? |
| [Fluxogramas](fluxogramas/README.md) | Quais decisões condicionam o andamento de cada operação? |

As vistas derivam da especificação, da [matriz de rastreabilidade](../10-rastreabilidade.md) e dos serviços da base `a817d8d`. A [arquitetura](../02-arquitetura.md) descreve os adaptadores da versão acadêmica. Cada categoria inclui representações vetoriais e, quando disponíveis, imagens PNG. As fontes DOT permitem editar os diagramas de classes e os fluxogramas no Graphviz.

## Atores e responsabilidades

| Participante | Interação |
|---|---|
| Cliente | Envia mensagens, escolhe itens, informa dados de entrega, encaminha comprovantes e solicita atendimento humano. |
| Atendente | Localiza o cliente, assume a conversa, registra ou altera o pedido e solicita a comanda conforme suas permissões. |
| Gerência | Administra acessos, catálogo, horários, regras de entrega e impressão. Acompanha o caixa e confere recebimentos. |
| Superadministrador | Atua conforme as permissões da conta. Somente o superadministrador global sem vínculo pode selecionar outra empresa. |
| Serviços externos | Recebem e enviam mensagens, interpretam solicitações e calculam rotas. Na demonstração, adaptadores simulados implementam os contratos. |
| Operador de impressão | Abre a prévia, aciona a impressão no navegador e registra o resultado ou a falha. |

Cozinha e caixa são responsabilidades operacionais. Os perfis de acesso definidos em [Role](../../backend/app/Models/Role.php) são `super_admin`, `admin_gerente` e `atendente`.

## Processos e decisões

| Processo | Decisão principal |
|---|---|
| Autenticação | A conta ativa, o vínculo com a empresa e as permissões delimitam as operações autorizadas. |
| Atendimento | `ProcessWhatsAppWebhookEvent` processa a entrada de mensagens. A empresa e o modo da conversa orientam o atendimento. |
| Automação | `ProcessCopilotAutomation` coordena o processamento. A análise do copiloto passa por uma política de autorização. Ao assumir a conversa, o funcionário incrementa a versão da automação e invalida tarefas anteriores. |
| Montagem | O serviço valida disponibilidade, composição e quantidade antes de recalcular o pedido. |
| Financeiro | O operador confere o comprovante e confirma ou rejeita o recebimento. O fluxo distingue repetição, anulação e uso de crédito. |
| Comanda | A emissão admite impressão, reimpressão ou dispensa justificada. O pedido mantém seu próprio estado de preparo. |
| Entrega e retirada | A modalidade determina se a venda exige endereço e cotação. A empresa pode cobrar por quilômetro ou por faixa. |
| Balcão | A venda por quantidade ou peso admite comprador não identificado e pode ser finalizada posteriormente. |

## Classes e cardinalidades

- Cada `Company` possui clientes, produtos e pedidos. Um `Customer` pode ter vários endereços e conversas. Cada `Conversation` reúne mensagens e alertas e pode apontar para o pedido ativo.
- Um `Order` pertence a uma empresa e pode ter um pagador e uma conversa. O rascunho pode começar sem itens. Cada `OrderItem` registra produto, preço da venda e opções selecionadas.
- Um pedido admite vários registros de `Payment` e `PrintJob`. O comprovante `PaymentProof` se vincula à cobrança. Cada `PrintJobEvent` se vincula à via. Uma reimpressão pode referenciar a via anterior.
- Os movimentos de crédito pertencem ao cliente no contexto da empresa. As [migrações](../../backend/database/migrations) definem chaves, nulabilidade e restrições do [modelo físico](../06-banco-de-dados.md).

## Dimensões de estado

| Objeto | Estados de referência |
|---|---|
| Conversa | `manual`, `assisted`, `automatic`. Revisão humana e atribuição são campos adicionais. |
| Pedido | `draft`, `confirmed`, `awaiting_payment`, `ready_to_print`, `in_preparation`, `ready_for_pickup`, `out_for_delivery`, `finished` e `cancelled`, entre outros. Os métodos `validTransitions` e `transitionOperationallyByHuman` controlam as mudanças de estado. |
| Pagamento | `pending`, `awaiting_proof`, `proof_received`, `confirmed`, `rejected`, `cancelled`. |
| Impressão | `pending`, `previewed`, `queued`, `printing`, `printed`, `failed`, `reprint_requested`, `printer_unavailable`, `manual_confirmed` e `waived` no pedido. |
| Entrega | `address_pending`, `quoted`, `out_for_delivery` e `delivered`. |

Cada dimensão tem suas próprias transições. Por exemplo, uma comanda pode estar em prévia enquanto o pagamento aguarda conferência. O [fluxo operacional](../05-fluxos-operacionais.md) descreve as condições de mudança de estado.
