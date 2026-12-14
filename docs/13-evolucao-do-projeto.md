# 13. Evolução do projeto

O código operacional foi desenvolvido também em outro repositório. Esta cópia reúne uma base acadêmica anterior e uma importação posterior para avaliação. As datas abaixo correspondem à data de autoria registrada pelo Git. Os objetos de origem foram consultados localmente.

| Data | Referência | Registro |
|---|---|---|
| 23/07/2026 | `cde2873` | Ajuste do controle visual da barra lateral na linhagem acadêmica. |
| 22/08/2026 | `031cae4` | Aplicação anterior da identidade visual Vértice. |
| 30/08/2026 | `f4ee030` | Estabilização do CRM e da automação na origem. |
| 04/09/2026 | `af346eff196a6cc1a661cb4e1a58cb436fa37634` | Consolidação da base inicial Vértice, base da revisão iniciada em dezembro. |
| 11/09/2026 | `5e0cb66` | Registro de congelamento da versão 1.0.0 na origem. |
| 12/09/2026 | `0778126` | Múltiplos endereços e aprimoramento de entrega na origem. |
| 15/09/2026 | `a817d8d03c2e4ce499bce9da5745eb1d2d703689` | Simplificação do fluxo operacional e validação de entregas na origem. |
| 12/12/2026 | Árvore local | Revisão documental e técnica sobre a importação existente. A data descreve o trabalho local, sem atribuição de commit. |
| 13/12/2026 | `e9656cd` | Consolidação da versão acadêmica do Vértice. |
| 14/12/2026 | `3e3d409` | Correção da disponibilidade de domingo na demonstração e do fluxo de pedidos. |
| 14/12/2026 | `8a2cf28` | Implementação dos [seis casos acadêmicos](09-testes.md). |
| 14/12/2026 | `b027617` | Inclusão do [workflow acadêmico](../.github/workflows/academic-tests.yml). A revisão local posterior adiciona a publicação de artefatos. A execução remota está pendente. |

Na abertura da revisão de 12/12/2026 havia 450 arquivos no índice. A comparação `git diff --cached --stat a817d8d -- backend frontend` apontou diferenças em três caminhos, o seeder de respostas, o README auxiliar e a página de conversas. A importação não equivale a uma fusão dos históricos. Os objetos do repositório de origem podem não existir em um clone que contenha apenas a linhagem acadêmica.

## Evidência de campo e limites

A especificação relata estimativas de cinco e dois minutos para registrar um pedido antes e depois da adoção. Não houve cronometragem sistemática de uma amostra. A percepção de redução de trocas de comandas também não foi acompanhada de contagem. Esses relatos contextualizam o problema e não sustentam inferência estatística ou causal.

A referência também cita uma execução anterior de 748 testes, com 746 aprovados, dois reprovados e 6.874 asserções. Esses números pertencem ao registro histórico. A versão revisada tem [evidências próprias](evidencias/README.md).
