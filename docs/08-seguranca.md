# 08. Segurança e isolamento

O Vértice decide o acesso a uma operação a partir da sessão, do perfil do usuário e da empresa à qual pertence o recurso. O servidor aplica essas verificações mesmo quando a interface oculta uma ação.

## Autenticação e autorização

O painel usa cookies de sessão e proteção CSRF. No login, o Laravel verifica as credenciais e o estado da conta e regenera a sessão. Ao sair, invalida a sessão e renova o token CSRF. O [CT-ACA-001](09-testes.md#ct-aca-001) cobre o acesso válido, a consulta de sessão, a saída e a tentativa com senha incorreta.

Os [middlewares](../backend/app/Http/Middleware) aplicam as exigências de cada rota. A [relação de rotas e permissões](especificacao/rotas.md) permite comparar operações com efeitos diferentes. A confirmação financeira passa pelos controles de autenticação e conta ativa do painel. A anulação de um recebimento tem controles adicionais. O teste de idempotência avalia a repetição da confirmação e não cobre todas as combinações de perfil e ação financeira.

## Isolamento entre empresas

O [resolvedor de empresa](../backend/app/Http/Controllers/Api/Concerns/ResolvesOperationalCompany.php) determina o contexto operacional de cada requisição.

| Situação da conta | Acesso |
|---|---|
| Usuário vinculado, inclusive superadministrador | Opera na própria empresa, de acordo com o perfil e as permissões. A edição dos dados da empresa exige vínculo. |
| `super_admin` sem vínculo | Pode selecionar a empresa pelo identificador textual (`slug`) ou utilizar a empresa padrão. |
| Outra conta ativa sem vínculo | Recebe 403 ao solicitar o contexto operacional. O perfil pessoal e a saída da sessão continuam disponíveis. |

Uma consulta de conversa compara a empresa do recurso com a empresa da sessão. O [CT-ACA-002](09-testes.md#ct-aca-002) verifica que a consulta pelo identificador de outra empresa retorna 404 sem expor o conteúdo da conversa.

Nas rotas auxiliares de automação, impressão e estado das integrações, [EnsureCompanyAccess](../backend/app/Http/Middleware/EnsureCompanyAccess.php) verifica o vínculo com pedidos, vias, conversas e sugestões. As permissões específicas continuam aplicáveis.

## Credenciais e variáveis de ambiente

Os arquivos de exemplo do [backend](../backend/.env.example) e do [frontend](../frontend/.env.example) documentam a configuração. Cada instalação mantém suas credenciais fora do controle de versão. O frontend só deve receber valores que possam ser públicos, pois as variáveis expostas pelo Vite chegam ao navegador.

| Área | Configuração da demonstração local |
|---|---|
| Aplicação | `APP_ENV=local`, chave `APP_KEY` exclusiva e serviços acessíveis pela interface de rede local `127.0.0.1`. |
| Dados | `DB_CONNECTION=pgsql`, `DB_DATABASE=vertice_tcc`, `DB_HOST=127.0.0.1` e porta da instância acadêmica. Manter `DB_URL` sem valor e usar credenciais exclusivas para a base. |
| Dados de exemplo | `DEMO_DATA_ENABLED=true` permite exibir clientes e conversas fictícios. A [carga inicial](../backend/database/seeders/AcademicDemoSeeder.php) verifica o ambiente, os provedores e as tabelas operacionais. |
| Integrações | `WHATSAPP_PROVIDER`, `AI_PROVIDER`, `AI_COPILOT_PROVIDER` e `DELIVERY_MAPS_PROVIDER` em `fake`. Impressão por `PRINTING_PROVIDER=browser` e e-mail por `MAIL_MAILER=array` ou `log`. |
| Automação | `AI_ALLOW_AUTO_SEND=false` e `AI_COPILOT_ACT_SAFE_ENABLED=false`. Manter as chaves de IA, mapas, Meta e suporte externo vazias. O assistente interno consulta a presença da chave OpenAI independentemente do provedor do copiloto. |
| Navegador | `VITE_API_BASE_URL` e `VITE_DELIVERY_GOOGLE_BROWSER_API_KEY` vazios. Manter `VITE_ENABLE_MOCK_FALLBACK` desativado para que o painel use a API local. |

A carga de acessos aceita uma senha de demonstração informada de forma interativa ou pela variável de processo `VERTICE_DEMO_PASSWORD`. O [guia de instalação](../README.md#instalação-local-do-painel) descreve a criação dos perfis e a atualização de senhas no ambiente acadêmico.

## Proteção de dados

Conversas, endereços, comprovantes, arquivos de mídia e comandas podem conter dados pessoais. A autorização de cada recurso precisa ser aplicada também na consulta de anexos e na geração de vias. Na demonstração, utilizamos clientes fictícios e exemplos de venda. Os relatórios de teste locais usam caminhos relativos para evitar a identificação do ambiente pessoal.

## Isolamento dos testes

O [PHPUnit](../backend/phpunit.xml) força `APP_ENV=testing`, SQLite em memória, `DB_URL` vazia e cache e sessão em memória. A suíte usa um caminho próprio para o cache de configuração. A [proteção do banco](../backend/tests/Support/TestDatabaseSafetyGuard.php) verifica o ambiente antes da inicialização e a conexão resolvida pela aplicação. A [classe base](../backend/tests/TestCase.php) impede requisições externas sem simulação pelo cliente HTTP do Laravel.

No [GitHub Actions](../.github/workflows/academic-tests.yml), cada execução gera uma chave temporária e utiliza os provedores simulados. O job tem permissão de leitura do conteúdo do repositório. Os [resultados](evidencias/testes/README.md) cobrem o comportamento da aplicação nas condições de teste. Bloqueios concorrentes em PostgreSQL e o comportamento dos serviços externos exigem ambientes próprios de validação.
