<?php
$pageTitle = 'Nova Notícia';
require_once __DIR__ . '/../components/header.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

$categorias = $pdo->query("SELECT * FROM categorias ORDER BY nome")->fetchAll();
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $resumo = trim($_POST['resumo'] ?? '');
    $conteudo = $_POST['conteudo'] ?? '';
    $imagemUrl = trim($_POST['imagem_url'] ?? '');
    $categoriaId = (int)($_POST['categoria_id'] ?? 0);
    $destaque = isset($_POST['destaque']) ? 1 : 0;
    $status = $_POST['status'] ?? 'rascunho';
    $slug = criarSlug($titulo);

    if (empty($titulo) || empty($conteudo)) {
        $erro = 'Título e conteúdo são obrigatórios.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO noticias (titulo, slug, resumo, conteudo, imagem_url, categoria_id, autor_id, destaque, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$titulo, $slug, $resumo, $conteudo, $imagemUrl ?: null, $categoriaId ?: null, $_SESSION['usuario_id'], $destaque, $status]);
        header('Location: /projeto-final/admin/noticias/?msg=criado');
        exit;
    }
}
?>

<div class="admin-page-header">
    <h1><i class="fas fa-plus"></i> Nova Notícia</h1>
    <a href="/projeto-final/admin/noticias/" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Voltar</a>
</div>

<?php if ($erro): ?>
<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($erro) ?></div>
<?php endif; ?>

<div class="admin-card">
    <form method="POST" class="admin-form">
        <div class="form-row">
            <div class="form-group form-group-lg">
                <label for="titulo">Título *</label>
                <input type="text" id="titulo" name="titulo" required value="<?= htmlspecialchars($titulo ?? '') ?>" placeholder="Título da notícia">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="categoria_id">Categoria</label>
                <select id="categoria_id" name="categoria_id">
                    <option value="">Selecione...</option>
                    <?php foreach ($categorias as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= ($categoriaId ?? '') == $cat['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['nome']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="rascunho" <?= ($status ?? '') === 'rascunho' ? 'selected' : '' ?>>Rascunho</option>
                    <option value="publicado" <?= ($status ?? '') === 'publicado' ? 'selected' : '' ?>>Publicado</option>
                </select>
            </div>
            <div class="form-group form-check-group">
                <label>
                    <input type="checkbox" name="destaque" <?= !empty($destaque) ? 'checked' : '' ?>>
                    Destaque na home
                </label>
            </div>
        </div>

        <div class="form-group">
            <label for="imagem_url">URL da Imagem</label>
            <input type="url" id="imagem_url" name="imagem_url" value="<?= htmlspecialchars($imagemUrl ?? '') ?>" placeholder="https://exemplo.com/imagem.jpg">
        </div>

        <div class="form-group">
            <label for="resumo">Resumo</label>
            <textarea id="resumo" name="resumo" rows="3" placeholder="Breve resumo da notícia"><?= htmlspecialchars($resumo ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label for="conteudo">Conteúdo * (aceita HTML)</label>
            <textarea id="conteudo" name="conteudo" rows="12" required placeholder="Conteúdo completo da notícia. Use tags HTML como <p>, <strong>, <h3>..."><?= htmlspecialchars($conteudo ?? '') ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Salvar Notícia</button>
            <a href="/projeto-final/admin/noticias/" class="btn btn-outline">Cancelar</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../components/footer.php'; ?>
