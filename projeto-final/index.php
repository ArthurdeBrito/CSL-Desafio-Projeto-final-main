<?php
require_once __DIR__ . '/includes/functions.php';

$busca = $_GET['busca'] ?? null;
$categoriaFiltro = $_GET['categoria'] ?? null;

$destaques = buscarNoticiasDestaque(4);
$noticias = buscarNoticias(12, 0, null, $busca);
$categorias = buscarCategorias();

$pageTitle = $busca ? 'Busca: ' . $busca : 'Início';
include __DIR__ . '/components/header.php';
?>

<?php if (!$busca): ?>
<!-- Hero / Destaques -->
<section class="hero-section">
    <?php if (!empty($destaques)): ?>
    <div class="hero-grid">
        <!-- Notícia Principal -->
        <a href="/projeto-final/noticia.php?slug=<?= htmlspecialchars($destaques[0]['slug']) ?>" class="hero-main">
            <div class="hero-img" style="background-image: url('<?= htmlspecialchars($destaques[0]['imagem_url'] ?? 'https://placehold.co/1200x600/DC2626/FFFFFF?text=ESPORTS+NEWS') ?>')"></div>
            <div class="hero-overlay">
                <span class="badge-categoria" style="background-color: <?= htmlspecialchars($destaques[0]['categoria_cor'] ?? '#DC2626') ?>">
                    <?= htmlspecialchars($destaques[0]['categoria_nome'] ?? 'Geral') ?>
                </span>
                <h2 class="hero-title"><?= htmlspecialchars($destaques[0]['titulo']) ?></h2>
                <p class="hero-resumo"><?= htmlspecialchars($destaques[0]['resumo']) ?></p>
                <div class="hero-meta">
                    <span><i class="fas fa-user"></i> <?= htmlspecialchars($destaques[0]['autor_nome'] ?? 'Redação') ?></span>
                    <span><i class="fas fa-clock"></i> <?= tempoRelativo($destaques[0]['created_at']) ?></span>
                </div>
            </div>
        </a>

        <!-- Destaques Laterais -->
        <div class="hero-sidebar">
            <?php for ($i = 1; $i < count($destaques); $i++): ?>
            <a href="/projeto-final/noticia.php?slug=<?= htmlspecialchars($destaques[$i]['slug']) ?>" class="hero-side-card">
                <div class="hero-side-img" style="background-image: url('<?= htmlspecialchars($destaques[$i]['imagem_url'] ?? 'https://placehold.co/600x300/DC2626/FFFFFF?text=NEWS') ?>')"></div>
                <div class="hero-side-overlay">
                    <span class="badge-categoria badge-sm" style="background-color: <?= htmlspecialchars($destaques[$i]['categoria_cor'] ?? '#DC2626') ?>">
                        <?= htmlspecialchars($destaques[$i]['categoria_nome'] ?? 'Geral') ?>
                    </span>
                    <h3><?= htmlspecialchars($destaques[$i]['titulo']) ?></h3>
                    <span class="hero-side-time"><i class="fas fa-clock"></i> <?= tempoRelativo($destaques[$i]['created_at']) ?></span>
                </div>
            </a>
            <?php endfor; ?>
        </div>
    </div>
    <?php endif; ?>
</section>

<!-- Barra de Categorias -->
<section class="categories-bar">
    <div class="container">
        <div class="categories-scroll">
            <a href="/projeto-final/" class="category-pill active">
                <i class="fas fa-fire"></i> Todas
            </a>
            <?php foreach ($categorias as $cat): ?>
            <a href="/projeto-final/categoria.php?slug=<?= htmlspecialchars($cat['slug']) ?>" class="category-pill"
               style="--pill-color: <?= htmlspecialchars($cat['cor']) ?>">
                <?= htmlspecialchars($cat['nome']) ?>
                <span class="pill-count"><?= $cat['total_noticias'] ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($busca): ?>
<section class="search-results-header">
    <div class="container">
        <h2><i class="fas fa-search"></i> Resultados para: <span class="text-red">"<?= htmlspecialchars($busca) ?>"</span></h2>
        <p><?= count($noticias) ?> notícia(s) encontrada(s)</p>
    </div>
</section>
<?php endif; ?>

<!-- Últimas Notícias -->
<section class="news-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">
                <span class="title-accent"></span>
                <?= $busca ? 'Resultados' : 'Últimas Notícias' ?>
            </h2>
        </div>

        <?php if (empty($noticias)): ?>
        <div class="empty-state">
            <i class="fas fa-newspaper"></i>
            <h3>Nenhuma notícia encontrada</h3>
            <p>Tente buscar por outro termo.</p>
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
