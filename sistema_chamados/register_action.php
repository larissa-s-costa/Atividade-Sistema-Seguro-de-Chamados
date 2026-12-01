<?php
require_once __DIR__ . '/includes/auth.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: register.php'); exit; }
csrf_check();
$nome = trim($_POST['nome'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));
$senha = $_POST['senha'] ?? '';
$conf = $_POST['confirmacao'] ?? '';
if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($senha) < 8 || $senha !== $conf) {
    flash('Confira os dados. A senha deve ter ao menos 8 caracteres e coincidir.'); header('Location: register.php'); exit;
}
try {
    $stmt = db()->prepare("INSERT INTO users(nome,email,password_hash,perfil) VALUES(?,?,?,'funcionario')");
    $stmt->execute([$nome, $email, password_hash($senha, PASSWORD_DEFAULT)]);
    flash('Cadastro realizado. Entre com sua conta.'); header('Location: login.php');
} catch (PDOException $ex) {
    flash('Não foi possível cadastrar. Verifique se o e-mail já está em uso.'); header('Location: register.php');
}
exit;
