<?php
require_once __DIR__ . '/../../includes/auth.php';
exigirAdmin();

$adminPage = basename($_SERVER['PHP_SELF'], '.php');
$adminSection = basename(dirname($_SERVER['PHP_SELF']));
?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Admin') ?> - ESPORTS NEWS Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Orbitron:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="/projeto-final/assets/css/style.css">
    <link rel="stylesheet" href="/projeto-final/assets/css/admin.css">
</head>
<body class="admin-body">
    <!-- Admin Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="admin-sidebar-header">
            <a href="/projeto-final/admin/" class="admin-logo">
                <i class="fas fa-bolt"></i>
                <span>ESPORTS<span class="text-red">NEWS</span></span>
            </a>
            <small>Painel Admin</small>
        </div>

        <nav class="admin-nav">
            <a href="/projeto-final/admin/" class="admin-nav-link <?= $adminSection === 'admin' && $adminPage === 'index' ? 'active' : '' ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="/projeto-final/admin/noticias/" class="admin-nav-link <?= $adminSection === 'noticias' ? 'active' : '' ?>">
                <i class="fas fa-newspaper"></i> Notícias
            </a>
            <a href="/projeto-final/admin/categorias/" class="admin-nav-link <?= $adminSection === 'categorias' ? 'active' : '' ?>">
                <i class="fas fa-tags"></i> Categorias
            </a>
            <a href="/projeto-final/admin/usuarios/" class="admin-nav-link <?= $adminSection === 'usuarios' ? 'active' : '' ?>">
                <i class="fas fa-users"></i> Usuários
            </a>

            <div class="admin-nav-divider"></div>

            <a href="/projeto-final/" class="admin-nav-link">
                <i class="fas fa-globe"></i> Ver Site
            </a>
            <a href="/projeto-final/logout.php" class="admin-nav-link">
                <i class="fas fa-sign-out-alt"></i> Sair
            </a>
        </nav>
    </aside>

    <!-- Admin Content -->
    <div class="admin-main">
        <header class="admin-topbar">
            <button class="admin-menu-btn" id="adminMenuBtn">
                <i class="fas fa-bars"></i>
            </button>
            <div class="admin-topbar-right">
                <button class="theme-toggle" id="themeToggle" title="Alternar tema">
                    <i class="fas fa-moon" id="themeIcon"></i>
                </button>
                <div class="admin-user">
                    <i class="fas fa-user-circle"></i>
                    <span><?= htmlspecialchars($_SESSION['usuario_nome']) ?></span>
                </div>
            </div>
        </header>

        <div class="admin-content">
