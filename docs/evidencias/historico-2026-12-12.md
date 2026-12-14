# Validação técnica de 12/12/2026

Durante a integração da base operacional `a817d8d` à versão acadêmica `af346ef`, avaliamos a instalação, o isolamento, o catálogo e as operações do backend. Essa etapa antecedeu a inclusão da [suíte Academic](testes/README.md) em 14/12/2026.

## Testes de regressão

Executamos `php -d memory_limit=512M vendor/bin/phpunit --testsuite Unit,Feature` em SQLite em memória, com integrações simuladas. O processo terminou com código zero.

| Suíte | Testes aprovados | Asserções | Falhas | Erros | Ignorados |
|---|---:|---:|---:|---:|---:|
| Unit | 12 | 25 | 0 | 0 | 0 |
| Feature | 776 | 7.314 | 0 | 0 | 0 |
| **Total** | **788** | **7.339** | **0** | **0** | **0** |

A primeira execução interrompida pelo limite de memória chegou a 707 testes, com quatro falhas. Ajustamos dois exemplos de telefone, o formato do logotipo da comanda e a visibilidade dos dados demonstrativos. O limite de 512 MB foi aplicado somente ao processo de teste.

Após a revisão de autorização, repetimos uma seleção de 225 testes em 22 classes, com 2.156 asserções e nenhuma falha. Os casos de [RolePermissionTest](../../backend/tests/Feature/Auth/RolePermissionTest.php) verificaram o acesso de contas sem vínculo, a seleção de empresa pelo superadministrador global e a restrição aplicada ao administrador vinculado. Essa seleção se sobrepõe à suíte de regressão.

## Ambiente e persistência

| Área | Resultado |
|---|---|
| Backend | PHP 8.4.13 com `intl`, `pdo_pgsql` e `pdo_sqlite`. O Composer validou a configuração e os requisitos da plataforma. |
| Banco acadêmico | PostgreSQL 18.4 com 81 migrações aplicadas, 66 tabelas e 160 chaves estrangeiras no [esquema público](../especificacao/dados.md). |
| Integrações | WhatsApp, IA, copiloto e mapas com provedores simulados. O envio automático e a política de ação automática estavam desativados. |
| Carga inicial | A carga criou uma empresa, três usuários, um cliente, uma conversa, 37 produtos e uma conta simulada. Pedidos e pagamentos estavam vazios. Uma segunda execução foi recusada pela proteção contra sobreposição. |
| Sessão e interface | O painel e o Laravel responderam nas portas 5173 e 8000. O fluxo de CSRF, login, sessão, consultas de operação e logout retornou 200. Sem autenticação, a consulta de sessão retornou 401. |

## Disponibilidade do catálogo

O [comando de auditoria de cardápio](../../backend/app/Console/Commands/MenuAuditCommand.php) retornou código 1, com seis divergências críticas e cinco avisos. O comando compara opções simples, vínculos semanais antigos e preços de referência. O [serviço de cardápio diário](../../backend/app/Services/Menu/DailyStructuredMenuService.php) também considera grupos de componentes e a seleção da data.

| Ponto de comparação | Resultado na carga acadêmica |
|---|---|
| Carnes e saladas | Os grupos de carne de N5 e N8 possuíam três e quatro componentes, respectivamente. A salada da casa de N5 tinha duas opções. |
| Preço de N9 | O valor diferia da referência antiga. Os preços-base dos produtos coincidiam com os do catálogo estruturado. |
| Distribuição semanal | Havia vínculos ativos em seis dias. O domingo aparecia sem serviço, o que impedia a montagem de pedidos nessa data. |

Os cinco avisos diziam respeito às duas modalidades de bebida em lata, aos sabores de suco, à feijoada genérica e à coexistência de bebidas e variantes. O catálogo estruturado tinha 17 bebidas e quatro apresentações de feijoada aos sábados. Esses avisos dependem da política comercial de cada estabelecimento.

Em 14/12/2026, o commit `3e3d409` corrigiu a oferta de domingo na demonstração. A [validação posterior](README.md#validação-do-catálogo) registrou 32 produtos disponíveis nesse dia.

## Dependências e compilação

Utilizamos Node 22.20.0 e npm 11.6.2. Atualizamos os arquivos de dependências e repetimos as verificações com as versões disponíveis em 12/12/2026.

| Componente | Resultado inicial | Resultado após os ajustes |
|---|---|---|
| Painel React | 18 ocorrências no npm, uma crítica, sete altas e dez moderadas. | `npm audit` e `npm audit --omit=dev` sem ocorrências. Lint, build e os cinco testes de `deliveryErrorMessage.test.ts` passaram. |
| Interface Inertia | 19 ocorrências, três críticas, oito altas e oito moderadas. | As duas verificações do npm passaram, assim como a compilação e a checagem de tipos. |
| Backend PHP | 143 avisos do Composer em 18 pacotes. | Atualização do Laravel 13.12.0 para 13.46.0. A nova execução de `composer audit --locked` terminou sem avisos ou pacotes abandonados. |

A atualização do framework exigiu um ajuste no redirecionamento de [configurações](../../backend/routes/settings.php) para manter a compatibilidade com os tipos gerados pelo Wayfinder. O build do painel produziu um pacote JavaScript de aproximadamente 1.086 kB após minificação, acima do limite de aviso de 500 kB. Os resultados de dependências correspondem às versões e à data desta execução.
