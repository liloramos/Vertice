# Resultados da suíte Academic

Os [seis testes de integração](../../09-testes.md) exercitam autenticação, isolamento entre empresas, registro de pedido, confirmação de pagamento, prévia da comanda e intervenção humana. As quatro execuções com relatórios preservados utilizaram PHPUnit 12.5.28 e SQLite em memória. Cada uma concluiu os seis testes com 78 asserções, sem erros, falhas ou casos ignorados.

## Integração contínua

| Execução de 14/12/2026 | Commit | PHPUnit no console | Tempo JUnit | Memória | Workflow |
|---|---|---:|---:|---:|---:|
| [Primeira execução · 49254514305](https://github.com/liloramos/Vertice/actions/runs/49254514305) | `04c2f21` | 0,675 s | 0,673183 s | 69 MB | 28 s |
| [Main · 49259768090](https://github.com/liloramos/Vertice/actions/runs/49259768090) | `b920562` | 0,868 s | 0,864557 s | 69 MB | 23 s |

As duas execuções utilizaram PHP 8.4.28. O tempo de console corresponde à medição do PHPUnit. A coluna JUnit reproduz o atributo `time` da suíte no XML. A duração do workflow inclui a preparação do ambiente, a instalação das dependências, a execução dos testes e a publicação dos relatórios.

### Primeira execução na branch de desenvolvimento

O [resumo](github-actions/49254514305/01-resumo-execucao.png) identifica o envio de `04c2f21a6bbbc0a90994ddcba35607bb248c345b` à branch `feature/sync-restaurant-crm`. As capturas mostram as [etapas do job](github-actions/49254514305/02-etapas-workflow.png), o [resultado do PHPUnit](github-actions/49254514305/03-resultado-phpunit.png) e a [publicação dos relatórios](github-actions/49254514305/04-publicacao-relatorios.png).

O artefato `academic-tests-49254514305-1` contém o [ambiente](github-actions/49254514305/ambiente.txt), a [saída do PHPUnit](github-actions/49254514305/resultado-academico.txt) e o [JUnit](github-actions/49254514305/resultado-academico.xml).

### Pull request e integração à main

A [captura do PR #1](github-actions/pr-1/05-validacao-pull-request.png) registra a aprovação das verificações de push e pull request antes do merge. O [PR #1](https://github.com/liloramos/Vertice/pull/1) integrou a versão acadêmica à `main` no commit `b920562cd5ed40ac8cc3ca9cc34531e32bfc4b4b`.

A execução na `main` gerou o artefato `academic-tests-49259768090-1`. Os arquivos de [ambiente](github-actions/49259768090/ambiente.txt), [saída do PHPUnit](github-actions/49259768090/resultado-academico.txt) e [JUnit](github-actions/49259768090/resultado-academico.xml) registram o commit integrado e o resultado de cada caso.

## Execuções locais

| Versão | PHP | Tempo JUnit | Código de saída | Relatórios |
|---|---|---:|---:|---|
| `8a2cf28` | 8.4.13 | 1,007715 s | 0 | [Ambiente](8a2cf28/ambiente.txt) · [Console](8a2cf28/resultado-academico.txt) · [JUnit](8a2cf28/resultado-academico.xml) |
| `b027617` | 8.4.13 | 1,032728 s | 0 | [JUnit](academic-b027617.xml) |

Na versão `8a2cf2836fd4a456fef6422b25ac6ae3429068dd`, executamos os testes individualmente e em conjunto. A exportação corresponde à execução conjunta. Na versão `b027617a239293bb9411c95ae58aba7274fe5ad5`, repetimos a suíte após incluir o workflow. O Pint também passou em modo de verificação. As cópias dos relatórios locais utilizam caminhos relativos ao projeto.

## Critérios de execução

O [workflow](../../../.github/workflows/academic-tests.yml) executa a suíte `Academic` em Linux com PHP 8.4 e Composer 2. Os gatilhos incluem push em `main` e `feature/sync-restaurant-crm`, pull requests destinados à `main` e execução manual.

O PHPUnit retorna falha para suíte vazia, erros, falhas de asserção e casos ignorados, incompletos ou arriscados. A opção `pipefail` preserva o código de saída ao gravar o log. A etapa de publicação usa `always()` e envia os relatórios disponíveis inclusive em caso de falha. O total de casos executados consta no JUnit.

As [figuras explicativas](figuras/README.md) ilustram as decisões de cada cenário. Para reproduzir a suíte, consulte os [comandos de teste](../../09-testes.md#reprodução).
