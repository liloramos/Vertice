# Vértice

**Gestão de vendas, atendimento e CRM para restaurantes de pequeno e médio porte.**

Quando o atendimento acontece por mensagens, o mesmo pedido pode passar por quem recebe a solicitação, confere o pagamento, prepara a refeição e organiza a entrega. O Vértice mantém o vínculo entre cliente, conversa, itens, recebimentos e comanda. A venda de balcão também pode ocorrer sem identificação do comprador.

Esta versão acadêmica deriva do sistema utilizado no Sol Restaurante. O repositório reúne uma cópia para estudo e avaliação, com ambiente próprio. A [evolução do código](docs/13-evolucao-do-projeto.md) identifica os commits de referência. A [declaração de uso de IA](docs/12-uso-de-ia.md) descreve o desenvolvimento assistido.

## Como avaliar

1. Consulte a [visão geral](docs/01-visao-geral.md) e os [fluxos operacionais](docs/05-fluxos-operacionais.md).
2. Na [matriz de rastreabilidade](docs/10-rastreabilidade.md), escolha um requisito e siga os links para a rota, o código e os testes relacionados.
3. Compare os [seis cenários acadêmicos pendentes](docs/09-testes.md) com os [resultados técnicos](docs/evidencias/README.md). O [índice](docs/README.md) reúne a documentação completa.

## Estrutura e tecnologias

| Diretório | Responsabilidade |
|---|---|
| [frontend](frontend) | Aplicação operacional em React 19, TypeScript e Vite 8. Atendimento, painel, cardápio, pedidos, caixa, financeiro, entregas e administração. |
| [backend](backend) | Laravel 13, PHP, PostgreSQL e Eloquent. Controladores HTTP, serviços de negócio, tarefas em fila, geração de comanda HTML e adaptadores de integração. Inclui interface Inertia auxiliar. |
| [docs](docs/README.md) | Especificação, arquitetura, rastreabilidade, validação e referências históricas. |

A aplicação React usa sessão e CSRF pelo proxy do Vite. O servidor resolve a empresa, valida os dados e persiste as operações. Há suporte a sugestões de IA, revisão humana e tratamento de comprovantes. As integrações ficam simuladas na demonstração.

## Instalação local

Procedimento para PowerShell, a partir da raiz. Requer PHP compatível com `^8.3`, Composer 2, extensões exigidas pelo Composer, `intl`, `pdo_pgsql` e `pdo_sqlite`, PostgreSQL local e Node. Ambiente verificado com PHP 8.4.13, PostgreSQL 18.4, Node 22.20.0 e npm 11.6.2. Os lockfiles fixam as dependências.

```powershell
$env:Path = "$env:LOCALAPPDATA\nvm\v22.20.0;$env:Path"
node --version
npm.cmd --version
Set-Location backend
if (!(Test-Path .env)) { Copy-Item .env.example .env }
composer install
composer check-platform-reqs
```

Em uma instalação nova, crie o banco vazio `vertice_tcc` com um usuário local que possa criar as tabelas. Com o cliente PostgreSQL no PATH, use `createdb -h 127.0.0.1 -U <usuario_local> vertice_tcc`. Se o banco exclusivo já existir, preserve-o. Informe usuário e senha apenas em `backend/.env`. Gere a chave com `php artisan key:generate` **somente se APP_KEY estiver vazia**.

Confira [a configuração segura](docs/08-seguranca.md) antes de acessar o banco. Use `local`, `pgsql`, host `127.0.0.1`, porta local e banco `vertice_tcc` sem URL substituta. Habilite `DEMO_DATA_ENABLED=true` para exibir os exemplos locais. Mantenha os provedores `fake` e as credenciais externas vazias. O procedimento usa PostgreSQL nativo.

```powershell
php artisan migrate
php artisan migrate:status
php artisan db:seed --class=AcademicDemoSeeder
npm.cmd ci --ignore-scripts
npm.cmd run build
Set-Location ../frontend
npm.cmd ci --ignore-scripts
npm.cmd run build
```

A carga inicial exige base operacional vazia e solicita uma senha local de pelo menos 12 caracteres, comum aos três perfis de demonstração. Use `admin.gerente@example.test` para avaliar a operação. O perfil `atendente@example.test` permite comparar permissões. A conta `super.admin@example.test` é o superadministrador global sem vínculo. Contas comuns sem empresa não têm acesso aos dados operacionais.

**Na base já populada**, pule a carga inicial. Para definir uma nova senha dos três usuários fictícios, execute `php artisan db:seed --class=UserAccessSeeder` interativamente em `backend`, apenas nessa demonstração. O comando atualiza os acessos e exige a empresa e os papéis da carga inicial para uso normal. Não use senhas pessoais.

O `AcademicDemoSeeder` inclui a oferta de domingo. Em uma base acadêmica anterior à correção, execute apenas `php artisan db:seed --class=AcademicMenuSeeder` em `backend` para acrescentar os vínculos ausentes. O domingo reutiliza a grade de componentes de segunda-feira, com os ajustes da própria data. As feijoadas continuam exclusivas de sábado.

## Execução

Em terminais separados, partindo da raiz, mantenha os serviços no endereço local.

```powershell
Set-Location backend
php artisan serve --host=127.0.0.1 --port=8000
```

```powershell
$env:Path = "$env:LOCALAPPDATA\nvm\v22.20.0;$env:Path"
Set-Location frontend
npm.cmd run dev -- --host 127.0.0.1 --port 5173 --strictPort
```

Abra [o painel](http://127.0.0.1:5173). O proxy encaminha chamadas ao Laravel em 8000. Para tarefas assíncronas da fila local em banco, use um terceiro terminal em `backend` com `php artisan queue:work --tries=1` após conferir o isolamento. Não inicie trabalhadores ligados a filas compartilhadas. Encerre os processos com Ctrl+C.

## Validação

```powershell
Set-Location backend
php -d memory_limit=512M vendor/bin/phpunit --testsuite Unit,Feature
php vendor/bin/phpunit --testsuite Academic
Set-Location ../frontend
npm.cmd run lint
node --experimental-strip-types --test tests/deliveryErrorMessage.test.ts
```

A suíte Academic ainda não tem corpos de teste. Os simuladores não validam a entrega de mensagens reais, a qualidade de um modelo externo ou a impressão física.

## Equipe

Murilo César Ramos Melo, Marcelo Alencar Quessada, Otavio Liao e Vitor José Rodrigues de Aquino. Consulte as [atribuições declaradas e evidências](docs/11-equipe.md).
