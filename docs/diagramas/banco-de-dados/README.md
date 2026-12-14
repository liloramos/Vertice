# Banco de dados

O [DER físico revisado em Draw.io](DER_Fisico_Vertice_Revisado.drawio) contém a prancha integral e 11 recortes. A estrutura descrita no [dicionário de dados](dicionario_dados.md) tem 66 tabelas, 909 colunas e 160 chaves estrangeiras. Na integração, os identificadores das colunas e os pares de referência do DER completo foram comparados com os dois CSVs. A verificação usou os arquivos fornecidos, sem consultar o banco.

- [Dicionário de colunas em CSV](dicionario_colunas.csv) e [relacionamentos em CSV](relacionamentos.csv), com separador `;` e codificação UTF-8.
- [Inventário físico anterior](../../especificacao/dados.md) e [contexto das migrações](../../06-banco-de-dados.md).

O MER apresenta os conceitos do domínio. Para inspecionar o DER integral, amplie o SVG. Para leitura em página, prefira os recortes por domínio, que incluem referências a outras áreas. A prancha completa foi fornecida em SVG e Draw.io. As linhas ortogonais podem compartilhar trechos ou cruzar outras relações.

Na notação física, PK indica chave primária, FK indica chave estrangeira, UQ indica unicidade simples e NN indica campo obrigatório. As cardinalidades refletem restrições físicas. As regras da aplicação podem impor condições adicionais.

[Índice de diagramas](../README.md) · [MER no conjunto acadêmico](../Vertice_Diagramas_Academicos.drawio)

| Figura | Visualização | Fonte adicional |
|---|---|---|
| 01 MER conceitual revisado | [SVG](01-mer-conceitual-revisado.svg) · [PNG](01-mer-conceitual-revisado.png) | — |
| DER físico completo | [SVG](00-der-completo.svg) | [DER](DER_Fisico_Vertice_Revisado.drawio) |
| Empresa e configurações | [SVG](01-empresa.svg) · [PNG](01-empresa.png) | [DER](DER_Fisico_Vertice_Revisado.drawio) |
| Autenticação e autorização | [SVG](02-acesso.svg) · [PNG](02-acesso.png) | [DER](DER_Fisico_Vertice_Revisado.drawio) |
| CRM e atendimento | [SVG](03-crm.svg) · [PNG](03-crm.png) | [DER](DER_Fisico_Vertice_Revisado.drawio) |
| Inteligência artificial e WhatsApp | [SVG](04-automacao.svg) · [PNG](04-automacao.png) | [DER](DER_Fisico_Vertice_Revisado.drawio) |
| Catálogo e composição de produtos | [SVG](05-catalogo.svg) · [PNG](05-catalogo.png) | [DER](DER_Fisico_Vertice_Revisado.drawio) |
| Cardápio semanal e disponibilidade | [SVG](06-cardapio.svg) · [PNG](06-cardapio.png) | [DER](DER_Fisico_Vertice_Revisado.drawio) |
| Pedidos e vendas | [SVG](07-pedidos.svg) · [PNG](07-pedidos.png) | [DER](DER_Fisico_Vertice_Revisado.drawio) |
| Pagamentos e crédito | [SVG](08-financeiro.svg) · [PNG](08-financeiro.png) | [DER](DER_Fisico_Vertice_Revisado.drawio) |
| Entregas e endereços | [SVG](09-entrega.svg) · [PNG](09-entrega.png) | [DER](DER_Fisico_Vertice_Revisado.drawio) |
| Comandas e impressão | [SVG](10-impressao.svg) · [PNG](10-impressao.png) | [DER](DER_Fisico_Vertice_Revisado.drawio) |
| Infraestrutura do Laravel | [SVG](11-infraestrutura.svg) · [PNG](11-infraestrutura.png) | [DER](DER_Fisico_Vertice_Revisado.drawio) |
