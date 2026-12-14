# 02. Arquitetura

O servidor é uma aplicação Laravel organizada por domínios. O painel React tem compilação própria. A separação permite modificar telas sem transferir para o navegador a responsabilidade por preços, estados financeiros ou escopo da empresa.

| Camada | Decisão e efeito |
|---|---|
| Interface | [Funcionalidades](../frontend/src/features) agrupam páginas. [crm.service.ts](../frontend/src/services/crm.service.ts) centraliza sessão, CSRF e transporte. O [proxy](../frontend/vite.config.ts) mantém a origem do navegador no desenvolvimento. |
| Entrada HTTP | [web.php](../backend/routes/web.php) contém a API de sessão mesmo quando a URL começa por `/api/app`. [api.php](../backend/routes/api.php) concentra webhook e leitura de disponibilidade. |
| Acesso | [Middleware](../backend/app/Http/Middleware) verifica atividade, papel e permissão conforme a rota. Controladores resolvem a empresa e verificam o vínculo dos recursos. |
| Negócio | [Serviços](../backend/app/Services) coordenam operações. `OrderWorkflowService` calcula a venda, `PaymentWorkflowService` reconcilia cobranças e `PrintWorkflowService` produz as vias. |
| Persistência | [Modelos Eloquent](../backend/app/Models) e [migrações](../backend/database/migrations) definem vínculos e restrições. Transações e bloqueios de linha protegem operações financeiras. |
| Integração | [AppServiceProvider](../backend/app/Providers/AppServiceProvider.php) seleciona implementações dos [contratos](../backend/app/Contracts). [Jobs](../backend/app/Jobs) permitem processar trabalho fora da requisição. |

A [visão em camadas](diagramas/arquitetura/README.md) representa a organização lógica. Os [diagramas de classes](diagramas/classes/README.md) detalham os vínculos de cada domínio.

## Decisões verificáveis

- A interface de operação em `frontend` convive com a estrutura Inertia de `backend/resources/js`. O servidor na porta 8000 também atende rotas auxiliares. A avaliação do painel começa na porta 5173.
- O adaptador de WhatsApp pode ser simulado ou Meta. O serviço de IA admite simulação ou n8n. O copiloto tem contrato separado com implementações simulada e OpenAI. Geocodificação e rotas têm contratos próprios e opções simulada e Google. A seleção está em [chatbotcrm.php](../backend/config/chatbotcrm.php).
- A análise de uma conversa e a autorização para atuar são etapas distintas. `CopilotAutomationAuthorityPolicy` avalia a decisão. `CopilotAutomationService` verifica mensagem atual, versão da automação e estado da conversa antes de agir.
- A comanda é um documento HTML renderizado pelo [modelo Blade](../backend/resources/views/printing/order-ticket.blade.php). O acionamento do navegador, o registro de impressão e o preparo têm efeitos diferentes.

Os nomes técnicos herdados foram mantidos quando integram configurações, armazenamento do navegador, classes de carga ou referências do catálogo. A lógica da taxa é configurável. Não se deve inferir uma fórmula fixa de documentos históricos.

## Caminho do catálogo até o pedido

O [presenter](../backend/app/Services/Operational/OperationalCrmPresenter.php) consulta o [serviço de disponibilidade](../backend/app/Services/Menu/MenuAvailabilityService.php) para montar o snapshot da empresa. A [aplicação React](../frontend/src/App.tsx) também carrega o cardápio estruturado em `GET /api/app/menu/day`. Essa lista passa a alimentar a seleção de produtos. Para investigar uma lista vazia, compare as duas respostas para a mesma empresa e data.

A [carga acadêmica](../backend/database/seeders/AcademicMenuSeeder.php) acrescenta os vínculos de domingo. O [serviço diário](../backend/app/Services/Menu/DailyStructuredMenuService.php) utiliza a grade de segunda-feira para os componentes de domingo e respeita os ajustes da data. O [modal](../frontend/src/features/pedidos/OperationalModalContent.tsx) informa a indisponibilidade quando a lista está vazia. O servidor mantém a validação dos itens.
