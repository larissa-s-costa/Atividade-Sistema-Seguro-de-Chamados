# Segurança: medidas implementadas e limites

| Controle | Implementação | Limite / validação |
|---|---|---|
| RS01 Senhas | `password_hash` e `password_verify` | Conferir hash na tabela |
| RS02 Páginas privadas | `require_login()` no servidor | Acessar rota sem sessão |
| RS03 Perfil | `require_admin()` e rotas por perfil | Tentar URL admin como funcionário |
| RS04 SQL Injection | PDO e statements parametrizados | Inspecionar consultas e entradas |
| RS05 XSS | `e()` com `htmlspecialchars` na saída | Inserir texto HTML inofensivo e confirmar escape |
| RS06 IDOR | Ownership em SELECT/UPDATE/DELETE | Carlos tentar ID da Mariana |
| RS07 CSRF | Token em formulários POST | POST sem token deve ser rejeitado |
| RS08 Sessão | `session_regenerate_id(true)` no login e destroy logout | Verificar reautenticação após logout |
| RS09 Validação | validação no servidor, enums, limites e email | Manipular valores POST |
| RS10 Privilégios | cadastro fixa `funcionario`; perfil não é campo enviado | Enviar perfil admin extra |

Todas as permissões relevantes são verificadas no servidor, não apenas na interface. Este documento descreve mecanismos implementados, não declara que testes foram aprovados. Não há proteção de força bruta nem registro de auditoria nesta versão.
