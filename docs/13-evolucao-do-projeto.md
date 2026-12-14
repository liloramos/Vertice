# 13. Evolução do projeto

O Vértice nasceu da necessidade de manter o vínculo entre o atendimento, a venda, a conferência do pagamento e a comanda. A versão acadêmica reúne o trabalho desenvolvido no sistema operacional de origem e a identidade visual, o ambiente de demonstração e a metodologia de avaliação do TCC.

## Formação da base

| Data | Referência | Decisão ou entrega |
|---|---|---|
| 23/07/2026 | `cde2873` | Ajuste dos controles de navegação da barra lateral. |
| 22/08/2026 | `031cae4` | Aplicação da identidade visual Vértice. |
| 30/08/2026 | `f4ee030` | Estabilização do CRM e da automação no sistema de origem. |
| 04/09/2026 | `af346ef` | Consolidação da base acadêmica inicial. |
| 11/09/2026 | `5e0cb66` | Definição da versão 1.0.0 do sistema de origem. |
| 12/09/2026 | `0778126` | Suporte a múltiplos endereços e aprimoramento das entregas. |
| 15/09/2026 | `a817d8d` | Simplificação do fluxo operacional e validação de entregas na origem. |

A incorporação do código operacional ao Vértice preservou o histórico próprio do repositório acadêmico. Os identificadores do sistema de origem situam a evolução das funcionalidades antes dessa incorporação.

## Versão acadêmica e integração contínua

Em 12/12/2026, preparamos o ambiente isolado e executamos a [validação técnica](evidencias/historico-2026-12-12.md). A etapa seguinte reuniu a correção do catálogo, os testes de integração e a documentação da solução.

| Data | Commit | Entrega |
|---|---|---|
| 13/12/2026 | [`e9656cd`](https://github.com/liloramos/Vertice/commit/e9656cd) | Consolidação do sistema, da carga de demonstração e da documentação acadêmica. |
| 14/12/2026 | [`3e3d409`](https://github.com/liloramos/Vertice/commit/3e3d409) | Ajuste da disponibilidade de domingo e da composição de itens nos pedidos. |
| 14/12/2026 | [`8a2cf28`](https://github.com/liloramos/Vertice/commit/8a2cf28) | Implementação dos [seis cenários acadêmicos](09-testes.md). |
| 14/12/2026 | [`b027617`](https://github.com/liloramos/Vertice/commit/b027617) | Automação dos testes com GitHub Actions. |
| 14/12/2026 | [`04c2f21`](https://github.com/liloramos/Vertice/commit/04c2f21) | Inclusão da etapa de publicação dos relatórios no workflow e integração dos diagramas, da galeria e das evidências. |
| 14/12/2026 | [`b920562`](https://github.com/liloramos/Vertice/commit/b920562cd5ed40ac8cc3ca9cc34531e32bfc4b4b) | Integração da versão acadêmica à `main` pelo [PR #1](https://github.com/liloramos/Vertice/pull/1). |

A [primeira execução no GitHub Actions](https://github.com/liloramos/Vertice/actions/runs/49254514305) validou a branch de desenvolvimento. Após o merge, a [execução na main](https://github.com/liloramos/Vertice/actions/runs/49259768090) reproduziu o resultado de seis testes aprovados e 78 asserções. Os [relatórios por versão](evidencias/testes/README.md) permitem comparar os resultados locais e remotos.

## Observações de uso e limites

Durante o levantamento do processo, estimamos que o registro de um pedido levava cerca de cinco minutos antes da adoção do sistema e dois minutos após a adoção. Também percebemos menos trocas de comandas. Não houve cronometragem sistemática nem contagem de ocorrências. Essas observações ajudam a explicar o problema de negócio, mas não permitem atribuir uma redução mensurável ao Vértice.

Uma execução técnica anterior à consolidação reuniu 748 testes, com 746 aprovações, duas falhas e 6.874 asserções. A composição das suítes mudou ao longo do projeto. Os [resultados da versão acadêmica](evidencias/README.md) distinguem os testes de regressão dos seis cenários de integração.
