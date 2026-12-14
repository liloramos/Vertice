# 12. Declaração de uso de inteligência artificial

Utilizamos **ChatGPT e Codex, da OpenAI**, no desenvolvimento do Vértice e na elaboração da documentação acadêmica. O apoio incluiu a geração e a revisão de código, testes e textos. Definimos o problema, os requisitos, os limites da automação e os critérios de avaliação. A responsabilidade pelas decisões técnicas e pelo conteúdo apresentado é nossa.

## Ferramentas e finalidades

| Atividade | Uso das ferramentas |
|---|---|
| Engenharia de requisitos e modelagem | Utilizamos o ChatGPT para organizar regras e requisitos, discutir atores e processos e preparar a modelagem. Com o Codex, relacionamos os identificadores às rotas, aos serviços e aos testes e conferimos as relações do DER com o dicionário de dados. |
| Arquitetura e desenvolvimento | Discutimos alternativas de integração, divisão de responsabilidades e persistência com o ChatGPT. Usamos o Codex para ler e modificar código, refatorar trechos e executar comandos no ambiente de desenvolvimento. |
| Diagnóstico e correção | Analisamos falhas de instalação, autorização e disponibilidade do catálogo. Comparamos as hipóteses com respostas HTTP, consultas de disponibilidade e testes de regressão. |
| Testes | Usamos IA para elaborar cenários, discutir dados de teste e revisar asserções. Os seis casos acadêmicos tiveram desenvolvimento assistido, revisão humana e execução individual e conjunta pela equipe. Também executamos a suíte no GitHub Actions. |
| Documentação | Utilizamos as ferramentas na organização, redação e revisão dos textos, na preparação da matriz e na integração das figuras e dos relatórios. |

## Registro de utilização

Os identificadores abaixo vinculam as decisões de preparação do ambiente e de modelagem aos respectivos registros de uso do ChatGPT.

| Registro | Data | Problema | Decisão e resultado |
|---|---|---|---|
| IA-ENV-001 | 11/12/2026 | Falha do npm envolvendo `minipass-flush` e `cacache` | A renomeação de uma dependência interna não resolveu o problema. Selecionamos Node 22.20.0 na sessão, verificamos o cache e instalamos 161 pacotes com npm 11.6.2. |
| IA-ENV-002 | 11/12/2026 | Falha de `db:show` | Verificamos a extensão `intl` do PHP e repetimos o comando após a orientação sobre sua habilitação. |
| IA-ENV-003 | 11/12/2026 | Isolamento dos dados acadêmicos | Configuramos um banco PostgreSQL exclusivo para a demonstração e executamos as migrações. O esquema reuniu 66 tabelas. |
| IA-SEC-001 | 12/12/2026, diagnóstico de 11/12 | Dependências do frontend | Analisamos 18 ocorrências, uma crítica. A atualização das dependências e a nova verificação integram os [resultados técnicos](evidencias/historico-2026-12-12.md). |
| IA-DAT-001 | 12/12/2026 | Dependências entre as cargas de dados | Planejamos a sequência de criação da base, catálogo e horários. A ordem de execução está no [AcademicDemoSeeder](../backend/database/seeders/AcademicDemoSeeder.php). |
| IA-ARC-001 | 12/12/2026 | Tamanho do pacote do frontend | Analisamos a compilação de 1.846 módulos em 7,51 s. Mantivemos a organização do pacote nessa versão, com o aviso de tamanho registrado. |
| IA-DOC-001 | 12/12/2026 | Especificação e modelagem | Organizamos os 60 identificadores, a estrutura da documentação e os primeiros esboços dos [diagramas](diagramas/README.md). |

## Desenvolvimento e validação com o Codex

| Etapa | Aplicação e verificação |
|---|---|
| Consolidação de 12 e 13/12/2026 · `e9656cd` | Aplicamos a identidade do Vértice ao [login](../frontend/src/features/auth/LoginPage.tsx), à navegação e à [comanda](../backend/resources/views/printing/order-ticket.blade.php). Revisamos a configuração de acesso e a carga demonstrativa, atualizamos dependências e corrigimos a incompatibilidade dos tipos gerados para o redirecionamento da interface auxiliar. A execução de Unit e Feature atingiu 788 testes e 7.339 asserções. |
| Autorização · 12 e 13/12/2026 · `e9656cd` | Revisamos a seleção da empresa e a autorização de acesso a recursos vinculados. Dois casos de regressão em [RolePermissionTest](../backend/tests/Feature/Auth/RolePermissionTest.php) exercitam contas sem vínculo e limites do acesso administrativo. |
| Catálogo de domingo · 14/12/2026 · `3e3d409` | Identificamos uma divergência entre os 10 produtos do resumo operacional e a lista vazia que o cardápio do dia entregava ao painel. Ajustamos a [carga acadêmica](../backend/database/seeders/AcademicMenuSeeder.php), as consultas e a seleção de itens. A oferta de domingo passou a 32 produtos. Conferimos os sete dias e a prévia no navegador. Em Conversas e Caixa, os fluxos foram simulados em uma transação revertida. Acrescentamos duas regressões em [MenuCatalogTest](../backend/tests/Feature/Menu/MenuCatalogTest.php). |
| Testes e integração contínua · 14/12/2026 · `8a2cf28` e `b027617` | Revisamos a correspondência dos cenários com o código, os dados e as asserções. Utilizamos o Codex para executar Pint e PHPUnit e conferir a configuração do workflow. |
| Modelagem e evidências · 14/12/2026 · `04c2f21` | Organizamos as pranchas, selecionamos 16 capturas demonstrativas e identificamos o formato SVG das sete figuras explicativas. Preparamos cópias dos relatórios locais com caminhos relativos e incluímos a publicação dos artefatos no GitHub Actions. |
| Revisão de 14/12/2026 após o [PR #1](https://github.com/liloramos/Vertice/pull/1) | Utilizamos o Codex para revisar a redação, integrar os [relatórios remotos](evidencias/testes/README.md), conferir a matriz e verificar os links e as referências de imagens. |

## Inteligência artificial no produto

O copiloto integrado ao Vértice analisa mensagens e sugere respostas ou ações. A política de autorização do sistema limita o que a automação pode executar. Quando a análise exige intervenção, a conversa pode ser assumida por um funcionário.

No [CT-ACA-006](09-testes.md#ct-aca-006), simulamos o resultado inseguro da análise e exercitamos os serviços de decisão, alerta e transferência. Esse experimento avalia a continuidade do atendimento humano. A qualidade das respostas de modelos externos está fora do seu escopo.
