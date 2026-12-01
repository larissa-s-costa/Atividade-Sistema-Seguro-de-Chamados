# Sistema Seguro de Chamados (MVP)

Projeto acadêmico PHP + MySQL, para executar localmente em XAMPP/LAMP.

## Requisitos
- PHP 8+ com PDO MySQL
- MySQL/MariaDB
- Servidor web local (Apache no XAMPP, por exemplo)

## Instalação (XAMPP)
1. Copie a pasta `sistema_chamados` para `htdocs`.
2. Confira credenciais de banco em `config.php`.
3. Importe `database/schema.sql` pelo phpMyAdmin ou MySQL.
4. Execute `php database/seed.php` pelo terminal na pasta do projeto (ou use `php`); cria contas e chamados de demonstração.
5. Abra `http://localhost/sistema_chamados/login.php`.

## Contas fictícias de demonstração
- Admin: `admin@exemplo.local` / `Admin123!`
- Carlos: `carlos@exemplo.local` / `Carlos123!`
- Mariana: `mariana@exemplo.local` / `Mariana123!`

Troque as senhas antes de qualquer uso real. Seed destinado apenas ao ambiente local.

## Funcionalidades
- Cadastro de funcionário (perfil fixo no servidor), login/logout
- Sessão com regeneração de ID no login
- Chamados pendentes criados por funcionários; edição/exclusão somente próprios e pendentes
- Administrador lista todos, identifica autor, altera status, responde e exclui
- Indicadores dinâmicos e listagem
- PDO prepared statements, CSRF tokens, escape HTML e validação no servidor

## Estrutura
- `includes/`: conexão, sessão/autorização e layout
- `database/`: schema e seed
- `assets/`: CSS
- arquivos PHP na raiz: páginas e ações

MVP didático; não foi submetido a auditoria profissional. Para produção, adicione HTTPS, gestão segura de segredos, limites contra brute-force, logging, política de sessão e testes automatizados.

### Validação após correções

Os arquivos PHP foram verificados com `php -l` e passaram na verificação de sintaxe. O script de integração com o banco (`testes/teste_integracao_db.php`) foi executado no XAMPP e informado como concluído com sucesso. A documentação em `TESTES.md` distingue essa execução de integração da revisão estática dos cenários de segurança, que não foram todos executados individualmente.
