<?php
$pageTitle = 'Gerenciar Usuários';
require_once __DIR__ . '/../components/header.php';
require_once __DIR__ . '/../../config/database.php';

// Alterar tipo
if (isset($_GET['tipo']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $tipo = $_GET['tipo'];
    if (in_array($tipo, ['admin', 'editor', 'usuario']) && $id !== (int)$_SESSION['usuario_id']) {
        $stmt = $pdo->prepare("UPDATE usuarios SET tipo = ? WHERE id = ?");
        $stmt->execute([$tipo, $id]);
    }
    header('Location: /projeto-final/admin/usuarios/');
    exit;
}

// Ativar/Desativar
if (isset($_GET['toggle']) ) {
    $id = (int)$_GET['toggle'];
    if ($id !== (int)$_SESSION['usuario_id']) {
        $stmt = $pdo->prepare("UPDATE usuarios SET ativo = NOT ativo WHERE id = ?");
        $stmt->execute([$id]);
    }
    header('Location: /projeto-final/admin/usuarios/');
    exit;
}

$usuarios = $pdo->query("SELECT * FROM usuarios ORDER BY created_at DESC")->fetchAll();
?>

<div class="admin-page-header">
    <h1><i class="fas fa-users"></i> Usuários</h1>
</div>

<div class="admin-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Email</th>
                <th>Tipo</th>
                <th>Status</th>
                <th>Cadastro</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $u): ?>
            <tr>
                <td><?= $u['id'] ?></td>
                <td><strong><?= htmlspecialchars($u['nome']) ?></strong></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td>
                    <span class="status-badge status-<?= $u['tipo'] ?>">
                        <?= ucfirst($u['tipo']) ?>
                    </span>
                </td>
                <td>
                    <span class="status-badge <?= $u['ativo'] ? 'status-publicado' : 'status-rascunho' ?>">
                        <?= $u['ativo'] ? 'Ativo' : 'Inativo' ?>
                    </span>
                </td>
                <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                <td class="actions">
                    <?php if ($u['id'] !== (int)$_SESSION['usuario_id']): ?>
                        <div class="dropdown-inline">
                            <select onchange="if(this.value) window.location='/projeto-final/admin/usuarios/?tipo='+this.value+'&id=<?= $u['id'] ?>'">
                                <option value="">Tipo...</option>
                                <option value="admin">Admin</option>
                                <option value="editor">Editor</option>
                                <option value="usuario">Usuário</option>
                            </select>
                        </div>
                        <a href="/projeto-final/admin/usuarios/?toggle=<?= $u['id'] ?>" class="btn btn-sm <?= $u['ativo'] ? 'btn-danger' : 'btn-primary' ?>" onclick="return confirm('<?= $u['ativo'] ? 'Desativar' : 'Ativar' ?> este usuário?')">
                            <i class="fas fa-<?= $u['ativo'] ? 'ban' : 'check' ?>"></i>
                        </a>
                    <?php else: ?>
                        <span class="text-muted">Você</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../components/footer.php'; ?>
