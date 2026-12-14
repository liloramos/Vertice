# 03. Regras de negócio

A referência do PFC estabelece as condições abaixo. As associações preservam a numeração original. A [matriz](10-rastreabilidade.md) aponta onde verificar cada regra. Os [casos acadêmicos](09-testes.md) verificam condições específicas. Por exemplo, o CT-ACA-004 repete uma confirmação de Pix sem anexar comprovante e, por isso, não avalia RNE-008. A existência de uma validação em um fluxo não garante sua aplicação por todas as entradas.

### RNE-001

**Cada atendimento identificado pertence a um cliente da empresa.**

A identificação pelo contato permite associar o histórico à pessoa correta e reaproveitar informações de clientes recorrentes.

**Requisitos relacionados** — RF-003, 004, 005, 025

### RNE-002

**Os dados comerciais de cada empresa são exclusivos do seu contexto.**

Clientes, conversas, pedidos, pagamentos e configurações pertencem à organização responsável; uma empresa não utiliza os registros operacionais de outra.

**Requisitos relacionados** — RF-002, 025, 030; RNF-003

### RNE-003

**Uma venda é composta por itens comercializáveis, quantidades e valores válidos.**

As escolhas e os adicionais respeitam a composição do produto, suas opções e a disponibilidade vigente.

**Requisitos relacionados** — RF-008, 009, 010, 011, 027

### RNE-004

**O total da venda corresponde à composição dos itens e aos ajustes aplicáveis.**

O cálculo inclui adicionais e, quando aplicável, a taxa de entrega. O valor registrado deve preservar as condições comerciais da venda.

**Requisitos relacionados** — RF-012, 014, 026, 027

### RNE-005

**Pedidos em estados bloqueados ou com pagamentos confirmados não admitem edição comum de itens.**

Mudanças devem respeitar o ciclo operacional; quando houver pagamento confirmado, é necessária a revisão ou anulação adequada antes de alterar itens.

**Requisitos relacionados** — RF-013, 015, 022

### RNE-006

**Todo pagamento registrado possui valor positivo.**

Valores não positivos não representam recebimentos válidos.

**Requisitos relacionados** — RF-014

### RNE-007

**Pagamentos rejeitados ou cancelados não podem ser confirmados diretamente.**

Pagamentos confirmados são tratados por anulação autorizada, quando necessário, preservando o histórico.

**Requisitos relacionados** — RF-015, 022

### RNE-008

**O recebimento de um comprovante não confirma o pagamento.**

A conferência do recebimento é uma decisão financeira; o comprovante é apenas a evidência associada à cobrança.

**Requisitos relacionados** — RF-015, 016

### RNE-009

**O saldo de crédito do cliente não pode ser negativo.**

A utilização de crédito não pode ultrapassar o saldo disponível.

**Requisitos relacionados** — RF-017

### RNE-010

**O crédito pertence à empresa que o administra.**

O crédito não pode ser utilizado para liquidar uma venda de outra organização.

**Requisitos relacionados** — RF-017; RNF-003

### RNE-011

**A comanda deve representar os itens e instruções de preparo da venda.**

O registro de impressão e o andamento do preparo são operações distintas; o status da impressão não confirma, por si só, a preparação do pedido.

**Requisitos relacionados** — RF-018, 019, 020

### RNE-012

**A dispensa de impressão exige justificativa.**

Quando utilizada a operação de dispensa, deve ser registrada a razão, mantendo a rastreabilidade.

**Requisitos relacionados** — RF-021, 022

### RNE-013

**Solicitações inconclusivas ou ações não autorizadas à IA devem permanecer sob controle humano.**

A automação não confirma pagamentos nem deve executar operações fora da sua política de autorização; a equipe pode assumir o atendimento.

**Requisitos relacionados** — RF-006, 007, 009, 024

### RNE-014

**A realização de operações restritas depende da autorização do usuário.**

O perfil e as permissões individuais determinam as responsabilidades administrativas e operacionais.

**Requisitos relacionados** — RF-001, 002, 030

### RNE-015

**Valores pendentes não equivalem a recebimentos confirmados.**

O estado financeiro é independente do andamento operacional. Os indicadores devem preservar essa distinção.

**Requisitos relacionados** — RF-013, 015, 023, 028

### RNE-016

**A taxa de entrega segue a regra de cobrança cadastrada para a empresa.**

O valor é definido conforme a distância e a modalidade de preço configurada, respeitando as faixas válidas e sem duplicar a cobrança.

**Requisitos relacionados** — RF-026

### RNE-017

**Endereços são vinculados ao cliente e à empresa correspondentes.**

Um pedido deve utilizar o endereço autorizado para aquele cliente. O histórico da venda deve ser preservado mesmo quando o cadastro mudar.

**Requisitos relacionados** — RF-025, 026

### RNE-018

**Vendas de balcão não exigem fluxo de entrega nem cadastro obrigatório de cliente.**

A venda utiliza os valores do catálogo, admite identificação eventual e pode gerar registro financeiro e comanda conforme a modalidade.

**Requisitos relacionados** — RF-027

### RNE-019

**Produtos e componentes indisponíveis não podem ser ofertados em novas vendas fora das condições permitidas.**

A disponibilidade, as escolhas obrigatórias e as regras de composição devem ser respeitadas no registro do pedido.

**Requisitos relacionados** — RF-010, 011, 029

### RNE-020

**O encerramento de pedido com saldo pendente exige confirmação humana explícita.**

A decisão de finalizar o atendimento não transforma automaticamente o saldo a receber em pagamento confirmado.

**Requisitos relacionados** — RF-013, 015, 028
