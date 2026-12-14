# 08. Segurança e isolamento

## Antes de iniciar

As orientações abaixo descrevem uma instalação acadêmica nova e isolada. Instalações locais podem ter configurações diferentes. Não distribua cópias desses ambientes.

Use os exemplos versionados de [backend](../backend/.env.example) e [frontend](../frontend/.env.example). Guarde os valores reais apenas na configuração local ignorada. Em ambiente novo, gere a chave da aplicação e use credenciais exclusivas do PostgreSQL acadêmico.

| Controle | Configuração de demonstração |
|---|---|
| Contexto | `APP_ENV=local`, `APP_NAME="Vértice"`, `DB_CONNECTION=pgsql`, `DB_DATABASE=vertice_tcc`, `DB_HOST=127.0.0.1`. Deixe `DB_URL` ausente e use a porta da instância acadêmica. |
| Integrações | `WHATSAPP_PROVIDER`, `AI_PROVIDER`, `AI_COPILOT_PROVIDER` e `DELIVERY_MAPS_PROVIDER` iguais a `fake`. `PRINTING_PROVIDER=browser`. |
| Ações | `AI_ALLOW_AUTO_SEND=false` e `AI_COPILOT_ACT_SAFE_ENABLED=false`. Manter desativada a limpeza destrutiva de testes. |
| Rede e dados | Use loopback nas duas portas. Mantenha vazias as chaves de IA, Google, Meta e as configurações de suporte externo. Para e-mail, use `MAIL_MAILER=log` ou `array`. |
| Navegador | Deixe `VITE_API_BASE_URL` e `VITE_DELIVERY_GOOGLE_BROWSER_API_KEY` vazios e `VITE_ENABLE_MOCK_FALLBACK` desligado. Tudo que o Vite expõe ao cliente é público. |

Ative `DEMO_DATA_ENABLED=true` somente na demonstração para listar os clientes e conversas fictícios. O PHPUnit força o valor inicial falso.

O assistente de suporte interno consulta a presença da chave OpenAI em `SystemAssistantService`. Deixe-a vazia mesmo com o provedor de copiloto simulado para que o assistente use a resposta local.

O seeder principal de demonstração recusa os provedores externos e protege a carga inicial. `UserAccessSeeder` só permite contas em ambiente local ou de teste. A senha pode ser solicitada no terminal ou fornecida ao processo por `VERTICE_DEMO_PASSWORD`. Não grave esse valor em comandos versionados. O material público não inclui a senha usada na validação.

## Controles e limites

O painel depende de sessão, CSRF e usuário ativo. Permissões e papéis variam por rota. O controlador de conversas compara a empresa do recurso com a empresa resolvida. Arquivos e mídias requerem revisão própria de autorização. A rota de confirmação financeira tem `auth` e `active` no grupo do painel. As rotas de anulação declaram controles adicionais. A equipe deve validar a política de perfis para cada ação sensível antes de ampliar o uso.

O [resolvedor de empresa](../backend/app/Http/Controllers/Api/Concerns/ResolvesOperationalCompany.php) usa a empresa da conta vinculada, inclusive para o superadministrador vinculado. Somente um `super_admin` sem vínculo pode selecionar outra empresa por slug ou usar a empresa padrão. Os demais usuários sem vínculo recebem 403 no acesso operacional. O perfil pessoal e a saída da sessão continuam disponíveis. A edição dos dados da própria empresa exige vínculo.

As rotas auxiliares de automação, impressão e estado das integrações usam [EnsureCompanyAccess](../backend/app/Http/Middleware/EnsureCompanyAccess.php). Para uma conta vinculada, o middleware compara a empresa do pedido, da via, da conversa ou da sugestão com a da conta e responde 404 para um recurso alheio. Os controles de permissão continuam aplicáveis. A distinção entre superadministrador global e vinculado também vale para acesso a avatares de terceiros.

A impressão e os históricos podem carregar dados pessoais. Use clientes fictícios, comprovantes sintéticos e endereços de teste. Não publique logs, capturas de produção, consentimentos assinados, cópias de banco ou o backup documental. Uma auditoria por padrões não garante anonimização integral, nem permite concluir conformidade jurídica.

## Testes

[phpunit.xml](../backend/phpunit.xml) força SQLite em memória, `DB_URL` vazia, sessão e cache em memória e provedores simulados. [TestCase](../backend/tests/TestCase.php) utiliza a [guarda de banco](../backend/tests/Support/TestDatabaseSafetyGuard.php) e impede requisições do cliente HTTP do Laravel sem simulação. A guarda também admite bancos com sufixo de testes, mas esta execução usa exclusivamente SQLite. Não reutilize cache de configuração da aplicação na suíte.

Reavalie os dois lockfiles npm e o lockfile Composer antes de distribuir o sistema. Os [resultados](evidencias/README.md) valem para as versões auditadas.

## Revisão preliminar para publicação em 14/12/2026

O recorte abrange a árvore de trabalho, os novos materiais e os 38 commits alcançáveis a partir de `b027617`. A comparação usa a referência local `origin/main` em `af346ef`, sem atualização pela rede. A busca por nomes de arquivos e padrões em conteúdo textual não abrange todas as referências remotas, mídias binárias ou cópias externas.

| Arquivos e revisões | Providência |
|---|---|
| `.env` da raiz em `ac300be`, modificado em `635e557` e removido em `61cd2a3` | Confirmar a revogação ou rotação da credencial exposta em `ac300be`, inclusive onde possa ter sido reutilizada. A remoção posterior mantém o conteúdo acessível no histórico. O commit também integra a referência local `origin/main`. Avaliar separadamente a necessidade de saneamento antes de publicar. |
| `backend/.env` e `frontend/.env` locais | Manter ignorados. Revisar restrições das chaves externas e o conteúdo gerado pelo Vite antes de distribuir qualquer compilação. Apenas modelos `.env.example` estão versionados na árvore atual. |
| `backend/database/seeders/SolRestaurant*Seeder.php` e referências comerciais no catálogo | Validar autorização de divulgação de preços, cardápio, respostas e identidade de origem. Revisar também contatos de exemplo e identificação de autores em metadados. |
| `docs/backlog/`, `bpmn/` e `imgs/` em revisões anteriores a `e9656cd`, inclusive `24cd955` | Revisar os planos internos, instruções para agentes, modelos e imagens históricos antes de tornar o histórico público. |
| `backend/storage/`, `backend/vendor/`, `node_modules/`, caches e saídas de compilação | Manter arquivos locais fora da entrega. O inventário versionado não identificou dumps, logs operacionais, árvores de dependências instaladas ou arquivos temporários de execução. |

A triagem não identificou outra chave de provedor confirmada na árvore atual. Antes da publicação, repetir a verificação sobre a revisão destinada ao envio, revisar as imagens manualmente e resolver as pendências com o responsável. Uma alteração de histórico exige decisão e autorização específicas.

### Origem das pendências

| Alcance | Constatação |
|---|---|
| Já presente no histórico de `origin/main` | Os commits `ac300be`, `635e557` e `61cd2a3` estão entre os 34 commits dessa referência. A árvore de `af346ef` também contém 55 arquivos em `docs/backlog/`, 7 em `bpmn/` e 52 em `imgs/`. A remoção posterior desses diretórios em `e9656cd` preserva as versões anteriores no Git. |
| Quatro commits da branch após `af346ef` | `e9656cd` acrescentou 11 arquivos `SolRestaurant*Seeder.php` com conteúdo de catálogo e configuração a revisar. Os demais commits tratam de disponibilidade, testes acadêmicos e automação. A triagem não confirmou nova credencial operacional nesses commits. |
| Materiais preparados na árvore de trabalho | A [galeria](assets/capturas/README.md) usa dados demonstrativos e inclui produtos e preços herdados. A captura com endereço e mapa ficou fora da entrega. Os [relatórios locais](evidencias/testes/README.md) foram conferidos quanto a caminhos pessoais. Os ZIPs e os originais externos permanecem fora da árvore. |

**Publicação condicionada** à confirmação de revogação ou rotação da credencial histórica e à autorização de divulgação dos materiais comerciais. A referência local não confirma a situação atual do servidor remoto.
