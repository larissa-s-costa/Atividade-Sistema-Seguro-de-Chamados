<?php
// Executar localmente pelo terminal: php database/seed.php. Não publicar este script.
require_once __DIR__.'/../includes/db.php';
$pdo=db();
$users=[['Roberto Admin','admin@exemplo.local','Admin123!','admin'],['Carlos Silva','carlos@exemplo.local','Carlos123!','funcionario'],['Mariana Souza','mariana@exemplo.local','Mariana123!','funcionario']];
foreach($users as [$nome,$email,$senha,$perfil]){$s=$pdo->prepare('INSERT INTO users(nome,email,password_hash,perfil) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE nome=VALUES(nome)');$s->execute([$nome,$email,password_hash($senha,PASSWORD_DEFAULT),$perfil]);}
$ids=[];foreach(['carlos@exemplo.local','mariana@exemplo.local'] as $email){$s=$pdo->prepare('SELECT id FROM users WHERE email=?');$s->execute([$email]);$ids[]=(int)$s->fetchColumn();}
if((int)$pdo->query('SELECT COUNT(*) FROM tickets')->fetchColumn()===0){$data=[[$ids[0],'Impressora indisponível','A impressora do setor não responde.','hardware','Alta','Pendente'],[$ids[1],'Falha de conexão','Intermitência no Wi-Fi.','rede','Média','Em atendimento'],[$ids[0],'Instalação de software','Solicito instalação de aplicativo aprovado.','software','Baixa','Resolvido'],[$ids[1],'Computador lento','O computador apresenta lentidão.','hardware','Média','Pendente']];$s=$pdo->prepare('INSERT INTO tickets(user_id,titulo,descricao,categoria,prioridade,status) VALUES(?,?,?,?,?,?)');foreach($data as $d)$s->execute($d);}
echo "Seed concluído. Contas fictícias: admin@exemplo.local / Admin123!, carlos@exemplo.local / Carlos123!, mariana@exemplo.local / Mariana123!
";
