<?php
require_once __DIR__ . '/includes/auth.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: new_ticket.php'); exit; }
csrf_check();
$title = trim($_POST['titulo'] ?? '');
$desc = trim($_POST['descricao'] ?? '');
$cat = $_POST['categoria'] ?? '';
$prio = $_POST['prioridade'] ?? '';
if ($title === '' || $desc === '' || strlen($title) > 180 || strlen($desc) > 5000 || !in_array($cat, ['hardware','software','rede','outros'], true) || !in_array($prio, ['Baixa','Média','Alta'], true)) {
    flash('Dados inválidos.'); header('Location: new_ticket.php'); exit;
}
$q = db()->prepare("INSERT INTO tickets(user_id,titulo,descricao,categoria,prioridade,status) VALUES(?,?,?,?,?,'Pendente')");
$q->execute([current_user()['id'], $title, $desc, $cat, $prio]);
flash('Chamado aberto!'); header('Location: dashboard.php'); exit;
