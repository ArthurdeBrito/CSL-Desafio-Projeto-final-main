<?php
require_once __DIR__ . '/includes/functions.php';

$slug = $_GET['slug'] ?? '';
if (empty($slug)) {
    header('Location: /projeto-final/');
    exit;
}

$categoria = buscarCategoriaPorSlug($slug);
if (!$categoria) {
    header('Location: /projeto-final/');
    exit;
}

$noticias = buscarNoticias(20, 0, $categoria['id']);
$categorias = buscarCategorias();

$pageTitle = $categoria['nome'];
include __DIR__ . '/components/header.php';
?>

<!-- Category Header -->
<section class="category-header" style="--cat-color: <?= htmlspecialchars($categoria['cor']) ?>">
    <div class="container">
        <div class="category-info">
            <h1><i class="fas fa-<?= htmlspecialchars($categoria['icone'] ?? 'gamepad') ?>"></i> <?= htmlspecialchars($categoria['nome']) ?></h1>
            <?php if ($categoria['descricao']): ?>
            <p><?= htmlspecialchars($categoria['descricao']) ?></p>
            <?php endif; ?>
            <span class="category-count"><?= count($noticias) ?> notícia(s)</span>
        </div>
    </div>
</section>

<!-- Barra de Categorias -->
<section class="categories-bar">
    <div class="container">
        <div class="categories-scroll">
            <a href="/projeto-final/" class="category-pill">
                <i class="fas fa-fire"></i> Todas
            </a>
            <?php foreach ($categorias as $cat): ?>
            <a href="/projeto-final/categoria.php?slug=<?= htmlspecialchars($cat['slug']) ?>"
               class="category-pill <?= $cat['slug'] === $slug ? 'active' : '' ?>"
               style="--pill-color: <?= htmlspecialchars($cat['cor']) ?>">
                <?= htmlspecialchars($cat['nome']) ?>
                <span class="pill-count"><?= $cat['total_noticias'] ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Notícias da Categoria -->
<section class="news-section">
    <div class="container">
        <?php if (empty($noticias)): ?>
        <div class="empty-state">
            <i class="fas fa-newspaper"></i>
            <h3>Nenhuma notícia nesta categoria</h3>
            <p>Volte mais tarde para conferir novidades.</p>
            <a href="/projeto-final/" class="btn btn-primary">Voltar ao Início</a>
        </div>
        <?php else: ?>
        <div class="news-grid">
            <?php foreach ($noticias as $noticia): ?>
            <article class="news-card">
                <a href="/projeto-final/noticia.php?slug=<?= htmlspecialchars($noticia['slug']) ?>" class="news-card-img">
                    <img src="<?= htmlspecialchars($noticia['imagem_url'] ?? 'https://placehold.co/600x300/1a1a2e/FFFFFF?text=ESPORTS') ?>"
                         alt="<?= htmlspecialchars($noticia['titulo']) ?>" loading="lazy">
                    <span class="badge-categoria badge-sm" style="background-color: <?= htmlspecialchars($noticia['categoria_cor'] ?? '#DC2626') ?>">
                        <?= htmlspecialchars($noticia['categoria_nome'] ?? 'Geral') ?>
                    </span>
                </a>
                <div class="news-card-body">
                    <a href="/projeto-final/noticia.php?slug=<?= htmlspecialchars($noticia['slug']) ?>">
                        <h3 class="news-card-title"><?= htmlspecialchars($noticia['titulo']) ?></h3>
                    </a>
                    <p class="news-card-resumo"><?= htmlspecialchars($noticia['resumo']) ?></p>
                    <div class="news-card-meta">
                        <span><i class="fas fa-user"></i> <?= htmlspecialchars($noticia['autor_nome'] ?? 'Redação') ?></span>
                        <span><i class="fas fa-clock"></i> <?= tempoRelativo($noticia['created_at']) ?></span>
                        <span><i class="fas fa-eye"></i> <?= $noticia['visualizacoes'] ?></span>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/components/footer.php'; ?>
