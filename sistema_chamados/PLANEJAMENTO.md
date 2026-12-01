# Planejamento técnico

## MVP e priorização
**Must:** cadastro público de funcionários, autenticação/logout, dashboard, abertura e consulta de chamados, edição/exclusão de próprios chamados pendentes, administração (visão global, status, resposta e exclusão), autorização no back-end e controles de segurança.
**Should:** apresentação visual consistente, dados demonstrativos.
**Could (não implementados):** bloqueio de tentativas, log de auditoria, timeout de inatividade, busca, paginação e testes automatizados.

## Arquitetura
Aplicação monolítica PHP: páginas PHP e formulários HTML; handlers de POST separados; conexão PDO compartilhada; sessão com perfil; MySQL relacional. CSS separado.

## Backlog e dependências
1. Criar schema e seed → base persistente.
2. Cadastro/login/logout → sessão/identidade.
3. Criar/listar/consultar chamado → CRUD básico.
4. Regras de propriedade/status para edição e exclusão.
5. Painel e área administrativa.
6. Controles de segurança e checklist de testes.
7. Documentação e validação manual.

## Modelagem
`users` 1:N `tickets`; PK auto increment; email único; perfil limitado a `funcionario`/`admin`; FK com cascade delete. Status e categoria/prioridade como ENUM, obrigatórios; status default Pendente; timestamps.

## Critérios de aceite
- Cadastro não aceita perfil arbitrário e email duplicado.
- Login autentica e cria sessão; logout destrói sessão.
- Funcionário vê apenas seus tickets; só pode modificar os próprios pendentes.
- Admin vê todos, reconhece autor, responde, muda status e exclui.
- Operações POST exigem CSRF; SQL parametrizado; texto escapado.
- Os testes de segurança devem ser executados e documentados pelo aluno.
