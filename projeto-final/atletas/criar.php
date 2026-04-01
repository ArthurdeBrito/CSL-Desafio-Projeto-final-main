<?php
require_once __DIR__ . '/../config/database.php';

$erro = '';
$modalidades = $pdo->query("SELECT * FROM modalidades ORDER BY nome")->fetchAll();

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
        $stmt = $pdo->prepare("INSERT INTO atletas (nome, idade, modalidade_id, posicao, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nome, $idade, $modalidade_id, $posicao, $status]);
        header("Location: /projeto-final/atletas/?msg=criado");
        exit;
    }
}

include __DIR__ . '/../components/header.php';
?>

<div class="page-header">
    <h1>&#43; Novo <span>Atleta</span></h1>
    <a href="/projeto-final/atletas/" class="btn btn-outline">&#8592; Voltar</a>
</div>

<?php if ($erro): ?>
    <div class="alert alert-error"><?= htmlspecialchars($erro) ?></div>
<?php endif; ?>

<?php if (empty($modalidades)): ?>
    <div class="alert alert-error">
        Cadastre pelo menos uma modalidade antes de adicionar atletas.
        <a href="/projeto-final/modalidades/criar.php" style="color: var(--danger); text-decoration: underline; margin-left: 8px;">Cadastrar Modalidade</a>
    </div>
<?php endif; ?>

<div class="form-card">
    <form method="POST">
        <div class="form-group">
            <label for="nome">Nome Completo</label>
            <input type="text" id="nome" name="nome" placeholder="Nome do atleta" value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="idade">Idade</label>
            <input type="number" id="idade" name="idade" min="1" max="120" placeholder="Idade" value="<?= htmlspecialchars($_POST['idade'] ?? '') ?>" required>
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
            <input type="text" id="posicao" name="posicao" placeholder="Ex: Goleiro, Armador, Velocista..." value="<?= htmlspecialchars($_POST['posicao'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="ativo" <?= ($_POST['status'] ?? 'ativo') === 'ativo' ? 'selected' : '' ?>>Ativo</option>
                <option value="inativo" <?= ($_POST['status'] ?? '') === 'inativo' ? 'selected' : '' ?>>Inativo</option>
            </select>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Salvar Atleta</button>
            <a href="/projeto-final/atletas/" class="btn btn-outline">Cancelar</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>
