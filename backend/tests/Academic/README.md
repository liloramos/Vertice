# Suíte acadêmica

Os seis [cenários](../../../docs/09-testes.md) aguardam implementação manual. Criar classes terminadas em `Test.php` com `Tests\TestCase` e `RefreshDatabase`. A suíte vazia não comprova aprovação.

Em `backend`, executar `php vendor/bin/phpunit --testsuite Academic`. O PHPUnit força SQLite em memória e serviços simulados.
