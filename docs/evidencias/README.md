# Evidências de validação

Na [execução da main](https://github.com/liloramos/Vertice/actions/runs/49259768090), o Vértice passou nos seis cenários acadêmicos com 78 asserções, zero erros, zero falhas e zero casos ignorados. O [relatório JUnit](testes/github-actions/49259768090/resultado-academico.xml) identifica os métodos executados e o total de asserções por caso.

| Material | Finalidade |
|---|---|
| [Execuções locais e remotas](testes/README.md) | Comparar os resultados por versão e consultar os logs, os XMLs e as telas do GitHub Actions. |
| [Descrição dos testes](../09-testes.md) e [figuras](testes/figuras/README.md) | Entender os dados de entrada, as ações e as condições verificadas. |
| [Matriz de rastreabilidade](../10-rastreabilidade.md) | Identificar os requisitos associados a cada cenário e as verificações complementares. |
| [Galeria do sistema](../assets/capturas/README.md) | Acompanhar exemplos de atendimento, pedidos, comanda e conferência financeira. |
| [Validação técnica de 12/12/2026](historico-2026-12-12.md) | Consultar os resultados de Unit e Feature, da compilação e das verificações de autorização e catálogo. |

## Validação do catálogo

No domingo, o resumo operacional retornava 10 produtos, enquanto o cardápio estruturado usado pelo painel retornava uma lista vazia. Com o complemento da [carga acadêmica](../../backend/database/seeders/AcademicMenuSeeder.php), a oferta de domingo passou a 32 produtos. A validação abrangeu os sete dias da semana, a composição de um item e a prévia da comanda no navegador. Em Conversas e Caixa, os fluxos foram simulados em uma transação revertida.

## Alcance dos resultados

As execuções locais e remotas repetem a mesma suíte. As contagens de regressão técnica pertencem a conjuntos de testes diferentes. A avaliação acadêmica não mede a usabilidade em campo, o funcionamento de impressoras físicas, a concorrência em PostgreSQL nem a qualidade dos serviços externos de mensagens, mapas e IA.
