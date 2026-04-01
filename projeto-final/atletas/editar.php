<?php
require_once __DIR__ . '/../config/database.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    header("Location: /projeto-final/atletas/");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM atletas WHERE id = ?");
$stmt->execute([$id]);
$atleta = $stmt->fetch();

if (!$atleta) {
    header("Location: /projeto-final/atletas/");
    exit;
}

$modalidades = $pdo->query("SELECT * FROM modalidades ORDER BY nome")->fetchAll();
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $idade = (int)($_POST['idade'] ?? 0);
    $modalidade_id = (int)($_POST['modalidade_id'] ?? 0);
    $posicao = trim($_POST['posicao'] ?? '');
    $status = $_POST['status'] ?? 'ativo';

    if (empty($nome)) {
        $erro = 'O nome do atleta e obrigatorio.';
    } elseif ($idade < 1 || $idade > 120) {
        $erro = 'Informe uma idade valida.';
    } elseif (!$modalidade_id) {
        $erro = 'Selecione uma modalidade.';
    } else {
        $stmt = $pdo->prepare("UPDATE atletas SET nome = ?, idade = ?, modalidade_id = ?, posicao = ?, status = ? WHERE id = ?");
        $stmt->execute([$nome, $idade, $modalidade_id, $posicao, $status, $id]);
        header("Location: /projeto-final/atletas/?msg=atualizado");
        exit;
    }
} else {
    $_POST = $atleta;
}

include __DIR__ . '/../components/header.php';
?>

<div class="page-header">
    <h1>&#9998; Editar <span>Atleta</span></h1>
    <a href="/projeto-final/atletas/" class="btn btn-outline">&#8592; Voltar</a>
</div>

<?php if ($erro): ?>
    <div class="alert alert-error"><?= htmlspecialchars($erro) ?></div>
<?php endif; ?>

<div class="form-card">
    <form method="POST">
        <div class="form-group">
            <label for="nome">Nome Completo</label>
            <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="idade">Idade</label>
            <input type="number" id="idade" name="idade" min="1" max="120" value="<?= (int)($_POST['idade'] ?? 0) ?>" required>
        </div>
        <div class="form-group">
            <label for="modalidade_id">Modalidade</label>
            <select id="modalidade_id" name="modalidade_id" required>
                <option value="">Selecione...</option>
                <?php foreach ($modalidades as $m): ?>
                    <option value="<?= $m['id'] ?>" <?= (int)($_POST['modalidade_id'] ?? 0) === $m['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($m['nome']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="posicao">Posicao / Funcao</label>
            <input type="text" id="posicao" name="posicao" value="<?= htmlspecialchars($_POST['posicao'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="ativo" <?= ($_POST['status'] ?? '') === 'ativo' ? 'selected' : '' ?>>Ativo</option>
                <option value="inativo" <?= ($_POST['status'] ?? '') === 'inativo' ? 'selected' : '' ?>>Inativo</option>
            </select>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Atualizar Atleta</button>
            <a href="/projeto-final/atletas/" class="btn btn-outline">Cancelar</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>
