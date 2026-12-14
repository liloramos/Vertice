# 12. Declaração e trilha de uso de inteligência artificial

## Desenvolvimento assistido

A equipe declara o uso de ChatGPT em diagnóstico, compreensão e geração de código, revisão e refatoração, análise arquitetural, avaliação de alternativas e decisões estratégicas, engenharia de requisitos, modelagem, planejamento, elaboração e revisão de testes e documentação. Codex participou de sessões de desenvolvimento assistido. Nesta consolidação, o agente leu o código, produziu alterações em arquivos, executou comandos e redigiu a documentação acadêmica.

A equipe definiu o problema, forneceu a referência de requisitos e os limites da entrega, preparou o ambiente inicial e reservou para implementação humana os seis testes acadêmicos. O texto desta versão foi produzido com apoio direto de IA. A revisão, a aceitação técnica e a defesa das decisões cabem à equipe. A redação deste registro não equivale a uma revisão humana já concluída.

## Registros fornecidos pela equipe

As sete entradas provêm do registro preparatório de uso de IA da equipe. Os resultados a seguir são relatos anteriores. Não há identificação individual do executor em todas as entradas.

| Registro | Data informada | Ferramenta e problema | Decisão, tentativa e evidência relatada |
|---|---|---|---|
| IA-ENV-001 | 11/12/2026 | ChatGPT, falha npm em minipass-flush e cacache | Renomear dependência interna não resolveu. O uso de Node 22.20.0 apenas na sessão permitiu verificar o cache e instalar 161 pacotes com npm 11.6.2. Execução humana. |
| IA-ENV-002 | 11/12/2026 | ChatGPT, erro de `db:show` | Orientação para habilitar `intl`. A equipe verificou a extensão e repetiu o comando. |
| IA-ENV-003 | 11/12/2026 | ChatGPT, separação da base acadêmica | Orientação para criar a conexão PostgreSQL exclusiva e executar migrações. A equipe informou 66 tabelas. |
| IA-SEC-001 | 12/12/2026, registro local de 11/12 | ChatGPT, auditoria frontend | Análise inicial de 18 ocorrências, uma crítica. A correção foi executada na consolidação posterior. |
| IA-DAT-001 | 12/12/2026 | ChatGPT, dependência dos seeders | Proposta de sequência para base, catálogo e horários. O registro original não confirmava a execução. |
| IA-ARC-001 | 12/12/2026 | ChatGPT, análise da compilação | Relato de 1.846 módulos em 7,51 s. A divisão do pacote foi adiada após o aviso de tamanho. |
| IA-DOC-001 | 12/12/2026 | ChatGPT, preparação da documentação | Extração dos 60 identificadores, estrutura proposta e rascunhos de modelagem. As figuras aguardam os modelos do professor. |

## Consolidação de 12/12/2026

O Codex trabalhou sobre a base `af346ef` com a importação já preparada no índice. Não foi criado commit de consolidação. Os caminhos abaixo permitem revisar o trabalho assistido.

| Atividade do agente | Alterações e limites |
|---|---|
| Diagnóstico e planejamento | Conferência da importação, levantamento das rotas, validação da configuração sem publicar valores e verificação de integridade do backup antes da retirada dos documentos internos. |
| Código e refatoração localizada | Identidade em [login](../frontend/src/features/auth/LoginPage.tsx), navegação e [comanda](../backend/resources/views/printing/order-ticket.blade.php). Remoção da senha do cliente, revisão de exemplos, proteção da carga e geração do [seeder acadêmico](../backend/database/seeders/AcademicDemoSeeder.php). |
| Dependências e decisões | Atualização compatível de dois lockfiles npm e atualização dirigida do Composer. A simulação inicial propôs reduzir a versão principal de um componente Symfony. A execução foi ajustada para manter o serializer na série 8. |
| Validação e correção | A primeira instalação npm auxiliar não conciliou dependências de `@emnapi`. Foi necessário gerar o lockfile novamente. Houve tentativas prematuras durante a geração do autoload. A execução técnica inicial encontrou quatro divergências e esgotou memória. O agente alinhou dados fictícios, formato do logotipo e configuração de teste. A repetição técnica terminou com 788 testes aprovados e 7.339 asserções. Também corrigiu a incompatibilidade de tipos no redirecionamento auxiliar e verificou o proxy local. |
| Testes e documentação | Revisão da suíte técnica existente, configuração de isolamento, escrita dos roteiros, [matriz](10-rastreabilidade.md) e levantamento textual para figuras. Os corpos e as asserções dos CT acadêmicos não foram gerados. |

Os [resultados observados](evidencias/README.md) distinguem tentativas e execução final. Diagnósticos históricos de duplicidade de pagamento e revisão humana não têm trilha de autoria suficientemente detalhada para atribuir sessões ou decisões específicas. A equipe deve revisar esta declaração e transpor a identificação das ferramentas e finalidades para o Documento de Especificação conforme orientação do PFC. O documento institucional permaneceu inalterado.

## Revisão final

O Codex revisou a seleção de empresa, corrigiu controles de autorização, acrescentou duas regressões técnicas em [RolePermissionTest](../backend/tests/Feature/Auth/RolePermissionTest.php) e comparou o auditor legado com o catálogo em uma transação de leitura. Também conferiu a matriz, os vínculos relativos, os arquivos preparados para o Git e o pacote de revisão. Os seis roteiros acadêmicos continuam reservados à implementação humana.

## Catálogo da demonstração em 14/12/2026

O Codex reproduziu o bloqueio de domingo no PostgreSQL local. O snapshot retornava 10 produtos, mas o painel substituía a lista pelo cardápio do dia, que retornava zero. A [carga acadêmica](../backend/database/seeders/AcademicMenuSeeder.php) passou a oferecer 32 produtos aos domingos com a grade de segunda-feira. O agente alinhou a consulta do snapshot às escalas e liberações diárias, corrigiu o resumo do item e bloqueou a confirmação com catálogo vazio.

O agente conferiu os sete dias, validou o item e a prévia no navegador e simulou os fluxos de Conversas e Caixa em uma transação revertida. Acrescentou duas regressões técnicas em [MenuCatalogTest](../backend/tests/Feature/Menu/MenuCatalogTest.php). Os seis testes acadêmicos permanecem a cargo da equipe.

## IA integrada ao produto

O copiloto processa contexto de conversa e produz uma análise sujeita a regras de autoridade. O sistema pode pedir esclarecimento ou indicar revisão humana. O provedor configurado nesta demonstração é simulado. As verificações locais não medem qualidade de respostas de modelos externos. Essa integração é distinta das ferramentas usadas para construir e documentar o software.
