# Evidências do Vértice

## Validação acadêmica

| Origem | Versão | Resultado | Evidência |
|---|---|---|---|
| Execução local da equipe | `8a2cf28` | 6 aprovados, 78 asserções | [JUnit da equipe](testes/8a2cf28/resultado-academico.xml) |
| Repetição local pelo Codex | `b027617` | 6 aprovados, 78 asserções | [JUnit com caminhos relativos](testes/academic-b027617.xml) |
| GitHub Actions | Revisão local do workflow de `b027617` | Aguardando execução remota | [Definição do workflow](../../.github/workflows/academic-tests.yml) |

O [índice das execuções](testes/README.md) identifica ambiente, saída e JUnit por versão. As [figuras](testes/figuras/README.md) explicam os cenários e o processo de automação.

As duas linhas locais repetem os [mesmos seis cenários](../09-testes.md). Para reproduzir, consulte o [guia de execução](../../README.md#executar-os-seis-testes-acadêmicos). A [matriz](../10-rastreabilidade.md) indica as condições examinadas em cada requisito.

## Conferência após a integração dos materiais

No diretório de trabalho baseado em `b027617`, o Pint passou em modo de verificação e a repetição da suíte retornou código 0, com 6 testes, 78 asserções, zero erros, falhas ou casos ignorados e 1,024635 s no JUnit temporário. Os seis métodos e suas contagens de asserções coincidiram com ambos os relatórios preservados. Esta conferência local avaliou a suíte e a configuração do workflow. O envio de artefatos requer confirmação no GitHub.

## Verificações técnicas anteriores

- O [registro de 12/12/2026](historico-2026-12-12.md) preserva o levantamento de PostgreSQL, a compilação, a auditoria de dependências e as verificações de autorização. Na ocasião, `Unit` e `Feature` somaram 788 testes e 7.339 asserções. A seleção de 225 testes após a revisão de autorização é uma execução independente.
- Na [correção do catálogo](../12-uso-de-ia.md), o snapshot de domingo continha 10 produtos e a oferta estruturada do painel estava vazia. A carga acadêmica passou a oferecer 32 produtos no domingo. O registro distingue a verificação em navegador das simulações de Conversas e Caixa em transação revertida.

Essas observações pertencem às respectivas revisões. Na consolidação documental de `b027617`, a execução do PHPUnit ficou restrita a `Academic`.

## O que ainda requer evidência

O resultado local não avalia impressão física, usabilidade, qualidade de respostas externas, entrega de mensagens ou concorrência no PostgreSQL. A [galeria](../assets/capturas/README.md) identifica as capturas a refazer. Os [diagramas revisados](../diagramas/README.md) estão disponíveis para a revisão institucional. Permanecem pendentes a autorização dos materiais comerciais, as comprovações individuais complementares e a primeira execução remota.
