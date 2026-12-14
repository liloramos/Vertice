# 04. Requisitos

Catálogo extraído da referência do PFC. As prioridades são as da especificação. O estado de implementação foi confrontado com o código na [matriz](10-rastreabilidade.md). Os [seis casos acadêmicos](09-testes.md) foram executados localmente. A matriz delimita os aspectos verificados. A reprodução de um critério não indica que foi atendido.

## Requisitos funcionais

### RF-001

**Autenticar usuários**

Permitir que o usuário entre com credenciais válidas e acesse as áreas autorizadas.

Prioridade Alta | RNE-014

### RF-002

**Aplicar permissões e isolamento por empresa**

Restringir consultas e operações ao contexto da empresa e às permissões do usuário.

Prioridade Alta | RNE-002, 014

### RF-003

**Receber mensagens do WhatsApp**

Receber eventos pela API oficial, identificar a conta vinculada e encaminhar as mensagens ao atendimento.

Prioridade Alta | RNE-001

### RF-004

**Identificar e cadastrar clientes**

Localizar clientes pelo contato recebido e criar cadastro quando necessário, mantendo o vínculo com a empresa.

Prioridade Alta | RNE-001, 002

### RF-005

**Registrar conversas e mensagens**

Manter o histórico de mensagens recebidas e enviadas, associado ao cliente e à conversa.

Prioridade Alta | RNE-001

### RF-006

**Utilizar IA no atendimento**

Interpretar solicitações, responder perguntas sobre o estabelecimento e sinalizar situações em que a IA não pode responder ou atuar.

Prioridade Alta | RNE-013

### RF-007

**Permitir atendimento humano**

Alternar o modo de atendimento e permitir que o funcionário assuma a conversa, inclusive após um aviso da automação.

Prioridade Alta | RNE-013

### RF-008

**Criar pedidos manualmente**

Registrar uma venda pelo atendente, vinculando itens, cliente quando aplicável e modalidade de atendimento.

Prioridade Alta | RNE-003

### RF-009

**Estruturar pedidos a partir da IA**

Interpretar mensagens, validar produtos e opções e criar rascunhos ou pedidos quando as condições da automação forem atendidas.

Prioridade Alta | RNE-003, 013

### RF-010

**Gerenciar o cardápio**

Cadastrar e editar produtos, categorias, preços, componentes e opções de composição.

Prioridade Alta | RNE-003, 019

### RF-011

**Compor itens do pedido**

Incluir produtos, quantidades, adicionais, escolhas, remoções permitidas e observações de preparo.

Prioridade Alta | RNE-003, 019

### RF-012

**Calcular os valores da venda**

Calcular subtotal, adicionais, ajustes, taxa de entrega quando aplicável e total do pedido.

Prioridade Alta | RNE-004

### RF-013

**Acompanhar estados operacionais**

Visualizar e alterar estados do pedido, respeitando as transições e confirmações exigidas.

Prioridade Alta | RNE-005, 015, 020

### RF-014

**Registrar pagamentos**

Associar método e valor ao pedido, sem realizar a transferência bancária pela aplicação.

Prioridade Alta | RNE-004, 006

### RF-015

**Conferir, confirmar, rejeitar ou anular pagamentos**

Permitir a decisão financeira autorizada, atualizar os valores pagos e pendentes e evitar confirmações duplicadas.

Prioridade Alta | RNE-007, 008, 015

### RF-016

**Associar comprovantes ao pagamento**

Vincular evidências recebidas ao pagamento e indicar a necessidade de conferência humana.

Prioridade Alta | RNE-008

### RF-017

**Controlar crédito de clientes**

Registrar créditos e utilizá-los em novas compras, respeitando o saldo disponível e o vínculo com a empresa.

Prioridade Média | RNE-009, 010

### RF-018

**Gerar comanda de preparo**

Gerar documento com produtos, quantidades, observações e dados necessários à montagem.

Prioridade Alta | RNE-011

### RF-019

**Acionar impressão pelo navegador**

Exibir a prévia da comanda e permitir que o funcionário acione a impressão física.

Prioridade Alta | RNE-011

### RF-020

**Registrar falhas e reimpressões**

Registrar ocorrências de impressão, informar falhas e permitir nova solicitação de impressão.

Prioridade Média | RNE-011, 012

### RF-021

**Registrar dispensa de impressão**

Permitir a operação de dispensa com justificativa e autorização, quando cabível.

Prioridade Média | RNE-012

### RF-022

**Manter histórico operacional**

Registrar transições de pedidos e eventos relevantes de pagamento e impressão.

Prioridade Alta | RNE-005, 007, 012

### RF-023

**Exibir indicadores no dashboard**

Apresentar conversas, pedidos, valores confirmados, pendências e ticket médio.

Prioridade Alta | RNE-015

### RF-024

**Sinalizar pendências e revisão humana**

Exibir alertas de pagamentos, impressão, falhas e situações em que o atendimento automatizado precisa de intervenção.

Prioridade Alta | RNE-013, 015

### RF-025

**Gerenciar endereços de clientes**

Cadastrar, selecionar, atualizar e definir endereço padrão, preservando os dados históricos de pedidos.

Prioridade Alta | RNE-001, 017

### RF-026

**Calcular e acompanhar entregas**

Calcular distância e taxa conforme regras configuradas, associar a localização ao pedido e acompanhar a entrega.

Prioridade Alta | RNE-004, 016, 017

### RF-027

**Registrar vendas de balcão**

Registrar produtos vendidos por unidade ou peso quando aplicável, valores e pagamentos, com identificação opcional do cliente.

Prioridade Alta | RNE-003, 004, 018

### RF-028

**Consultar caixa, financeiro e relatórios**

Apresentar registros de vendas, pagamentos, métodos e valores no período selecionado.

Prioridade Alta | RNE-015, 020

### RF-029

**Configurar disponibilidade do cardápio**

Habilitar ou desabilitar itens e componentes por dia, conforme o cardápio e as regras de composição.

Prioridade Alta | RNE-019

### RF-030

**Administrar usuários e configurações**

Gerenciar perfis, permissões, horários, parâmetros de atendimento, pagamentos e impressão.

Prioridade Alta | RNE-002, 014

## Requisitos não funcionais

### RNF-001

**Segurança de acesso**

A aplicação deve negar acesso às áreas e operações restritas quando o usuário não estiver autenticado ou não possuir autorização.

**Como verificar** — Verificar autenticação, papéis e permissões no backend.

Prioridade Alta

### RNF-002

**Confidencialidade de dados pessoais**

Nomes, contatos, endereços e conversas devem permanecer acessíveis apenas para finalidades autorizadas. Credenciais devem ficar fora dos arquivos versionados.

**Como verificar** — Verificar controles de acesso, proteção de arquivos e configuração de ambiente.

Prioridade Alta

### RNF-003

**Isolamento entre empresas**

O sistema deve manter segregação integral dos dados operacionais de cada empresa, impedindo consultas e alterações cruzadas por usuários sem autorização.

**Como verificar** — Verificar escopo por empresa nas operações e testes de acesso cruzado.

Prioridade Alta

### RNF-004

**Integridade transacional**

Operações críticas devem preservar a consistência dos registros, dos valores e dos estados mesmo quando ocorre falha no processamento.

**Como verificar** — Verificar transações, validações e cenários de falha.

Prioridade Alta

### RNF-005

**Usabilidade**

A interface deve apresentar navegação clara, ações identificáveis e informações suficientes para que os funcionários acompanhem a rotina comercial.

**Como verificar** — Avaliar execução dos fluxos de atendimento, pedido, caixa e cardápio.

Prioridade Alta

### RNF-006

**Manutenibilidade**

O código deve separar interface, regras de aplicação, persistência e integrações para facilitar ajustes e testes.

**Como verificar** — Conferir organização dos módulos, serviços, modelos e testes.

Prioridade Média

### RNF-007

**Interoperabilidade**

A integração com serviços externos deve utilizar interfaces e provedores definidos, com tratamento de respostas e falhas.

**Como verificar** — Verificar integração de WhatsApp, IA e cálculo de rotas.

Prioridade Alta

### RNF-008

**Rastreabilidade**

Mudanças relevantes em pedidos, pagamentos, impressão e automação devem manter registros que permitam recuperar o contexto operacional.

**Como verificar** — Consultar históricos e eventos associados às operações.

Prioridade Alta

### RNF-009

**Resiliência operacional**

Falhas ou limitações da inteligência artificial não devem impedir a continuidade do atendimento manual. O sistema deve sinalizar a necessidade de intervenção.

**Como verificar** — Verificar alertas, modos de atendimento e tratamento de falhas.

Prioridade Alta

### RNF-010

**Compatibilidade web**

O sistema deve disponibilizar suas funções por navegador e permitir o acionamento de impressão por meio dos recursos do navegador.

**Como verificar** — Validar acesso, navegação e impressão no ambiente utilizado.

Prioridade Alta
