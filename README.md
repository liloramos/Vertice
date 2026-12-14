![Vértice](frontend/public/vertice.svg)

# Vértice

**Sistema de gestão de vendas com CRM e inteligência artificial integrados para restaurantes de pequeno e médio porte.**

<!-- Ativar depois de conferir a primeira execução remota da branch de avaliação.
[![Testes acadêmicos](https://github.com/liloramos/Vertice/actions/workflows/academic-tests.yml/badge.svg?branch=feature%2Fsync-restaurant-crm)](https://github.com/liloramos/Vertice/actions/workflows/academic-tests.yml)
-->

Em um restaurante, quem recebe a mensagem do cliente pode ser uma pessoa diferente de quem confere o Pix ou prepara a refeição. O Vértice liga a conversa ao pedido, registra as escolhas de cada item e mantém a situação financeira separada do andamento da venda. No balcão, também é possível vender sem identificar o comprador.

## Guia para avaliação

1. Conheça a [operação do restaurante](docs/01-visao-geral.md) e acompanhe [uma venda](docs/05-fluxos-operacionais.md).
2. Escolha uma regra na [matriz de rastreabilidade](docs/10-rastreabilidade.md) e consulte a implementação e as verificações associadas.
3. Examine os [seis casos acadêmicos](docs/09-testes.md), as [figuras explicativas](docs/evidencias/testes/figuras/README.md), os [relatórios locais](docs/evidencias/testes/README.md) e os [limites da validação](docs/evidencias/README.md).

A versão acadêmica tem ambiente próprio. A [evolução do projeto](docs/13-evolucao-do-projeto.md) registra a origem do código.

## Do atendimento à comanda

| Conversa com o cliente | Pedido em preparo | Prévia de comanda |
|---|---|---|
| [![Atendimento assistido](docs/assets/capturas/conversas.png)](docs/assets/capturas/conversas.png) | [![Pedido em preparo](docs/assets/capturas/em-preparo.png)](docs/assets/capturas/em-preparo.png) | [![Comanda de retirada](docs/assets/capturas/previa-comanda.png)](docs/assets/capturas/previa-comanda.png) |

Abra uma captura para ampliá-la. A [galeria documentada](docs/assets/capturas/README.md) reúne 16 telas de demonstração, com exemplos de pedidos distintos, vendas de balcão e conferência financeira.

## O que o sistema faz

| Área | Operação |
|---|---|
| CRM e atendimento | Consulta clientes, endereços e histórico de conversas. O copiloto pode sugerir respostas e indicar necessidade de revisão humana. |
| Pedidos e caixa | Consulta a oferta do dia, registra quantidades, componentes e adicionais, calcula a venda e gera a prévia da comanda. |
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

## Executar os seis testes acadêmicos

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

**Validação local em `b027617`** — 6 testes aprovados, 78 asserções, zero erros, falhas ou casos ignorados. PHP 8.4.13, PHPUnit 12.5.28 e SQLite em memória. O [registro de execuções](docs/evidencias/testes/README.md) distingue esta repetição da execução da equipe em `8a2cf28`. O [workflow do GitHub Actions](.github/workflows/academic-tests.yml) está versionado e aguarda execução remota.

## Instalação local do painel

Procedimento para PowerShell, a partir da raiz. Use PHP 8.4 para atender às versões Symfony fixadas no [lockfile](backend/composer.lock), Composer 2, extensões exigidas pelo Composer, `intl`, `pdo_pgsql` e `pdo_sqlite`, PostgreSQL local e Node. Ambiente verificado com PHP 8.4.13, PostgreSQL 18.4, Node 22.20.0 e npm 11.6.2. Os lockfiles fixam as dependências. A linha que ajusta o PATH só se aplica ao nvm para Windows nesse diretório. Se já preparou o backend, reutilize as dependências e a chave.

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

Confira [a configuração segura](docs/08-seguranca.md) antes de acessar o banco. Use `local`, `pgsql`, host `127.0.0.1`, porta local e banco `vertice_tcc` sem URL substituta. Habilite `DEMO_DATA_ENABLED=true` para exibir os exemplos locais. Em um ambiente novo de demonstração, mantenha os provedores `fake` e as credenciais externas vazias. O procedimento usa PostgreSQL nativo.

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

## Verificações técnicas independentes

Após a instalação completa, a partir da raiz, execute as suítes técnicas separadamente.

```powershell
Set-Location backend
php -d memory_limit=512M vendor/bin/phpunit --testsuite Unit,Feature
Set-Location ../frontend
npm.cmd run lint
node --experimental-strip-types --test tests/deliveryErrorMessage.test.ts
```

## Equipe e uso de IA

Murilo César Ramos Melo, Marcelo Alencar Quessada, Otavio Liao e Vitor José Rodrigues de Aquino integram a equipe. O [registro de contribuições](docs/11-equipe.md) separa as atribuições declaradas das entregas identificáveis no histórico.

A equipe utilizou ChatGPT e Codex em atividades de análise, programação, testes e documentação. Os seis casos tiveram desenvolvimento assistido, revisão e execução humana, conforme relato da equipe. A [trilha de uso de IA](docs/12-uso-de-ia.md) detalha as atividades e distingue essas ferramentas do copiloto integrado ao produto.

Consulte o [índice completo](docs/README.md) para localizar requisitos, regras de negócio, diagramas editáveis e orientações de segurança.
