<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();
$q = db()->query('SELECT t.*, u.nome AS autor FROM tickets t JOIN users u ON u.id=t.user_id ORDER BY t.created_at DESC');
$tickets = $q->fetchAll();
$page_title = 'Administração';
include __DIR__ . '/includes/header.php';
?>
<h1>Administração de chamados</h1>
<section class="card"><div class="tablewrap"><table><thead><tr><th>Chamado</th><th>Autor</th><th>Categoria</th><th>Prioridade</th><th>Status</th><th>Data</th><th></th></tr></thead><tbody>
<?php foreach ($tickets as $t): ?>
<tr><td><?= e($t['titulo']) ?></td><td><?= e($t['autor']) ?></td><td><?= e($t['categoria']) ?></td><td><?= e($t['prioridade']) ?></td><td><?= e($t['status']) ?></td><td><?= e(date('d/m/Y', strtotime($t['created_at']))) ?></td><td><a href="ticket.php?id=<?= (int)$t['id'] ?>">Gerenciar</a></td></tr>
<?php endforeach; ?>
</tbody></table></div><?php if (!$tickets): ?><p>Nenhum chamado.</p><?php endif; ?></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
