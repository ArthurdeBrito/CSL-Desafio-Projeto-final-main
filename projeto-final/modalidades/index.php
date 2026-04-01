<?php
require_once __DIR__ . '/../config/database.php';

// Excluir modalidade
if (isset($_GET['excluir'])) {
    $id = (int)$_GET['excluir'];
    $check = $pdo->prepare("SELECT COUNT(*) FROM atletas WHERE modalidade_id = ?");
    $check->execute([$id]);
    if ($check->fetchColumn() > 0) {
        $erro = "Nao e possivel excluir: existem atletas vinculados a esta modalidade.";
    } else {
        $stmt = $pdo->prepare("DELETE FROM modalidades WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: /projeto-final/modalidades/?msg=excluido");
        exit;
    }
}

$modalidades = $pdo->query("SELECT * FROM modalidades ORDER BY nome ASC")->fetchAll();

include __DIR__ . '/../components/header.php';
?>

<div class="page-header">
    <h1>&#9878; <span>Modalidades</span></h1>
    <a href="/projeto-final/modalidades/criar.php" class="btn btn-primary">&#43; Nova Modalidade</a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">
        <?php
        $msgs = [
            'criado' => 'Modalidade cadastrada com sucesso!',
            'atualizado' => 'Modalidade atualizada com sucesso!',
            'excluido' => 'Modalidade excluida com sucesso!'
        ];
        echo $msgs[$_GET['msg']] ?? 'Operacao realizada com sucesso!';
        ?>
    </div>
<?php endif; ?>

<?php if (isset($erro)): ?>
    <div class="alert alert-error"><?= htmlspecialchars($erro) ?></div>
<?php endif; ?>

<?php if (empty($modalidades)): ?>
    <div class="empty-state">
        <div class="empty-icon">&#9878;</div>
        <p>Nenhuma modalidade cadastrada ainda.</p>
        <a href="/projeto-final/modalidades/criar.php" class="btn btn-primary">Cadastrar Primeira Modalidade</a>
    </div>
<?php else: ?>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Descricao</th>
                    <th>Acoes</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($modalidades as $m): ?>
                <tr>
                    <td><?= $m['id'] ?></td>
                    <td><strong><?= htmlspecialchars($m['nome']) ?></strong></td>
                    <td><?= htmlspecialchars($m['descricao'] ?: '—') ?></td>
                    <td>
                        <div class="actions">
                            <a href="/projeto-final/modalidades/editar.php?id=<?= $m['id'] ?>" class="btn btn-sm btn-outline">Editar</a>
                            <a href="/projeto-final/modalidades/?excluir=<?= $m['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../components/footer.php'; ?>
