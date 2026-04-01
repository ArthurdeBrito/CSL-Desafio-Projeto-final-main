<?php
$pageTitle = 'Gerenciar Categorias';
require_once __DIR__ . '/../components/header.php';
require_once __DIR__ . '/../../config/database.php';

if (isset($_GET['excluir'])) {
    $id = (int)$_GET['excluir'];
    $count = $pdo->prepare("SELECT COUNT(*) FROM noticias WHERE categoria_id = ?");
    $count->execute([$id]);
    if ($count->fetchColumn() > 0) {
        $erroExcluir = 'Não é possível excluir: existem notícias vinculadas.';
    } else {
        $stmt = $pdo->prepare("DELETE FROM categorias WHERE id = ?");
        $stmt->execute([$id]);
        header('Location: /projeto-final/admin/categorias/?msg=excluido');
        exit;
    }
}

$categorias = $pdo->query("SELECT c.*, (SELECT COUNT(*) FROM noticias n WHERE n.categoria_id = c.id) as total FROM categorias c ORDER BY c.nome")->fetchAll();
?>

<div class="admin-page-header">
    <h1><i class="fas fa-tags"></i> Categorias</h1>
    <a href="/projeto-final/admin/categorias/criar.php" class="btn btn-primary"><i class="fas fa-plus"></i> Nova Categoria</a>
</div>

<?php if (isset($_GET['msg'])): ?>
<div class="alert alert-success"><i class="fas fa-check"></i> Operação realizada com sucesso!</div>
<?php endif; ?>
<?php if (isset($erroExcluir)): ?>
<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($erroExcluir) ?></div>
<?php endif; ?>

<div class="admin-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Cor</th>
                <th>Nome</th>
                <th>Slug</th>
                <th>Notícias</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categorias as $cat): ?>
            <tr>
                <td><?= $cat['id'] ?></td>
                <td><span class="color-dot" style="background: <?= htmlspecialchars($cat['cor']) ?>"></span></td>
                <td><strong><?= htmlspecialchars($cat['nome']) ?></strong></td>
                <td><code><?= htmlspecialchars($cat['slug']) ?></code></td>
                <td><?= $cat['total'] ?></td>
                <td class="actions">
                    <a href="/projeto-final/admin/categorias/editar.php?id=<?= $cat['id'] ?>" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
                    <a href="/projeto-final/admin/categorias/?excluir=<?= $cat['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Excluir esta categoria?')"><i class="fas fa-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../components/footer.php'; ?>
