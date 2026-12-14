# Suíte Academic

Os seis [casos de integração](../../../docs/09-testes.md) exercitam autenticação, isolamento, registro do pedido, confirmação de pagamento, prévia da comanda e intervenção humana. Cada classe usa `Tests\TestCase` e `RefreshDatabase`.

Com as [dependências instaladas](../../../README.md#executar-os-seis-testes-acadêmicos), execute em `backend`.

```powershell
php vendor/bin/pint --test tests/Academic
php vendor/bin/phpunit --testsuite Academic --testdox --fail-on-empty-test-suite --fail-on-skipped --fail-on-incomplete --fail-on-risky
```

A [configuração](../../phpunit.xml) usa SQLite em memória. Compare com os [resultados locais](../../../docs/evidencias/testes/README.md). As suítes Unit e Feature são independentes.
