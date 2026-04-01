<?php
require_once __DIR__ . '/../config/database.php';

// Excluir atleta
if (isset($_GET['excluir'])) {
    $id = (int)$_GET['excluir'];
    $stmt = $pdo->prepare("DELETE FROM atletas WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: /projeto-final/atletas/?msg=excluido");
    exit;
}

// Busca com filtro
$busca = trim($_GET['busca'] ?? '');
$filtroModalidade = (int)($_GET['modalidade'] ?? 0);

$sql = "SELECT a.*, m.nome AS modalidade_nome FROM atletas a LEFT JOIN modalidades m ON a.modalidade_id = m.id WHERE 1=1";
$params = [];

if ($busca) {
    $sql .= " AND a.nome LIKE ?";
    $params[] = "%$busca%";
}
if ($filtroModalidade) {
    $sql .= " AND a.modalidade_id = ?";
    $params[] = $filtroModalidade;
}

$sql .= " ORDER BY a.nome ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$atletas = $stmt->fetchAll();

$modalidades = $pdo->query("SELECT * FROM modalidades ORDER BY nome")->fetchAll();

include __DIR__ . '/../components/header.php';
?>

<div class="page-header">
    <h1>&#9823; <span>Atletas</span></h1>
    <a href="/projeto-final/atletas/criar.php" class="btn btn-primary">&#43; Novo Atleta</a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">
        <?php
        $msgs = [
            'criado' => 'Atleta cadastrado com sucesso!',
            'atualizado' => 'Atleta atualizado com sucesso!',
            'excluido' => 'Atleta excluido com sucesso!'
        ];
        echo $msgs[$_GET['msg']] ?? 'Operacao realizada com sucesso!';
        ?>
    </div>
<?php endif; ?>

<!-- Filtros -->
<div class="card" style="margin-bottom: 1.5rem;">
    <div class="card-body">
        <form method="GET" style="display: flex; gap: 12px; align-items: end; flex-wrap: wrap;">
            <div class="form-group" style="margin-bottom: 0; flex: 1; min-width: 200px;">
                <label for="busca">Buscar por nome</label>
                <input type="text" id="busca" name="busca" placeholder="Digite o nome..." value="<?= htmlspecialchars($busca) ?>">
            </div>
            <div class="form-group" style="margin-bottom: 0; min-width: 180px;">
                <label for="modalidade">Modalidade</label>
                <select id="modalidade" name="modalidade">
                    <option value="0">Todas</option>
                    <?php foreach ($modalidades as $m): ?>
                        <option value="<?= $m['id'] ?>" <?= $filtroModalidade == $m['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($m['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-secondary">Filtrar</button>
            <?php if ($busca || $filtroModalidade): ?>
                <a href="/projeto-final/atletas/" class="btn btn-outline">Limpar</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<?php if (empty($atletas)): ?>
    <div class="empty-state">
        <div class="empty-icon">&#9823;</div>
        <p>Nenhum atleta encontrado.</p>
        <a href="/projeto-final/atletas/criar.php" class="btn btn-primary">Cadastrar Primeiro Atleta</a>
    </div>
<?php else: ?>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Idade</th>
                    <th>Modalidade</th>
                    <th>Posicao</th>
                    <th>Status</th>
                    <th>Acoes</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($atletas as $a): ?>
                <tr>
                    <td><?= $a['id'] ?></td>
                    <td><strong><?= htmlspecialchars($a['nome']) ?></strong></td>
                    <td><?= $a['idade'] ?> anos</td>
                    <td><?= htmlspecialchars($a['modalidade_nome'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($a['posicao'] ?: '—') ?></td>
                    <td>
                        <span class="badge <?= $a['status'] === 'ativo' ? 'badge-active' : 'badge-inactive' ?>">
                            <?= ucfirst($a['status']) ?>
                        </span>
                    </td>
                    <td>
                        <div class="actions">
                            <a href="/projeto-final/atletas/visualizar.php?id=<?= $a['id'] ?>" class="btn btn-sm btn-secondary">Ver</a>
                            <a href="/projeto-final/atletas/editar.php?id=<?= $a['id'] ?>" class="btn btn-sm btn-outline">Editar</a>
                            <a href="/projeto-final/atletas/?excluir=<?= $a['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza que deseja excluir este atleta?')">Excluir</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../components/footer.php'; ?>
