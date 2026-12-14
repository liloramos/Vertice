# 04. Requisitos

Os 30 requisitos funcionais descrevem as operações do Vértice. Os dez requisitos não funcionais estabelecem critérios de qualidade e formas de avaliação. As prioridades e os identificadores seguem a especificação do projeto.

A [matriz de rastreabilidade](10-rastreabilidade.md) relaciona cada requisito às regras de negócio, aos componentes e aos testes. Os [resultados locais e remotos](evidencias/testes/README.md) abrangem os aspectos exercitados pelos seis cenários acadêmicos.

## Requisitos funcionais

### RF-001

**Autenticar usuários**

Permitir que o usuário entre com credenciais válidas e acesse as áreas autorizadas.

Prioridade Alta | RNE-014

### RF-002

**Aplicar permissões e isolamento por empresa**

Restringir consultas e operações ao contexto da empresa e às permissões do usuário.

Prioridade Alta | RNE-002, RNE-014

### RF-003

**Receber mensagens do WhatsApp**

Receber eventos pela API oficial, identificar a conta vinculada e encaminhar as mensagens ao atendimento.

Prioridade Alta | RNE-001

### RF-004

**Identificar e cadastrar clientes**

Localizar clientes pelo contato recebido e criar cadastro quando necessário, mantendo o vínculo com a empresa.

Prioridade Alta | RNE-001, RNE-002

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

Prioridade Alta | RNE-003, RNE-013

### RF-010

**Gerenciar o cardápio**

Cadastrar e editar produtos, categorias, preços, componentes e opções de composição.

Prioridade Alta | RNE-003, RNE-019

### RF-011

**Compor itens do pedido**

Incluir produtos, quantidades, adicionais, escolhas, remoções permitidas e observações de preparo.

Prioridade Alta | RNE-003, RNE-019

### RF-012

**Calcular os valores da venda**

Calcular subtotal, adicionais, ajustes, taxa de entrega quando aplicável e total do pedido.

Prioridade Alta | RNE-004

### RF-013

**Acompanhar estados operacionais**

Visualizar e alterar estados do pedido, respeitando as transições e confirmações exigidas.

Prioridade Alta | RNE-005, RNE-015, RNE-020

### RF-014

**Registrar pagamentos**

Associar método e valor ao pedido, sem realizar a transferência bancária pela aplicação.

Prioridade Alta | RNE-004, RNE-006

### RF-015

**Conferir, confirmar, rejeitar ou anular pagamentos**

Permitir a decisão financeira autorizada, atualizar os valores pagos e pendentes e evitar confirmações duplicadas.

Prioridade Alta | RNE-007, RNE-008, RNE-015

### RF-016

**Associar comprovantes ao pagamento**

Vincular evidências recebidas ao pagamento e indicar a necessidade de conferência humana.

Prioridade Alta | RNE-008

### RF-017

**Controlar crédito de clientes**

Registrar créditos e utilizá-los em novas compras, respeitando o saldo disponível e o vínculo com a empresa.

Prioridade Média | RNE-009, RNE-010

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

Prioridade Média | RNE-011, RNE-012

### RF-021

**Registrar dispensa de impressão**

Permitir a operação de dispensa com justificativa e autorização, quando cabível.

Prioridade Média | RNE-012

### RF-022

**Manter histórico operacional**

Registrar transições de pedidos e eventos relevantes de pagamento e impressão.

Prioridade Alta | RNE-005, RNE-007, RNE-012

### RF-023

**Exibir indicadores no dashboard**

Apresentar conversas, pedidos, valores confirmados, pendências e ticket médio.

Prioridade Alta | RNE-015

### RF-024

**Sinalizar pendências e revisão humana**

Exibir alertas de pagamentos, impressão, falhas e situações em que o atendimento automatizado precisa de intervenção.

Prioridade Alta | RNE-013, RNE-015

### RF-025

**Gerenciar endereços de clientes**

Cadastrar, selecionar, atualizar e definir endereço padrão, preservando os dados históricos de pedidos.

Prioridade Alta | RNE-001, RNE-017

### RF-026

**Calcular e acompanhar entregas**

Calcular distância e taxa conforme regras configuradas, associar a localização ao pedido e acompanhar a entrega.

Prioridade Alta | RNE-004, RNE-016, RNE-017

### RF-027

**Registrar vendas de balcão**

Registrar produtos vendidos por unidade ou peso quando aplicável, valores e pagamentos, com identificação opcional do cliente.

Prioridade Alta | RNE-003, RNE-004, RNE-018

### RF-028

**Consultar caixa, financeiro e relatórios**

Apresentar registros de vendas, pagamentos, métodos e valores no período selecionado.

Prioridade Alta | RNE-015, RNE-020

### RF-029

**Configurar disponibilidade do cardápio**

Habilitar ou desabilitar itens e componentes por dia, conforme o cardápio e as regras de composição.

Prioridade Alta | RNE-019

### RF-030

**Administrar usuários e configurações**

Gerenciar perfis, permissões, horários, parâmetros de atendimento, pagamentos e impressão.

Prioridade Alta | RNE-002, RNE-014

## Requisitos não funcionais

### RNF-001

**Segurança de acesso**

A aplicação deve negar acesso às áreas e operações restritas quando o usuário não estiver autenticado ou não possuir autorização.

**Critério de avaliação** — Testar o acesso às rotas protegidas com e sem sessão e com perfis que tenham permissões diferentes.

Prioridade Alta

### RNF-002

**Confidencialidade de dados pessoais**

Nomes, contatos, endereços e conversas devem permanecer acessíveis apenas para finalidades autorizadas. Credenciais devem ficar fora dos arquivos versionados.

**Critério de avaliação** — Avaliar o acesso a cadastros e anexos e a separação entre configurações públicas e credenciais.

Prioridade Alta

### RNF-003

**Isolamento entre empresas**

O sistema deve manter segregação integral dos dados operacionais de cada empresa, impedindo consultas e alterações cruzadas por usuários sem autorização.

**Critério de avaliação** — Consultar e tentar alterar recursos de outra empresa com uma conta vinculada à empresa de origem.

Prioridade Alta

### RNF-004

**Integridade transacional**

Operações críticas devem preservar a consistência dos registros, dos valores e dos estados mesmo quando ocorre falha no processamento.

**Critério de avaliação** — Conferir os saldos e estados persistidos após operações válidas, repetições e falhas durante o processamento.

Prioridade Alta

### RNF-005

**Usabilidade**

A interface deve apresentar navegação clara, ações identificáveis e informações suficientes para que os funcionários acompanhem a rotina comercial.

**Critério de avaliação** — Observar a execução das tarefas de atendimento, pedido, caixa e cardápio por usuários representativos.

Prioridade Alta

### RNF-006

**Manutenibilidade**

O código deve separar interface, regras de aplicação, persistência e integrações para facilitar ajustes e testes.

**Critério de avaliação** — Examinar a separação entre módulos, serviços de domínio, modelos, adaptadores e testes.

Prioridade Média

### RNF-007

**Interoperabilidade**

A integração com serviços externos deve utilizar interfaces e provedores definidos, com tratamento de respostas e falhas.

**Critério de avaliação** — Exercitar os contratos de WhatsApp, IA e cálculo de rotas com respostas válidas, falhas e indisponibilidade.

Prioridade Alta

### RNF-008

**Rastreabilidade**

Mudanças relevantes em pedidos, pagamentos, impressão e automação devem manter registros que permitam recuperar o contexto operacional.

**Critério de avaliação** — Reconstruir uma operação a partir dos eventos de pedido, pagamento, impressão e automação.

Prioridade Alta

### RNF-009

**Resiliência operacional**

Falhas ou limitações da inteligência artificial não devem impedir a continuidade do atendimento manual. O sistema deve sinalizar a necessidade de intervenção.

**Critério de avaliação** — Simular uma análise insegura e acompanhar a criação do alerta e a transferência para o atendimento manual.

Prioridade Alta

### RNF-010

**Compatibilidade web**

O sistema deve disponibilizar suas funções por navegador e permitir o acionamento de impressão por meio dos recursos do navegador.

**Critério de avaliação** — Testar navegação, abertura da prévia e acionamento da impressão nos navegadores utilizados pelo restaurante.

Prioridade Alta
