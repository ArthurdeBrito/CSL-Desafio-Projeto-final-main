<?php
$pageTitle = 'Gerenciar Notícias';
require_once __DIR__ . '/../components/header.php';
require_once __DIR__ . '/../../config/database.php';

// Excluir
if (isset($_GET['excluir'])) {
    $id = (int)$_GET['excluir'];
    $stmt = $pdo->prepare("DELETE FROM noticias WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: /projeto-final/admin/noticias/?msg=excluido');
    exit;
}

$noticias = $pdo->query("SELECT n.*, c.nome as categoria_nome, u.nome as autor_nome
    FROM noticias n
    LEFT JOIN categorias c ON n.categoria_id = c.id
    LEFT JOIN usuarios u ON n.autor_id = u.id
    ORDER BY n.created_at DESC")->fetchAll();
?>

<div class="admin-page-header">
    <h1><i class="fas fa-newspaper"></i> Notícias</h1>
    <a href="/projeto-final/admin/noticias/criar.php" class="btn btn-primary"><i class="fas fa-plus"></i> Nova Notícia</a>
</div>

<?php if (isset($_GET['msg'])): ?>
<div class="alert alert-success"><i class="fas fa-check"></i>
    <?php
    $msgs = ['criado' => 'Notícia criada com sucesso!', 'editado' => 'Notícia atualizada!', 'excluido' => 'Notícia excluída!'];
    echo $msgs[$_GET['msg']] ?? 'Operação realizada!';
    ?>
</div>
<?php endif; ?>

<div class="admin-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Categoria</th>
                <th>Autor</th>
                <th>Status</th>
                <th>Destaque</th>
                <th>Views</th>
                <th>Data</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($noticias as $n): ?>
            <tr>
                <td><?= $n['id'] ?></td>
                <td><strong><?= htmlspecialchars($n['titulo']) ?></strong></td>
                <td><?= htmlspecialchars($n['categoria_nome'] ?? '-') ?></td>
                <td><?= htmlspecialchars($n['autor_nome'] ?? '-') ?></td>
                <td>
                    <span class="status-badge status-<?= $n['status'] ?>">
                        <?= $n['status'] === 'publicado' ? 'Publicado' : 'Rascunho' ?>
                    </span>
                </td>
                <td><?= $n['destaque'] ? '<i class="fas fa-star text-yellow"></i>' : '-' ?></td>
                <td><?= $n['visualizacoes'] ?></td>
                <td><?= date('d/m/Y', strtotime($n['created_at'])) ?></td>
                <td class="actions">
                    <a href="/projeto-final/noticia.php?slug=<?= htmlspecialchars($n['slug']) ?>" class="btn btn-sm btn-outline" target="_blank" title="Ver"><i class="fas fa-eye"></i></a>
                    <a href="/projeto-final/admin/noticias/editar.php?id=<?= $n['id'] ?>" class="btn btn-sm btn-primary" title="Editar"><i class="fas fa-edit"></i></a>
                    <a href="/projeto-final/admin/noticias/?excluir=<?= $n['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Excluir esta notícia?')" title="Excluir"><i class="fas fa-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../components/footer.php'; ?>
