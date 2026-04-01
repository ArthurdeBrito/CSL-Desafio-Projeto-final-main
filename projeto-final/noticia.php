<?php
require_once __DIR__ . '/includes/functions.php';

$slug = $_GET['slug'] ?? '';
if (empty($slug)) {
    header('Location: /projeto-final/');
    exit;
}

$noticia = buscarNoticiaPorSlug($slug);
if (!$noticia) {
    header('Location: /projeto-final/');
    exit;
}

incrementarVisualizacao($noticia['id']);

// Buscar notícias relacionadas (mesma categoria)
global $pdo;
$stmt = $pdo->prepare("SELECT n.*, c.nome as categoria_nome, c.slug as categoria_slug, c.cor as categoria_cor
        FROM noticias n
        LEFT JOIN categorias c ON n.categoria_id = c.id
        WHERE n.status = 'publicado' AND n.id != ? AND n.categoria_id = ?
        ORDER BY n.created_at DESC LIMIT 4");
$stmt->execute([$noticia['id'], $noticia['categoria_id']]);
$relacionadas = $stmt->fetchAll();

$pageTitle = $noticia['titulo'];
include __DIR__ . '/components/header.php';
?>

<article class="article-page">
    <div class="container">
        <!-- Breadcrumb -->
        <nav class="breadcrumb">
            <a href="/projeto-final/">Início</a>
            <i class="fas fa-chevron-right"></i>
            <a href="/projeto-final/categoria.php?slug=<?= htmlspecialchars($noticia['categoria_slug'] ?? '') ?>">
                <?= htmlspecialchars($noticia['categoria_nome'] ?? 'Geral') ?>
            </a>
            <i class="fas fa-chevron-right"></i>
            <span><?= htmlspecialchars($noticia['titulo']) ?></span>
        </nav>

        <div class="article-layout">
            <!-- Conteúdo Principal -->
            <div class="article-main">
                <header class="article-header">
                    <span class="badge-categoria" style="background-color: <?= htmlspecialchars($noticia['categoria_cor'] ?? '#DC2626') ?>">
                        <?= htmlspecialchars($noticia['categoria_nome'] ?? 'Geral') ?>
                    </span>
                    <h1 class="article-title"><?= htmlspecialchars($noticia['titulo']) ?></h1>
                    <p class="article-resumo"><?= htmlspecialchars($noticia['resumo']) ?></p>

                    <div class="article-meta">
                        <div class="article-author">
                            <div class="author-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <strong><?= htmlspecialchars($noticia['autor_nome'] ?? 'Redação') ?></strong>
                                <span><?= formatarData($noticia['created_at']) ?></span>
                            </div>
                        </div>
                        <div class="article-stats">
                            <span><i class="fas fa-eye"></i> <?= $noticia['visualizacoes'] + 1 ?> views</span>
                            <span><i class="fas fa-clock"></i> <?= tempoRelativo($noticia['created_at']) ?></span>
                        </div>
                    </div>
                </header>

                <?php if ($noticia['imagem_url']): ?>
                <div class="article-image">
                    <img src="<?= htmlspecialchars($noticia['imagem_url']) ?>" alt="<?= htmlspecialchars($noticia['titulo']) ?>">
                </div>
                <?php endif; ?>

                <div class="article-content">
                    <?= $noticia['conteudo'] ?>
                </div>

                <!-- Share -->
                <div class="article-share">
                    <span>Compartilhar:</span>
                    <div class="share-buttons">
                        <a href="#" class="share-btn share-twitter" title="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="share-btn share-facebook" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="share-btn share-whatsapp" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <aside class="article-sidebar">
                <?php if (!empty($relacionadas)): ?>
                <div class="sidebar-section">
                    <h3 class="sidebar-title">
                        <span class="title-accent"></span>
                        Notícias Relacionadas
                    </h3>
                    <?php foreach ($relacionadas as $rel): ?>
                    <a href="/projeto-final/noticia.php?slug=<?= htmlspecialchars($rel['slug']) ?>" class="sidebar-card">
                        <div class="sidebar-card-img">
                            <img src="<?= htmlspecialchars($rel['imagem_url'] ?? 'https://placehold.co/300x150/1a1a2e/FFFFFF?text=NEWS') ?>"
                                 alt="<?= htmlspecialchars($rel['titulo']) ?>" loading="lazy">
                        </div>
                        <div class="sidebar-card-body">
                            <h4><?= htmlspecialchars($rel['titulo']) ?></h4>
                            <span class="sidebar-card-time"><?= tempoRelativo($rel['created_at']) ?></span>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <!-- Categorias na Sidebar -->
                <div class="sidebar-section">
                    <h3 class="sidebar-title">
                        <span class="title-accent"></span>
                        Categorias
                    </h3>
                    <ul class="sidebar-categories">
                        <?php
                        $sidebar_cats = buscarCategorias();
                        foreach ($sidebar_cats as $cat): ?>
                        <li>
                            <a href="/projeto-final/categoria.php?slug=<?= htmlspecialchars($cat['slug']) ?>">
                                <span><?= htmlspecialchars($cat['nome']) ?></span>
                                <span class="cat-count"><?= $cat['total_noticias'] ?></span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </aside>
        </div>
    </div>
</article>

<?php include __DIR__ . '/components/footer.php'; ?>
