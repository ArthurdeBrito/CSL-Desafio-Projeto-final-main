<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$paginaAtual = basename($_SERVER['PHP_SELF'], '.php');
$categorias_nav = [];
try {
    require_once __DIR__ . '/../config/database.php';
    $stmt_nav = $pdo->query("SELECT nome, slug FROM categorias ORDER BY nome");
    $categorias_nav = $stmt_nav->fetchAll();
} catch (Exception $e) {}
?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'ESPORTS NEWS') ?> - ESPORTS NEWS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Orbitron:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="/projeto-final/assets/css/style.css">
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container top-bar-content">
            <div class="top-bar-left">
                <span><i class="fas fa-calendar"></i> <?= date('d/m/Y') ?></span>
                <span class="separator">|</span>
                <span><i class="fas fa-gamepad"></i> Portal de Esports</span>
            </div>
            <div class="top-bar-right">
                <button class="theme-toggle" id="themeToggle" title="Alternar tema">
                    <i class="fas fa-moon" id="themeIcon"></i>
                </button>
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <span class="user-greeting">Olá, <?= htmlspecialchars($_SESSION['usuario_nome']) ?></span>
                    <?php if ($_SESSION['usuario_tipo'] === 'admin'): ?>
                        <a href="/projeto-final/admin/" class="top-link"><i class="fas fa-cog"></i> Admin</a>
                    <?php endif; ?>
                    <a href="/projeto-final/logout.php" class="top-link"><i class="fas fa-sign-out-alt"></i> Sair</a>
                <?php else: ?>
                    <a href="/projeto-final/login.php" class="top-link"><i class="fas fa-sign-in-alt"></i> Entrar</a>
                    <a href="/projeto-final/registro.php" class="top-link"><i class="fas fa-user-plus"></i> Cadastrar</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Header Principal -->
    <header class="main-header">
        <div class="container header-content">
            <a href="/projeto-final/" class="logo">
                <i class="fas fa-bolt logo-icon"></i>
                <div class="logo-text">
                    <span class="logo-name">ESPORTS<span class="text-red">NEWS</span></span>
                    <span class="logo-tagline">UM UNIVERSO DE ESPORTS EM UM SÓ LUGAR</span>
                </div>
            </a>

            <button class="mobile-menu-btn" id="mobileMenuBtn">
                <i class="fas fa-bars"></i>
            </button>

            <nav class="main-nav" id="mainNav">
                <a href="/projeto-final/" class="nav-link <?= $paginaAtual === 'index' ? 'active' : '' ?>">
                    <i class="fas fa-home"></i> Início
                </a>
                <div class="nav-dropdown">
                    <a href="#" class="nav-link dropdown-trigger">
                        <i class="fas fa-th-large"></i> Categorias <i class="fas fa-chevron-down"></i>
                    </a>
                    <div class="dropdown-menu">
                        <?php foreach ($categorias_nav as $cat): ?>
                            <a href="/projeto-final/categoria.php?slug=<?= htmlspecialchars($cat['slug']) ?>" class="dropdown-item">
                                <?= htmlspecialchars($cat['nome']) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <form class="nav-search" action="/projeto-final/index.php" method="GET">
                    <input type="text" name="busca" placeholder="Buscar notícias..."
                           value="<?= htmlspecialchars($_GET['busca'] ?? '') ?>">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </nav>
        </div>
    </header>

    <main class="main-content">
