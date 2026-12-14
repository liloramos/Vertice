![Vértice](frontend/public/vertice.svg)

# Vértice

**Sistema de gestão de vendas com CRM e inteligência artificial integrados para restaurantes de pequeno e médio porte.**

[![Testes acadêmicos na main](https://github.com/liloramos/Vertice/actions/workflows/academic-tests.yml/badge.svg?branch=main)](https://github.com/liloramos/Vertice/actions/workflows/academic-tests.yml?query=branch%3Amain)

Em um restaurante, quem recebe o pedido pode trabalhar em um setor diferente de quem confere o pagamento ou prepara a refeição. O Vértice reúne a conversa, o pedido e a comanda para que as escolhas do cliente acompanhem a venda. O andamento do preparo e a situação financeira são registrados separadamente.

[Documentação](docs/README.md) · [Fluxos operacionais](docs/05-fluxos-operacionais.md) · [Requisitos e testes](docs/10-rastreabilidade.md) · [Resultados](docs/evidencias/testes/README.md)

## Do atendimento à comanda

| Conversa com o cliente | Pedido em preparo | Prévia de comanda |
|---|---|---|
| [![Atendimento assistido](docs/assets/capturas/conversas.png)](docs/assets/capturas/conversas.png) | [![Pedido em preparo](docs/assets/capturas/em-preparo.png)](docs/assets/capturas/em-preparo.png) | [![Comanda de retirada](docs/assets/capturas/previa-comanda.png)](docs/assets/capturas/previa-comanda.png) |

A [galeria](docs/assets/capturas/README.md) reúne 16 telas do ambiente de demonstração. As imagens acima mostram momentos de pedidos distintos. Selecione uma delas para ampliar.

## O que o sistema faz

| Área | Operação |
|---|---|
| CRM e atendimento | Consulta clientes, endereços e histórico de conversas. O copiloto pode sugerir respostas e indicar necessidade de revisão humana. |
| Pedidos e caixa | Consulta a oferta do dia, registra componentes e adicionais, calcula o total e gera a prévia da comanda. No balcão, a venda pode ser feita por unidade ou peso, com identificação opcional do cliente. |
| Financeiro e entrega | Distingue comprovante, pagamento pendente e confirmação. Acompanha saldo, retirada, endereço e taxa de entrega. |
| Administração | Organiza o catálogo, os acessos por papel e as operações por empresa. |

## Estrutura e tecnologias

| Diretório | Responsabilidade |
|---|---|
| [frontend](frontend) | Aplicação operacional em React 19, TypeScript e Vite 8. Atendimento, painel, cardápio, pedidos, caixa, financeiro, entregas e administração. |
| [backend](backend) | Laravel 13, PHP, PostgreSQL e Eloquent. Controladores HTTP, serviços de negócio, tarefas em fila, geração de comanda HTML e adaptadores de integração. Inclui interface Inertia auxiliar. |
| [docs](docs/README.md) | Especificação, arquitetura, rastreabilidade, validação e referências históricas. |

O painel usa sessão e CSRF pelo proxy do Vite. O Laravel verifica empresa e permissões antes das operações protegidas. Na configuração recomendada para avaliação, WhatsApp, IA e mapas usam simuladores. Confira a [arquitetura](docs/02-arquitetura.md), os [contratos HTTP](docs/07-api.md) e o [modelo de dados](docs/06-banco-de-dados.md).

[![Arquitetura em camadas e integrações do Vértice](docs/diagramas/arquitetura/02-arquitetura-vertice.png)](docs/diagramas/arquitetura/02-arquitetura-vertice.svg)

Consulte o [MER e o DER físico revisado](docs/diagramas/banco-de-dados/README.md) ou explore os [casos de uso, classes, processos BPMN e fluxogramas](docs/diagramas/README.md).

## Testes e integração contínua

A [execução na main](https://github.com/liloramos/Vertice/actions/runs/49259768090) após o [PR #1](https://github.com/liloramos/Vertice/pull/1) concluiu **6 testes e 78 asserções, sem erros, falhas ou casos ignorados**. Os cenários cobrem autenticação, isolamento entre empresas, registro de pedidos, confirmação de Pix, prévia da comanda e intervenção humana no atendimento automatizado.

O [workflow](.github/workflows/academic-tests.yml) utiliza SQLite em memória. Na execução do commit `b920562`, o PHPUnit 12.5.28 rodou com PHP 8.4.28 e registrou 0,868 s e 69 MB. O workflow completo levou 23 s. Consulte os [cenários e critérios de validação](docs/09-testes.md) e os [relatórios locais e remotos](docs/evidencias/testes/README.md).

### Execução local da suíte acadêmica

A partir da raiz, use PowerShell, PHP 8.4 com `intl` e `pdo_sqlite` e Composer 2. É possível avaliar esta suíte sem iniciar o painel ou preparar PostgreSQL. Em um clone novo, use uma chave local exclusiva. Preserve a chave de instalações existentes.

```powershell
Set-Location backend
if (!(Test-Path .env)) { Copy-Item .env.example .env }
composer install
composer check-platform-reqs
```

Em uma instalação nova com `APP_KEY` vazia, execute `php artisan key:generate`. Em seguida, ainda em `backend`, rode as verificações.

```powershell
php vendor/bin/pint --test tests/Academic
php vendor/bin/phpunit --testsuite Academic --testdox --fail-on-empty-test-suite --fail-on-skipped --fail-on-incomplete --fail-on-risky
```

## Instalação local do painel

O ambiente de desenvolvimento utiliza PHP 8.4, Composer 2, PostgreSQL 18.4, Node 22.20.0 e npm 11.6.2. O PHP precisa das extensões exigidas pelo [Composer](backend/composer.lock), incluindo `intl`, e dos drivers `pdo_pgsql` e `pdo_sqlite` para o banco local e os testes.

Os comandos a seguir partem da raiz do repositório em PowerShell. O ajuste do PATH se aplica a instalações do nvm para Windows no diretório indicado. Se o backend já estiver preparado, reutilize as dependências e a chave da aplicação.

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

Em `backend/.env`, defina `APP_ENV=local`, `DB_CONNECTION=pgsql`, `DB_HOST=127.0.0.1`, a porta da instância e `DB_DATABASE=vertice_tcc`. Deixe `DB_URL` sem valor. Ative `DEMO_DATA_ENABLED=true` para exibir os exemplos e mantenha os provedores em `fake`, sem credenciais externas. A [configuração de segurança](docs/08-seguranca.md) detalha o isolamento do ambiente.

Execute a carga `AcademicDemoSeeder` somente na primeira instalação, com a base operacional vazia.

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

A carga inclui a oferta de domingo. Para atualizar uma instalação acadêmica anterior à inclusão desse dia, execute `php artisan db:seed --class=AcademicMenuSeeder` em `backend`. O comando acrescenta os vínculos ausentes sem recriar os pedidos.

## Iniciar o painel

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

Abra [o painel](http://127.0.0.1:5173). O proxy encaminha chamadas ao Laravel em 8000. Para tarefas assíncronas da fila local em banco, use um terceiro terminal em `backend` com `php artisan queue:work --tries=1` após conferir o isolamento. Use apenas a fila da instância acadêmica. Encerre os processos com Ctrl+C.

## Verificações técnicas independentes

Após a instalação completa, a partir da raiz, execute as suítes técnicas separadamente.

```powershell
Set-Location backend
php -d memory_limit=512M vendor/bin/phpunit --testsuite Unit,Feature
Set-Location ../frontend
npm.cmd run lint
node --experimental-strip-types --test tests/deliveryErrorMessage.test.ts
```

## Equipe

O Vértice foi desenvolvido por Murilo César Ramos Melo, Marcelo Alencar Quessada, Otavio Liao e Vitor José Rodrigues de Aquino.

[Responsabilidades da equipe](docs/11-equipe.md) · [Evolução do projeto](docs/13-evolucao-do-projeto.md) · [Declaração de uso de inteligência artificial](docs/12-uso-de-ia.md)
