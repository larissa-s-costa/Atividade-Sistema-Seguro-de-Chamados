<?php
require_once __DIR__ . '/db.php';
if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    // Em localhost HTTP, secure deve permanecer false; em HTTPS, habilite-o.
    session_start();
}
function logged_in(): bool { return isset($_SESSION['user']); }
function current_user(): array { return $_SESSION['user'] ?? []; }
function require_login(): void { if (!logged_in()) { header('Location: login.php'); exit; } }
function require_admin(): void { require_login(); if (current_user()['perfil'] !== 'admin') { http_response_code(403); exit('Acesso negado.'); } }
function is_admin(): bool { return logged_in() && current_user()['perfil'] === 'admin'; }
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_check(): void { if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'])) { http_response_code(403); exit('Token CSRF inválido.'); } }
function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function flash(string $msg): void { $_SESSION['flash'] = $msg; }
function take_flash(): string { $m = $_SESSION['flash'] ?? ''; unset($_SESSION['flash']); return $m; }
