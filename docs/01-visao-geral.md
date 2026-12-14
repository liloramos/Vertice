# 01. Visão geral

O Vértice é um sistema de gestão de vendas com CRM e inteligência artificial integrados para restaurantes de pequeno e médio porte. A aplicação acompanha a venda desde a conversa ou o atendimento presencial até a conferência financeira e a retirada ou entrega. O problema central é preservar o que foi combinado quando diferentes funcionários trabalham sobre a mesma venda. O identificador do pedido liga itens, observações, cliente pagador, pagamentos e vias de impressão.

## Operação

| Participante | Tarefa e informação necessária |
|---|---|
| Cliente | Informa o pedido, seleciona opções e, conforme a modalidade, fornece localização ou comprovante. |
| Atendente | Consulta o histórico, assume conversas, corrige escolhas e acompanha pendências conforme suas permissões. |
| Caixa e cozinha | O caixa registra a venda e confere recebimentos. A cozinha usa a comanda vinculada ao pedido. São funções operacionais, sem pressupor perfis próprios no sistema. |
| Administração | Configura catálogo, horários, equipe, formas de pagamento, impressão e entrega. Acompanha os totais por período. |

## Exemplo de decisão

Um cliente envia uma imagem depois de pedir pagamento por Pix. O atendimento pode associar essa evidência à cobrança. Quem confere o recebimento ainda precisa tomar a decisão financeira. Um pedido encerrado com saldo pendente continua distinguível de um pedido pago.

A versão local permite examinar esses vínculos com dados fictícios. Não efetua transferências bancárias nem mede desempenho de fornecedores. Resultados de campo relatados sem amostragem controlada estão contextualizados na [evolução](13-evolucao-do-projeto.md).

## Escopo da avaliação

| Situação | O que observar |
|---|---|
| Implementado | A equipe pode consultar o histórico do cliente, montar um pedido, calcular o total, confirmar recebimentos e gerar a prévia da comanda. Os [testes](09-testes.md) verificam recortes desses fluxos. |
| Simulado na configuração acadêmica | Os adaptadores locais permitem avaliar o fluxo sem enviar mensagens a clientes ou consultar modelos e mapas externos. O teste de intervenção humana controla a saída da análise por Mockery. |
| Avaliação futura | Medir tempos de operação, observar uso em campo e testar equipamentos, concorrência e provedores reais em ambiente autorizado. Os [relatos históricos](13-evolucao-do-projeto.md) não medem o efeito causal do sistema. |
