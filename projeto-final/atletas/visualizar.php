<?php
require_once __DIR__ . '/../config/database.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    header("Location: /projeto-final/atletas/");
    exit;
}

$stmt = $pdo->prepare("SELECT a.*, m.nome AS modalidade_nome FROM atletas a LEFT JOIN modalidades m ON a.modalidade_id = m.id WHERE a.id = ?");
$stmt->execute([$id]);
$atleta = $stmt->fetch();

if (!$atleta) {
    header("Location: /projeto-final/atletas/");
    exit;
}

include __DIR__ . '/../components/header.php';
?>

<div class="page-header">
    <h1>&#128100; Detalhes do <span>Atleta</span></h1>
    <a href="/projeto-final/atletas/" class="btn btn-outline">&#8592; Voltar</a>
</div>

<div class="detail-card">
    <div class="detail-header">
        <h2><?= htmlspecialchars($atleta['nome']) ?></h2>
    </div>
    <div class="detail-body">
        <div class="detail-row">
            <span class="detail-label">ID</span>
            <span class="detail-value">#<?= $atleta['id'] ?></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Nome</span>
            <span class="detail-value"><?= htmlspecialchars($atleta['nome']) ?></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Idade</span>
            <span class="detail-value"><?= $atleta['idade'] ?> anos</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Modalidade</span>
            <span class="detail-value"><?= htmlspecialchars($atleta['modalidade_nome'] ?? '—') ?></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Posicao</span>
            <span class="detail-value"><?= htmlspecialchars($atleta['posicao'] ?: '—') ?></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Status</span>
            <span class="detail-value">
                <span class="badge <?= $atleta['status'] === 'ativo' ? 'badge-active' : 'badge-inactive' ?>">
                    <?= ucfirst($atleta['status']) ?>
                </span>
            </span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Cadastrado em</span>
            <span class="detail-value"><?= date('d/m/Y H:i', strtotime($atleta['created_at'])) ?></span>
        </div>
    </div>
    <div class="detail-actions">
        <a href="/projeto-final/atletas/editar.php?id=<?= $atleta['id'] ?>" class="btn btn-primary">Editar Atleta</a>
        <a href="/projeto-final/atletas/?excluir=<?= $atleta['id'] ?>" class="btn btn-danger" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
    </div>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>
