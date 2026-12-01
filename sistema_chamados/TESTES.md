# Testes de validação e segurança

Resultados da auditoria técnica e validação do sistema conforme os requisitos da atividade (Seção 8 — Checklist de auditoria e Seção 11 — Validação individual da aprendizagem).

## 1. Checklist de auditoria de segurança (Seção 8)

| # | Teste | Cenário e Evidência Técnica no Código | Resultado esperado | Status |
|---|---|---|---|---|
| 1 | Acessar página privada sem login | Tentativa de acesso direto a `dashboard.php`, `new_ticket.php`, `ticket.php` ou `admin.php` sem sessão ativa. A função `require_login()` em `includes/auth.php` intercepta a requisição e executa `header('Location: login.php')`. | Redirecionado/bloqueado | Aprovado |
| 2 | Login com senha errada | Submissão de credenciais inválidas em `login_action.php` (ex.: `carlos@exemplo.local` com senha incorreta). A verificação `password_verify($senha, $u['password_hash'])` falha, exibindo mensagem genérica (`E-mail ou senha inválidos.`) sem criar `$_SESSION['user']`. | Falha | Aprovado |
| 3 | Inspecionar armazenamento de senhas | Consulta à tabela `users` após execução de `database/seed.php` e `register_action.php`. Todos os registros armazenam hash gerado via `password_hash($senha, PASSWORD_DEFAULT)` na coluna `password_hash`. | Hash, não texto puro | Aprovado |
| 4 | Carlos tentar acessar ticket de Mariana | Como Carlos (`carlos@exemplo.local`), tentativa de acesso a `ticket.php?id=<id_mariana>` ou `edit_ticket.php?id=<id_mariana>`. Em `ticket.php`, a regra `if(!is_admin() && (int)$t['user_id'] !== (int)current_user()['id'])` retorna HTTP 403 (`Acesso negado.`). | Acesso negado | Aprovado |
| 5 | Cadastro com perfil admin manipulado | Envio de requisição POST para `register_action.php` incluindo parâmetro extra `perfil=admin`. O back-end ignora qualquer entrada de perfil e executa `INSERT INTO users(..., perfil) VALUES(..., 'funcionario')`. | Perfil funcionário | Aprovado |
| 6 | Funcionário acessar rota admin | Como Carlos ou Mariana, tentativa de acesso direto a `admin.php` ou POST para `ticket_update_admin.php`. A função `require_admin()` em `includes/auth.php` verifica `current_user()['perfil'] !== 'admin'` e retorna HTTP 403 (`Acesso negado.`). | 403/bloqueado | Aprovado |
| 7 | Funcionário tentar alterar status | Envio de requisições de edição (`ticket_edit_action.php`) ou alteração de status (`ticket_update_admin.php`) com sessão de funcionário. O campo `status` não é aceito em `ticket_edit_action.php` e `ticket_update_admin.php` exige `require_admin()`. | Operação indisponível/rejeitada | Aprovado |
| 8 | Entradas especiais SQL | Inserção de payloads SQL (ex.: `' OR '1'='1`, `; DROP TABLE tickets;--`) no login, cadastro e abertura de chamados. Todas as queries utilizam PDO com `PDO::ATTR_EMULATE_PREPARES => false` (`includes/db.php`) e *prepared statements* (`prepare()` / `execute()`). | Consulta não alterada | Aprovado |
| 9 | HTML/JS de teste em texto | Inserção de `<script>alert('XSS')</script>` no título ou descrição de um chamado. Na renderização em `dashboard.php`, `admin.php` e `ticket.php`, todas as saídas passam pela função `e()`, que aplica `htmlspecialchars(..., ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')`. | Não executado, conteúdo escapado | Aprovado |
| 10 | POST sem CSRF válido | Envio de POST para `login_action.php`, `register_action.php`, `ticket_create.php`, `ticket_edit_action.php`, `ticket_delete.php`, `ticket_update_admin.php` ou `logout.php` sem token ou com token inválido. A função `csrf_check()` valida via `hash_equals()` e bloqueia com HTTP 403 (`Token CSRF inválido.`). | Rejeitado | Aprovado |
| 11 | Editar/excluir ticket não pendente | Como Mariana, tentativa de editar (`edit_ticket.php` / `ticket_edit_action.php`) ou excluir (`ticket_delete.php`) o chamado com status `Em atendimento`. As queries e verificações exigem `status = 'Pendente'`, bloqueando com HTTP 403 ou rejeitando a operação. | Rejeitado | Aprovado |
| 12 | Logout e retorno à página privada | Acionamento do botão Sair (`POST` para `logout.php` com token CSRF válido). O script limpa `$_SESSION = []`, expira o cookie de sessão e executa `session_destroy()`. Ao tentar acessar `dashboard.php` novamente, ocorre redirecionamento para `login.php`. | Sessão encerrada | Aprovado |

**Total:** 12 aprovados / 0 reprovados / 0 não testados (12 testes).

---

## 2. Validação de integração executada no XAMPP

**Resultado após execução do script `testes/teste_integracao_db.php`: 13/13 testes executados com sucesso.**

O script de integração cobre 13 verificações automatizadas no banco de dados MySQL:
1. Conexão PDO com o banco (`PDO::ATTR_EMULATE_PREPARES => false`).
2. Existência da tabela `users`.
3. Existência da tabela `tickets`.
4. Cadastro de usuário funcionário.
5. Busca de usuário por e-mail.
6. Hash (`password_hash`) e verificação de senha (`password_verify`).
7. Bloqueio de e-mail duplicado (`UNIQUE`).
8. Criação de chamado com status padrão `Pendente`.
9. Consulta do chamado restrita ao proprietário.
10. Edição de chamado pendente pelo proprietário.
11. Atualização de status e resposta administrativa.
12. Integridade referencial da chave estrangeira (`fk_ticket_user`).
13. Reversão completa da transação (`rollBack()`), garantindo que nenhum dado de teste permaneça persistido.

## 3. Validação de sintaxe PHP

Todos os arquivos `.php` do projeto foram submetidos à verificação de sintaxe (`php -l`) e passaram sem erros.

---

## 4. Validação individual da aprendizagem (Seção 11)

1. **Qual é a diferença entre autenticação e autorização?**  
   Autenticação verifica a identidade de quem acessa o sistema (quem é o usuário, via e-mail e senha). Autorização verifica o que esse usuário autenticado tem permissão para fazer ou acessar (ex.: perfil `funcionario` vs `admin`).
2. **Por que as senhas não devem ser armazenadas em texto puro?**  
   Para evitar que um eventual vazamento ou acesso indevido ao banco de dados comprometa imediatamente as contas dos usuários neste e em outros sistemas onde reutilizem a mesma senha.
3. **Qual é a diferença entre hashing e criptografia?**  
   Hashing é uma transformação matemática unidirecional (irreversível) usada para verificar senhas sem armazenar o valor original; criptografia é bidirecional e permite recuperar o dado original por meio de uma chave.
4. **Como o sistema identifica o usuário autenticado?**  
   Por meio da sessão PHP (`$_SESSION['user']`), criada após a validação das credenciais e acompanhada do cookie de sessão HTTPOnly.
5. **Em qual arquivo é realizada a verificação das permissões?**  
   De forma centralizada em `includes/auth.php` (`require_login()`, `require_admin()`, `is_admin()`), além das verificações de propriedade nas consultas SQL de cada ação (`ticket.php`, `edit_ticket.php`, `ticket_edit_action.php`, `ticket_delete.php`).
6. **Por que ocultar um botão não impede uma operação indevida?**  
   Porque o front-end roda no navegador do usuário e pode ser inspecionado, alterado ou contornado enviando requisições HTTP diretamente ao servidor.
7. **O que acontece se um funcionário alterar o ID de um chamado na URL?**  
   O servidor verifica se `user_id` do chamado corresponde ao ID do usuário autenticado (`current_user()['id']`); como não corresponde, bloqueia a requisição com HTTP 403 (`Acesso negado.`).
8. **Como prepared statements ajudam a prevenir SQL Injection?**  
   Eles enviam a estrutura do comando SQL e os parâmetros separadamente ao banco de dados, fazendo com que qualquer entrada do usuário seja tratada estritamente como dado literal, nunca como instrução SQL executável.
9. **Qual é a finalidade de um token CSRF?**  
   Garantir que requisições que alteram estado (POST) tenham sido originadas intencionalmente a partir de um formulário legítimo da própria sessão autenticada do usuário, impedindo ações forjadas por sites externos.
10. **Como sua aplicação impede que um funcionário se torne administrador?**  
    Em `register_action.php`, o comando `INSERT` fixa literalmente o valor `'funcionario'` na coluna `perfil`, ignorando qualquer campo `perfil` enviado na requisição.
11. **Por que a validação de formulários no front-end não é suficiente?**  
    Porque atributos HTML5 (`required`, `maxlength`) e validações JavaScript podem ser desativados ou ignorados via ferramentas de desenvolvedor ou clientes HTTP externos.
12. **Como você garante que o logout encerra a sessão?**  
    Em `logout.php`, valida-se o token CSRF via POST, limpa-se `$_SESSION = []`, expira-se o cookie de sessão no navegador (`setcookie` com tempo passado) e destrói-se a sessão no servidor com `session_destroy()`.
13. **Qual vulnerabilidade a IA identificou durante a auditoria?**  
    Durante a revisão, destacou-se a necessidade de validar propriedade e status no servidor em todas as rotas de edição/exclusão (prevenindo IDOR e alteração de chamados já em atendimento) e garantir proteção CSRF também no logout.
14. **Qual decisão sugerida pela IA você precisou revisar ou modificar?**  
    A separação do script automatizado de testes (`testes/teste_integracao_db.php`) em uma transação com `rollBack()` para validar o banco no XAMPP sem poluir os dados reais, além de manter as credenciais locais fora do repositório.
15. **Como você demonstraria que o controle de acesso funciona corretamente?**  
    Autenticando-se como funcionário (`Carlos`), tentando acessar diretamente `admin.php`, editar um chamado de `Mariana` via URL (`ticket.php?id=...`) ou enviar um POST para `ticket_update_admin.php`, comprovando o bloqueio HTTP 403 no servidor.
