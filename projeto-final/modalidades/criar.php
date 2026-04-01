<?php
require_once __DIR__ . '/../config/database.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');

    if (empty($nome)) {
        $erro = 'O nome da modalidade e obrigatorio.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO modalidades (nome, descricao) VALUES (?, ?)");
        $stmt->execute([$nome, $descricao]);
        header("Location: /projeto-final/modalidades/?msg=criado");
        exit;
    }
}

include __DIR__ . '/../components/header.php';
?>

<div class="page-header">
    <h1>&#43; Nova <span>Modalidade</span></h1>
    <a href="/projeto-final/modalidades/" class="btn btn-outline">&#8592; Voltar</a>
</div>

<?php if ($erro): ?>
    <div class="alert alert-error"><?= htmlspecialchars($erro) ?></div>
<?php endif; ?>

<div class="form-card">
    <form method="POST">
        <div class="form-group">
            <label for="nome">Nome da Modalidade</label>
            <input type="text" id="nome" name="nome" placeholder="Ex: Futebol, Basquete, Natacao..." value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="descricao">Descricao</label>
            <textarea id="descricao" name="descricao" placeholder="Descreva a modalidade..."><?= htmlspecialchars($_POST['descricao'] ?? '') ?></textarea>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Salvar Modalidade</button>
            <a href="/projeto-final/modalidades/" class="btn btn-outline">Cancelar</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>
