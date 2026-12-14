# 03. Regras de negócio

As 20 regras definem as condições para registrar, alterar e concluir uma venda. Cada regra mantém o identificador da especificação e indica os [requisitos relacionados](04-requisitos.md). A [matriz de rastreabilidade](10-rastreabilidade.md) liga essas decisões aos serviços e aos cenários de teste.

### RNE-001

**Cada atendimento identificado pertence a um cliente da empresa.**

A identificação pelo contato permite associar o histórico à pessoa correta e reaproveitar informações de clientes recorrentes.

**Requisitos relacionados** — RF-003, RF-004, RF-005, RF-025

### RNE-002

**Os dados comerciais de cada empresa são exclusivos do seu contexto.**

Clientes, conversas, pedidos, pagamentos e configurações pertencem à organização responsável. O acesso operacional respeita esse vínculo.

**Requisitos relacionados** — RF-002, RF-025, RF-030, RNF-003

### RNE-003

**Uma venda é composta por itens comercializáveis, quantidades e valores válidos.**

As escolhas e os adicionais respeitam a composição do produto, suas opções e a disponibilidade vigente.

**Requisitos relacionados** — RF-008, RF-009, RF-010, RF-011, RF-027

### RNE-004

**O total da venda corresponde à composição dos itens e aos ajustes aplicáveis.**

O cálculo inclui adicionais e, quando aplicável, a taxa de entrega. O valor registrado deve preservar as condições comerciais da venda.

**Requisitos relacionados** — RF-012, RF-014, RF-026, RF-027

### RNE-005

**Pedidos em estados bloqueados ou com pagamentos confirmados não admitem edição comum de itens.**

A edição depende do estado do pedido. Quando há pagamento confirmado, qualquer ajuste precisa passar pelo fluxo autorizado de revisão ou anulação.

**Requisitos relacionados** — RF-013, RF-015, RF-022

### RNE-006

**Todo pagamento registrado possui valor positivo.**

A validação rejeita cobranças com valor zero ou negativo.

**Requisitos relacionados** — RF-014

### RNE-007

**Pagamentos rejeitados ou cancelados não podem ser confirmados diretamente.**

Pagamentos confirmados são tratados por anulação autorizada, quando necessário, preservando o histórico.

**Requisitos relacionados** — RF-015, RF-022

### RNE-008

**O recebimento de um comprovante não confirma o pagamento.**

O comprovante fica associado à cobrança. A confirmação do recebimento depende de conferência financeira.

**Requisitos relacionados** — RF-015, RF-016

### RNE-009

**O saldo de crédito do cliente não pode ser negativo.**

A utilização de crédito não pode ultrapassar o saldo disponível.

**Requisitos relacionados** — RF-017

### RNE-010

**O crédito pertence à empresa que o administra.**

O crédito não pode ser utilizado para liquidar uma venda de outra organização.

**Requisitos relacionados** — RF-017, RNF-003

### RNE-011

**A comanda deve representar os itens e instruções de preparo da venda.**

O sistema registra a impressão da via e o andamento do preparo separadamente.

**Requisitos relacionados** — RF-018, RF-019, RF-020

### RNE-012

**A dispensa de impressão exige justificativa.**

O operador registra o motivo da dispensa no histórico da operação.

**Requisitos relacionados** — RF-021, RF-022

### RNE-013

**Solicitações inconclusivas ou ações não autorizadas à IA devem permanecer sob controle humano.**

A automação só executa ações previstas na política de autorização. A confirmação de pagamentos cabe ao operador, que também pode assumir a conversa.

**Requisitos relacionados** — RF-006, RF-007, RF-009, RF-024

### RNE-014

**A realização de operações restritas depende da autorização do usuário.**

O perfil e as permissões individuais determinam as responsabilidades administrativas e operacionais.

**Requisitos relacionados** — RF-001, RF-002, RF-030

### RNE-015

**Valores pendentes não equivalem a recebimentos confirmados.**

O estado financeiro é independente do andamento operacional. Os indicadores devem preservar essa distinção.

**Requisitos relacionados** — RF-013, RF-015, RF-023, RF-028

### RNE-016

**A taxa de entrega segue a regra de cobrança cadastrada para a empresa.**

O valor é definido conforme a distância e a modalidade de preço configurada, respeitando as faixas válidas e sem duplicar a cobrança.

**Requisitos relacionados** — RF-026

### RNE-017

**Endereços são vinculados ao cliente e à empresa correspondentes.**

Um pedido deve utilizar o endereço autorizado para aquele cliente. O histórico da venda deve ser preservado mesmo quando o cadastro mudar.

**Requisitos relacionados** — RF-025, RF-026

### RNE-018

**Vendas de balcão não exigem fluxo de entrega nem cadastro obrigatório de cliente.**

A venda utiliza os valores do catálogo, admite identificação eventual e pode gerar registro financeiro e comanda conforme a modalidade.

**Requisitos relacionados** — RF-027

### RNE-019

**Produtos e componentes indisponíveis não podem ser ofertados em novas vendas fora das condições permitidas.**

A disponibilidade, as escolhas obrigatórias e as regras de composição devem ser respeitadas no registro do pedido.

**Requisitos relacionados** — RF-010, RF-011, RF-029

### RNE-020

**O encerramento de pedido com saldo pendente exige confirmação humana explícita.**

A decisão de finalizar o atendimento não transforma automaticamente o saldo a receber em pagamento confirmado.

**Requisitos relacionados** — RF-013, RF-015, RF-028
