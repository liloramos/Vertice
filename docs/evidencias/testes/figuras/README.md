# Cenários de teste e integração contínua

As seis figuras representam a sequência de ações e decisões de cada [teste acadêmico](../../../09-testes.md). A figura de metodologia mostra como a alteração de código passa pelo GitHub Actions até a publicação dos relatórios. Os [resultados por execução](../README.md) incluem as capturas e os arquivos gerados pelo PHPUnit.

Os vetores usam texto claro sobre fundo transparente. Para facilitar a leitura, abra os SVGs sobre fundo escuro.

| Ilustração | Comportamento representado |
|---|---|
| [Autenticação de usuários](ct-aca-001.svg) | [CT-ACA-001](../../../09-testes.md#ct-aca-001) — Sessão válida, saída, senha incorreta e ausência de sessão. |
| [Isolamento entre empresas](ct-aca-002.svg) | [CT-ACA-002](../../../09-testes.md#ct-aca-002) — Uma conversa acessível e outra protegida pelo contexto da empresa. |
| [Registro e cálculo de pedidos](ct-aca-003.svg) | [CT-ACA-003](../../../09-testes.md#ct-aca-003) — Duas unidades de R$ 15,00 e total de R$ 30,00. |
| [Integridade financeira e idempotência](ct-aca-004.svg) | [CT-ACA-004](../../../09-testes.md#ct-aca-004) — Repetição do Pix de R$ 16,00, sem duplicar o valor recebido. |
| [Integridade das comandas](ct-aca-005.svg) | [CT-ACA-005](../../../09-testes.md#ct-aca-005) — Separação dos dados dos dois pedidos na prévia HTML. |
| [Intervenção humana](ct-aca-006.svg) | [CT-ACA-006](../../../09-testes.md#ct-aca-006) — O gerente assume o atendimento após a análise insegura simulada. |
| [Metodologia de desenvolvimento e validação](metodologia-github-actions.svg) | [Workflow](../../../../.github/workflows/academic-tests.yml) — preparação, suíte, relatórios e publicação de artefatos. |
