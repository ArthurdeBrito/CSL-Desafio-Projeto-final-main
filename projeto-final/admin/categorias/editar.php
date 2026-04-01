<?php
$pageTitle = 'Editar Categoria';
require_once __DIR__ . '/../components/header.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: /projeto-final/admin/categorias/'); exit; }

$stmt = $pdo->prepare("SELECT * FROM categorias WHERE id = ?");
$stmt->execute([$id]);
$categoria = $stmt->fetch();
if (!$categoria) { header('Location: /projeto-final/admin/categorias/'); exit; }

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $cor = $_POST['cor'] ?? '#DC2626';
    $icone = trim($_POST['icone'] ?? 'gamepad');
    $slug = criarSlug($nome);

    if (empty($nome)) {
        $erro = 'O nome é obrigatório.';
    } else {
        $stmt = $pdo->prepare("UPDATE categorias SET nome=?, slug=?, descricao=?, cor=?, icone=? WHERE id=?");
        $stmt->execute([$nome, $slug, $descricao ?: null, $cor, $icone, $id]);
        header('Location: /projeto-final/admin/categorias/?msg=editado');
        exit;
    }
} else {
    $nome = $categoria['nome'];
    $descricao = $categoria['descricao'];
    $cor = $categoria['cor'];
    $icone = $categoria['icone'];
}
?>

<div class="admin-page-header">
    <h1><i class="fas fa-edit"></i> Editar Categoria</h1>
    <a href="/projeto-final/admin/categorias/" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Voltar</a>
</div>

<?php if ($erro): ?>
<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($erro) ?></div>
<?php endif; ?>

<div class="admin-card">
    <form method="POST" class="admin-form">
        <div class="form-row">
            <div class="form-group">
                <label for="nome">Nome *</label>
                <input type="text" id="nome" name="nome" required value="<?= htmlspecialchars($nome) ?>">
            </div>
            <div class="form-group">
                <label for="cor">Cor</label>
                <input type="color" id="cor" name="cor" value="<?= htmlspecialchars($cor) ?>">
            </div>
            <div class="form-group">
                <label for="icone">Ícone (FontAwesome)</label>
                <input type="text" id="icone" name="icone" value="<?= htmlspecialchars($icone) ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="descricao">Descrição</label>
            <textarea id="descricao" name="descricao" rows="3"><?= htmlspecialchars($descricao) ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Salvar</button>
            <a href="/projeto-final/admin/categorias/" class="btn btn-outline">Cancelar</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../components/footer.php'; ?>
