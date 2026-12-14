# 01. Visão geral

O Vértice é um sistema de gestão de vendas com CRM e inteligência artificial integrados para restaurantes de pequeno e médio porte. A aplicação acompanha a venda desde a conversa ou o atendimento presencial até a conferência financeira e a retirada ou entrega. O problema central é preservar o que foi combinado quando diferentes funcionários trabalham sobre a mesma venda. O identificador do pedido liga itens, observações, cliente pagador, pagamentos e vias de impressão.

## Operação

| Participante | Tarefa e informação necessária |
|---|---|
| Cliente | Informa o pedido, seleciona opções e, conforme a modalidade, fornece localização ou comprovante. |
| Atendente | Consulta o histórico, assume conversas, corrige escolhas e acompanha pendências conforme suas permissões. |
| Caixa e cozinha | O caixa registra a venda e confere recebimentos. A cozinha usa a comanda vinculada ao pedido. São funções operacionais, sem pressupor perfis próprios no sistema. |
| Administração | Configura catálogo, horários, equipe, formas de pagamento, impressão e entrega. Acompanha os totais por período. |

## Uma venda em duas etapas

Ao receber a imagem de um comprovante de Pix, o atendente pode vinculá-la à cobrança. O recebimento continua pendente até a conferência financeira. Essa separação evita contabilizar como receita uma imagem recebida pelo chat. Se um pedido for encerrado com saldo em aberto, o valor continua registrado como devido.

## Escopo da avaliação

| Área | Comportamento avaliado |
|---|---|
| Operação | Consulta do histórico, montagem do pedido, cálculo do total, confirmação de recebimentos e prévia da comanda. A [galeria](assets/capturas/README.md) mostra essas etapas no painel. |
| Integrações | Os adaptadores simulados permitem exercitar o atendimento sem enviar mensagens a clientes ou consultar serviços de IA e mapas. No teste de intervenção humana, controlamos a saída da análise com Mockery. |
| Testes | Os [seis cenários](09-testes.md) verificam comportamentos específicos do backend em ambiente isolado. Os [relatórios](evidencias/testes/README.md) registram os resultados locais e no GitHub Actions. |

O Vértice registra recebimentos sem realizar transferências bancárias. O estudo não mediu a qualidade de modelos externos, o desempenho sob concorrência ou o efeito da adoção do sistema nos tempos de atendimento. As [observações de campo](13-evolucao-do-projeto.md) contextualizam o problema.
