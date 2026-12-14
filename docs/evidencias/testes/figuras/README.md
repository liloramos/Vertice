# Figuras dos testes e da automação

As ilustrações da equipe descrevem os passos de cada cenário. As [execuções locais](../README.md) têm relatórios próprios. A figura de metodologia descreve o processo previsto no GitHub Actions. A execução remota segue pendente.

Os sete arquivos vieram com extensão `.png` e conteúdo SVG. As cópias conservam o conteúdo integral com a extensão `.svg`. Para melhor contraste, abra os vetores sobre fundo escuro.

| Ilustração | O que conferir no código e no relatório |
|---|---|
| [Autenticação de usuários](ct-aca-001.svg) | [CT-ACA-001](../../../09-testes.md#ct-aca-001) — Sessão válida, saída, senha incorreta e ausência de sessão. |
| [Isolamento entre empresas](ct-aca-002.svg) | [CT-ACA-002](../../../09-testes.md#ct-aca-002) — Uma conversa acessível e outra protegida pelo contexto da empresa. |
| [Registro e cálculo de pedidos](ct-aca-003.svg) | [CT-ACA-003](../../../09-testes.md#ct-aca-003) — Duas unidades de R$ 15,00 e total de R$ 30,00. |
| [Integridade financeira e idempotência](ct-aca-004.svg) | [CT-ACA-004](../../../09-testes.md#ct-aca-004) — Repetição do Pix de R$ 16,00, sem duplicar o valor recebido. |
| [Integridade das comandas](ct-aca-005.svg) | [CT-ACA-005](../../../09-testes.md#ct-aca-005) — Separação dos dados dos dois pedidos na prévia HTML. |
| [Intervenção humana](ct-aca-006.svg) | [CT-ACA-006](../../../09-testes.md#ct-aca-006) — Análise insegura simulada e intervenção do gerente. A figura usa “atendente” no sentido de quem assume a conversa. |
| [Metodologia de desenvolvimento e validação](metodologia-github-actions.svg) | [Workflow](../../../../.github/workflows/academic-tests.yml) — preparação, suíte, relatórios e publicação de artefatos. |
