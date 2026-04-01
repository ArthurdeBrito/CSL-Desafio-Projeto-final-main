<?php
$pageTitle = 'Dashboard';
require_once __DIR__ . '/components/header.php';
require_once __DIR__ . '/../config/database.php';

$totalNoticias = $pdo->query("SELECT COUNT(*) FROM noticias")->fetchColumn();
$noticiasPublicadas = $pdo->query("SELECT COUNT(*) FROM noticias WHERE status = 'publicado'")->fetchColumn();
$totalCategorias = $pdo->query("SELECT COUNT(*) FROM categorias")->fetchColumn();
$totalUsuarios = $pdo->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();
$totalViews = $pdo->query("SELECT COALESCE(SUM(visualizacoes), 0) FROM noticias")->fetchColumn();

$ultimasNoticias = $pdo->query("SELECT n.*, c.nome as categoria_nome, u.nome as autor_nome
    FROM noticias n
    LEFT JOIN categorias c ON n.categoria_id = c.id
    LEFT JOIN usuarios u ON n.autor_id = u.id
    ORDER BY n.created_at DESC LIMIT 5")->fetchAll();
?>

<div class="admin-page-header">
    <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
    <p>Visão geral do portal</p>
</div>

<!-- Stats Cards -->
<div class="admin-stats">
    <div class="admin-stat-card">
        <div class="stat-icon-box" style="background: #DC2626"><i class="fas fa-newspaper"></i></div>
        <div class="stat-info">
            <span class="stat-number"><?= $totalNoticias ?></span>
            <span class="stat-label">Notícias</span>
        </div>
    </div>
    <div class="admin-stat-card">
        <div class="stat-icon-box" style="background: #16A34A"><i class="fas fa-check-circle"></i></div>
        <div class="stat-info">
            <span class="stat-number"><?= $noticiasPublicadas ?></span>
            <span class="stat-label">Publicadas</span>
        </div>
    </div>
    <div class="admin-stat-card">
        <div class="stat-icon-box" style="background: #9333EA"><i class="fas fa-tags"></i></div>
        <div class="stat-info">
            <span class="stat-number"><?= $totalCategorias ?></span>
            <span class="stat-label">Categorias</span>
        </div>
    </div>
    <div class="admin-stat-card">
        <div class="stat-icon-box" style="background: #2563EB"><i class="fas fa-users"></i></div>
        <div class="stat-info">
            <span class="stat-number"><?= $totalUsuarios ?></span>
            <span class="stat-label">Usuários</span>
        </div>
    </div>
    <div class="admin-stat-card">
        <div class="stat-icon-box" style="background: #D97706"><i class="fas fa-eye"></i></div>
        <div class="stat-info">
            <span class="stat-number"><?= number_format($totalViews, 0, ',', '.') ?></span>
            <span class="stat-label">Visualizações</span>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="admin-quick-actions">
    <a href="/projeto-final/admin/noticias/criar.php" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nova Notícia
    </a>
    <a href="/projeto-final/admin/categorias/criar.php" class="btn btn-secondary">
        <i class="fas fa-plus"></i> Nova Categoria
    </a>
</div>

<!-- Últimas Notícias -->
<div class="admin-card">
    <div class="admin-card-header">
        <h3><i class="fas fa-clock"></i> Últimas Notícias</h3>
        <a href="/projeto-final/admin/noticias/" class="btn btn-sm">Ver todas</a>
    </div>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Título</th>
                <th>Categoria</th>
                <th>Autor</th>
                <th>Status</th>
                <th>Views</th>
                <th>Data</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ultimasNoticias as $n): ?>
            <tr>
                <td><strong><?= htmlspecialchars($n['titulo']) ?></strong></td>
                <td><?= htmlspecialchars($n['categoria_nome'] ?? '-') ?></td>
                <td><?= htmlspecialchars($n['autor_nome'] ?? '-') ?></td>
                <td>
                    <span class="status-badge status-<?= $n['status'] ?>">
                        <?= $n['status'] === 'publicado' ? 'Publicado' : 'Rascunho' ?>
                    </span>
                </td>
                <td><?= $n['visualizacoes'] ?></td>
                <td><?= date('d/m/Y H:i', strtotime($n['created_at'])) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/components/footer.php'; ?>
