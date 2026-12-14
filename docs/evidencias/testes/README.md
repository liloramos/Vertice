# Execuções da suíte Academic

As duas execuções locais usaram PHP 8.4.13, PHPUnit 12.5.28 e SQLite em memória. Os tempos abaixo vêm do atributo `time` da suíte no JUnit, em segundos.

| Origem | Testes | Asserções | Erros | Falhas | Ignorados | Segundos | Saída |
|---|---:|---:|---:|---:|---:|---:|---:|
| Equipe, `8a2cf28` | 6 | 78 | 0 | 0 | 0 | 1.007715 | 0 |
| Repetição local, `b027617` | 6 | 78 | 0 | 0 | 0 | 1.032728 | 0 |

- **Equipe** — `8a2cf2836fd4a456fef6422b25ac6ae3429068dd`. A equipe informou aprovação individual e conjunta. A exportação da execução conjunta inclui [ambiente e código de saída](8a2cf28/ambiente.txt), [saída do PHPUnit](8a2cf28/resultado-academico.txt) e [JUnit](8a2cf28/resultado-academico.xml). As cópias usam caminhos relativos ao projeto e texto UTF-8 com quebras de linha normalizadas. A marca de aprovação do terminal foi recuperada da codificação original. Os arquivos de origem foram preservados fora do repositório.
- **Repetição pelo Codex em 14/12/2026** — `b027617a239293bb9411c95ae58aba7274fe5ad5`. O [JUnit local](academic-b027617.xml) registra os seis métodos e as respectivas asserções. Caminhos absolutos do arquivo de configuração e dos testes foram convertidos em caminhos relativos a `backend`. O Pint em modo `--test` concluiu com código zero. Entre os dois commits, somente o workflow foi acrescentado.

As [figuras dos cenários e da metodologia](figuras/README.md) têm finalidade explicativa. O tempo de console pode divergir do tempo da suíte registrado no JUnit.

Para gerar uma nova evidência, acrescente `--log-junit` e um caminho de saída exclusivo ao [comando da suíte](../../09-testes.md#reprodução). Confira os totais, a versão, o código de saída e possíveis caminhos pessoais antes de incorporar o resultado.

## Automação aguardando execução no GitHub

O [workflow](../../../.github/workflows/academic-tests.yml) configura Linux, PHP 8.4, Composer 2, chave efêmera, SQLite em memória e provedores simulados. Há gatilhos de push em `main` e `feature/sync-restaurant-crm`, pull request para `main` e execução manual. O job tem permissão de leitura de conteúdo e limite de 15 minutos.

O YAML foi analisado localmente com Symfony YAML. Os quatro blocos de comandos passaram em `bash -n` e as variáveis do job foram comparadas com [phpunit.xml](../../../backend/phpunit.xml). O comando trata suíte vazia, testes ignorados, incompletos ou arriscados como falha. A quantidade exata de seis casos deve ser conferida no resultado.

Em `b027617`, o job gerava os três relatórios no executor. A revisão local acrescentou `actions/upload-artifact@v7` com `always()` para disponibilizar os arquivos existentes após sucesso ou falha, sem encobrir o resultado dos testes. O artefato identifica a execução e a tentativa. Apenas `ambiente.txt`, `resultado-academico.txt` e `resultado-academico.xml` em `backend/reports` integram a lista de envio. Se a preparação falhar antes de gerar arquivos, pode não haver artefato.

Após a primeira execução remota, conferir a URL, o SHA, a conclusão e os totais, baixar o artefato e comparar o JUnit com os seis casos. O badge está preparado no README e permanece oculto até essa conferência.
