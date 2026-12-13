# 08. Segurança e isolamento

## Antes de iniciar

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
