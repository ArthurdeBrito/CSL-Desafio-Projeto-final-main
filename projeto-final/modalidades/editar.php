<?php
require_once __DIR__ . '/../config/database.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    header("Location: /projeto-final/modalidades/");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM modalidades WHERE id = ?");
$stmt->execute([$id]);
$modalidade = $stmt->fetch();

if (!$modalidade) {
    header("Location: /projeto-final/modalidades/");
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');

    if (empty($nome)) {
        $erro = 'O nome da modalidade e obrigatorio.';
    } else {
        $stmt = $pdo->prepare("UPDATE modalidades SET nome = ?, descricao = ? WHERE id = ?");
        $stmt->execute([$nome, $descricao, $id]);
        header("Location: /projeto-final/modalidades/?msg=atualizado");
        exit;
    }
}

include __DIR__ . '/../components/header.php';
?>

<div class="page-header">
    <h1>&#9998; Editar <span>Modalidade</span></h1>
    <a href="/projeto-final/modalidades/" class="btn btn-outline">&#8592; Voltar</a>
</div>

<?php if ($erro): ?>
    <div class="alert alert-error"><?= htmlspecialchars($erro) ?></div>
<?php endif; ?>

<div class="form-card">
    <form method="POST">
        <div class="form-group">
            <label for="nome">Nome da Modalidade</label>
            <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($modalidade['nome']) ?>" required>
        </div>
        <div class="form-group">
            <label for="descricao">Descricao</label>
            <textarea id="descricao" name="descricao"><?= htmlspecialchars($modalidade['descricao']) ?></textarea>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Atualizar Modalidade</button>
            <a href="/projeto-final/modalidades/" class="btn btn-outline">Cancelar</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>
