# Relatório consolidado das validações do Vértice

Verificação local em 12/12/2026, Windows, branch `feature/sync-restaurant-crm`. A base Git era `af346ef` com importação de origem `a817d8d` já no índice. A revisão final foi realizada antes do commit. As seções indicam o que foi medido durante a consolidação e o que foi repetido após a correção de autorização.

## Revisão final de autorização

O resolvedor de empresa permitia que contas sem vínculo recebessem um contexto operacional sem verificar o papel global. Rotas auxiliares de impressão e automação também precisavam verificar a propriedade dos recursos. A revisão restringiu a seleção de empresa ao superadministrador global. Contas vinculadas continuam na própria empresa. O perfil pessoal e a saída da sessão permanecem disponíveis a usuários ativos sem vínculo.

Foram acrescentadas duas regressões técnicas em `RolePermissionTest`. Elas verificam a negativa para contas sem vínculo, a seleção autorizada do superadministrador global e a restrição de um administrador vinculado em operações de outra empresa. Também foram revistos o acesso a avatares, os dados da empresa e a verificação da integração. A documentação da API passou a identificar o middleware `EnsureCompanyAccess` em 15 rotas auxiliares.

| Verificação após a correção | Resultado |
|---|---|
| PHPUnit com SQLite em memória e integrações simuladas | 225 testes aprovados em 22 classes, 2.156 asserções, zero erros, falhas ou casos ignorados. |
| Escopo da repetição | Autenticação, papéis, contas, clientes, gestão de usuários, painel, catálogo, configurações, pedidos, caixa, pagamentos, impressão, entregas, atendimento, suporte e integração simulada. |
| Suíte Academic | Zero testes descobertos. A execução vazia não equivale a aprovação. |
| Rastreabilidade | 20 RNE, 30 RF e 10 RNF, sem lacunas ou duplicações. As 60 linhas apontam para código e testes técnicos. Foram conferidas 59 referências a rotas e uma a serviço interno. Isso não comprova cobertura integral. |
| Documentação | 588 links relativos conferidos na árvore completa. Ações e middlewares de 165 entradas comparados com o inventário de rotas do Laravel. O recorte de revisão depende do repositório para abrir referências a arquivos externos ao pacote. |
| Exclusões do Git | 31 caminhos de verificação ignorados. As configurações de exemplo foram mantidas sem credenciais. |

A revisão final repetiu uma seleção dirigida. O resultado integral da etapa anterior está identificado mais adiante e não deve ser somado a esta execução.

## Revisão do conteúdo para entrega

A importação inicial e as alterações de saneamento precisam compor um único commit local. O conjunto revisado inclui as exclusões, as configurações de exemplo, os novos arquivos acadêmicos e as correções de autorização. Não há autorização de publicação nesta etapa.

| Arquivo em `ac300be` | Variável | Natureza | Reutilização |
|---|---|---|---|
| `.env` na raiz | `DB_PASSWORD` | Senha de banco de dados | Nenhuma evidência nos arquivos e no histórico locais examinados. |

## Ambiente e dados

| Verificação | Resultado observado |
|---|---|
| PHP e extensões | PHP 8.4.13 com `intl`, `pdo_pgsql` e `pdo_sqlite`. `composer validate --no-check-publish` e `composer check-platform-reqs` concluídos com sucesso. |
| Banco | PostgreSQL 18.4, base local exclusiva. `php artisan migrate:status` registrou 81 migrações executadas. O [catálogo](../especificacao/dados.md) identifica 66 tabelas e 160 referências no esquema público. |
| Isolamento | WhatsApp, IA, copiloto e mapas resolvidos como `fake`. Envio automático e ACT_SAFE desligados. O teste de configuração do PHPUnit passou com três asserções e confirmou SQLite em memória. |
| Carga | Antes da carga, oito tabelas operacionais consultadas estavam vazias. `AcademicDemoSeeder` criou uma empresa, três usuários, um cliente, uma conversa, 37 produtos e uma conta simulada. Pedidos e pagamentos ficaram vazios. Uma segunda chamada foi recusada pela proteção contra sobreposição. |
| HTTP local | Em servidor temporário em 127.0.0.1, houve resposta 200 para CSRF, login de gerente, sessão, visão operacional, catálogo, conversas, pedidos, financeiro e logout. A sessão devolveu a empresa esperada. O servidor foi encerrado. |

Também foram verificados os endereços do README. As páginas iniciais em 5173 e 8000, o módulo de entrada React, os dois SVGs do painel e a obtenção de CSRF pelo proxy do Vite responderam 200. A consulta de sessão sem autenticação respondeu 401, como esperado. Os processos temporários foram encerrados.

A senha aleatória utilizada na carga não foi publicada. Para novo acesso, siga a orientação sobre `UserAccessSeeder` no [README](../../README.md). A consulta HTTP não exercitou compra, impressão física nem fornecedores externos.

## Catálogo de demonstração

O comando de leitura `php artisan menu:audit --format=json` retornou código 1, com seis divergências críticas e cinco itens que requerem confirmação. A [auditoria legada](../../backend/app/Console/Commands/MenuAuditCommand.php) usa opções simples, vínculos semanais antigos e valores fixados em `officialProducts`. Ela não examina todos os vínculos da [estrutura diária](../../backend/app/Services/Menu/DailyStructuredMenuService.php).

| Sinal do comando | Contraprova na base acadêmica |
|---|---|
| Dois grupos de carne ausentes e duas opções de salada indevidas | A tabela `product_option_groups` contém `carne` para N5 e N8 Casa. Em N5, o grupo `salada_casa` pertence a `house`. |
| Um preço divergente | A referência interna antiga diverge para N9. Os preços-base consultados para todo o catálogo de `SolRestaurantProductCatalogSeeder::catalog` coincidiram com a carga estruturada. |
| Ausência de distribuição por dia | Há vínculos ativos em seis dias em `weekly_menu_component_items`. O serviço diário retornou semana ativa para 12 e 14/12/2026 e dia sem serviço para 13/12/2026. |

Na revisão final, uma transação de leitura confirmou que os grupos de carne de N5 e N8 têm, respectivamente, três e quatro componentes. A salada da casa de N5 tem duas opções. A consulta diária de 14 a 20/12/2026 indicou serviço de segunda a sábado e nenhum serviço no domingo. As seis críticas se explicam pela divergência entre o auditor e o modelo em uso. Não se alteraram o catálogo nem a regra de preço para satisfazer o comando.

| Item que o auditor pede para confirmar | Evidência e classificação |
|---|---|
| Lata convencional | Registro genérico ativo com preço positivo e seis dias de serviço, previsto na configuração administrativa. Revisar se deve coexistir com as variantes. |
| Lata zero | Mesma situação de coexistência. O alerta é emitido por indicação fixa no auditor. |
| Suco | Produto estruturado com preço positivo e grupo de opções. A confirmação de sabores é comercial. |
| Feijoada | A referência genérica está inativa. O catálogo estruturado distingue quatro apresentações e a configuração administrativa prevê atendimento aos sábados. |
| Bebidas em geral | A regra sinaliza a mera presença de um dos itens genéricos. O catálogo estruturado contém 17 bebidas. A equipe deve confirmar a política de oferta. |

O comando continua retornando código 1. Nenhum dos cinco avisos, por si só, demonstra defeito funcional. A consulta de configuração não substitui a validação de todas as combinações de venda.

## Dependências e compilação

| Escopo | Antes | Depois |
|---|---|---|
| `frontend` | 18 ocorrências no npm, uma crítica, sete altas e dez moderadas. Sem dependências de desenvolvimento, zero. | `npm audit` e `npm audit --omit=dev` retornaram zero. Instalação limpa, lint e build concluídos. |
| `backend`, interface Inertia | 19 ocorrências no npm, três críticas, oito altas e oito moderadas. | As duas auditorias retornaram zero. Instalação limpa, build e `npm run types:check` concluídos. |
| `backend`, PHP | `composer audit --locked` listou 143 avisos em 18 pacotes. Laravel 13.12.0 na abertura. | Atualização direcionada no lockfile, Laravel 13.46.0. Nova auditoria sem avisos e sem pacotes abandonados. |

Com Node 22.20.0 e npm 11.6.2, foram feitas simulações com `npm audit fix --dry-run --ignore-scripts`, resolução compatível no lockfile e `npm ci --ignore-scripts`. No frontend, `cross-spawn` passou de 7.0.6 para 7.1.2 e Vite de 8.1.3 para 8.4.2. No backend, cross-spawn passou de 7.0.6 para 7.1.2 e Vite de 8.0.14 para 8.4.2. As duas árvores classificaram cross-spawn como crítico e Vite como alto. Os avisos incluíam tratamento de comandos no Windows e restrições de acesso no servidor de desenvolvimento. A auditoria é uma fotografia das bases consultadas.

A verificação sintática com `php -l` passou nos 35 arquivos PHP alterados ou criados examinados, excluindo templates Blade. O teste técnico de leitura do comando de auditoria passou em um caso com duas asserções. Ele verifica preservação dos registros e não certifica o catálogo.

O primeiro `npm ci` da interface auxiliar identificou versões inconsistentes de `@emnapi`. A nova resolução por `npm install --package-lock-only --ignore-scripts` corrigiu o problema. A atualização do framework adicionou o verbo QUERY ao redirecionamento de configurações, incompatível com os tipos gerados pelo Wayfinder. A rota de [configurações](../../backend/routes/settings.php) agora devolve o mesmo redirecionamento por função anônima, mantendo os métodos e o grupo de acesso. A verificação de tipos passou após a nova compilação.

O frontend passou nos cinco testes de `deliveryErrorMessage.test.ts` com o executor do Node. A correção do ciclo de foco no avatar eliminou o aviso de lint. O build ainda sinalizou um pacote JavaScript de aproximadamente 1.086 kB após minificação, acima do limite de aviso de 500 kB.

## Suítes de backend na consolidação anterior

As tentativas durante a reconstrução do autoload do Composer não chegaram à execução. O primeiro processamento técnico interrompido por memória registrou 707 testes, 703 aprovados e quatro falhas. As divergências envolviam dois exemplos de telefone, o formato do logotipo da comanda e a visibilidade dos registros de demonstração. A repetição dirigida, com o ponto de interrupção, passou em cinco testes e 70 asserções. A verificação adicional da página inicial e das configurações passou em 11 testes e 63 asserções. Esses subconjuntos não são somados à execução completa.

A execução completa de `php -d memory_limit=512M vendor/bin/phpunit --testsuite Unit,Feature` terminou com código zero. A alteração de memória valeu apenas para o processo. A conferência do relatório JUnit mostrou os resultados abaixo.

| Suíte técnica | Executados | Aprovados | Asserções | Falhas | Erros | Ignorados |
|---|---:|---:|---:|---:|---:|---:|
| Unit | 12 | 12 | 25 | 0 | 0 | 0 |
| Feature | 776 | 776 | 7.314 | 0 | 0 | 0 |
| **Total** | **788** | **788** | **7.339** | **0** | **0** | **0** |

A revisão do redirecionamento auxiliar e dos metadados da auditoria de cardápio ocorreu durante a execução completa. As verificações específicas desses arquivos foram repetidas separadamente. O relatório bruto não foi incorporado para evitar caminhos locais e dados de diagnóstico.

`php vendor/bin/phpunit --testsuite Academic` descobriu zero testes e executou zero asserções. Todos os [casos acadêmicos](../09-testes.md) estão pendentes de escrita e execução manual pela equipe.

## Pendências verificáveis

1. Implementar e executar CT-ACA-001 a CT-ACA-006. Registrar responsável, versão e evidência de cada resultado.
2. Revisar a separação entre confirmação e anulação financeira. Avaliar concorrência de pagamentos em PostgreSQL descartável.
3. Avaliar usabilidade, impressão física e cenários de integração externa em ambiente autorizado. Não foram produzidas capturas de tela.
4. Revisar a declaração de IA e complementar a comprovação de contribuições individuais. Produzir figuras somente após análise dos modelos do professor.
5. Antes de publicar, confirmar a situação de uma senha de banco anteriormente versionada, revisar dados históricos e a autorização de divulgação do catálogo herdado. A retirada de arquivos na árvore atual não modifica revisões antigas.
6. Avaliar divisão do pacote do frontend e manter auditorias de dependências atualizadas.
