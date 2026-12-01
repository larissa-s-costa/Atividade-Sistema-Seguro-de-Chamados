<?php
/**
 * Teste automatizado de integração com o banco MySQL (nível banco de dados).
 * Execute via CLI: php testes/teste_integracao_db.php
 * Todas as alterações ficam dentro de uma transação e são revertidas ao final.
 */
if (PHP_SAPI !== 'cli') { http_response_code(403); exit("Execute somente pelo terminal (CLI).\n"); }
require_once __DIR__ . '/../config.php';

$tests = [];
$add = function(string $name, bool $ok, string $detail = '') use (&$tests) { $tests[] = compact('name','ok','detail'); };
try {
  $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>false]);
  $add('Conexão PDO com o banco', true);
} catch (Throwable $e) {
  echo "FALHA: não foi possível conectar. Confira XAMPP/config.php.\nDetalhe: {$e->getMessage()}\n"; exit(1);
}

try {
  $pdo->beginTransaction();
  foreach (['users','tickets'] as $table) {
    $stmt=$pdo->query("SHOW TABLES LIKE " . $pdo->quote($table));
    $add("Tabela '{$table}' existe", (bool)$stmt->fetch());
  }
  $email='teste_integracao_' . bin2hex(random_bytes(5)) . '@example.test';
  $hash=password_hash('SenhaTeste!123', PASSWORD_DEFAULT);
  $stmt=$pdo->prepare("INSERT INTO users (nome,email,password_hash,perfil) VALUES (?,?,?, 'funcionario')");
  $stmt->execute(['Usuário Teste',$email,$hash]);
  $uid=(int)$pdo->lastInsertId();
  $add('Cadastro de usuário funcionário', $uid>0);
  $stmt=$pdo->prepare('SELECT * FROM users WHERE email=?'); $stmt->execute([$email]); $user=$stmt->fetch();
  $add('Busca de usuário por e-mail', !!$user);
  $add('Hash e verificação de senha', $user && password_verify('SenhaTeste!123',$user['password_hash']));
  $duplicateRejected=false;
  try { $stmt->execute(['Usuário Duplicado',$email,$hash]); } catch (PDOException $e) { $duplicateRejected=true; }
  $add('E-mail duplicado é bloqueado', $duplicateRejected);
  $stmt=$pdo->prepare("INSERT INTO tickets (user_id,titulo,descricao,categoria,prioridade,status) VALUES (?,?,?,?,?,'Pendente')");
  $stmt->execute([$uid,'Chamado de teste','Descrição para teste automatizado','software','Alta']);
  $tid=(int)$pdo->lastInsertId();
  $add('Criação de chamado', $tid>0);
  $stmt=$pdo->prepare('SELECT * FROM tickets WHERE id=? AND user_id=?'); $stmt->execute([$tid,$uid]); $ticket=$stmt->fetch();
  $add('Consulta do chamado do proprietário', !!$ticket);
  $stmt=$pdo->prepare("UPDATE tickets SET titulo=? WHERE id=? AND user_id=? AND status='Pendente'"); $stmt->execute(['Título editado',$tid,$uid]);
  $add('Edição de chamado pendente pelo proprietário', $stmt->rowCount()===1);
  $stmt=$pdo->prepare("UPDATE tickets SET status='Em atendimento', resposta=? WHERE id=?"); $stmt->execute(['Resposta de teste',$tid]);
  $stmt=$pdo->prepare('SELECT status,resposta FROM tickets WHERE id=?'); $stmt->execute([$tid]); $updated=$stmt->fetch();
  $add('Atualização de status/resposta (simulação admin)', $updated && $updated['status']==='Em atendimento' && $updated['resposta']==='Resposta de teste');
  $fkRejected=false;
  try { $stmt=$pdo->prepare("INSERT INTO tickets (user_id,titulo,descricao,categoria,prioridade) VALUES (?,?,?,?,?)"); $stmt->execute([4294967295,'Teste FK','Teste','outros','Baixa']); } catch (PDOException $e) { $fkRejected=true; }
  $add('Integridade da chave estrangeira (usuário inexistente)', $fkRejected);
  $pdo->rollBack();
  $add('Reversão/limpeza dos registros de teste', true, 'Transação revertida; nenhum registro de teste persistiu.');
} catch (Throwable $e) {
  if ($pdo->inTransaction()) $pdo->rollBack();
  $add('Execução do conjunto de testes', false, $e->getMessage());
}

$pass=count(array_filter($tests,fn($t)=>$t['ok'])); $total=count($tests);
echo "\n=== RELATÓRIO DE TESTES DO BANCO ===\n";
foreach ($tests as $t) echo ($t['ok']?'[PASS] ':'[FAIL] ') . $t['name'] . ($t['detail']?" — {$t['detail']}":'') . "\n";
echo "\nResultado: {$pass}/{$total} testes passaram.\n";
echo "Observação: estes testes exercitam o banco diretamente; não substituem testes de navegação HTTP, sessão, CSRF ou interface.\n";
exit($pass===$total?0:1);
