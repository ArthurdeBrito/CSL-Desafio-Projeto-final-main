<?php
require_once __DIR__ . '/includes/auth.php';

if (estaLogado()) {
    header('Location: /projeto-final/index.php');
    exit;
}

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if (empty($email) || empty($senha)) {
        $erro = 'Preencha todos os campos.';
    } else {
        $resultado = login($email, $senha);
        if ($resultado['sucesso']) {
            header('Location: /projeto-final/index.php');
            exit;
        } else {
            $erro = $resultado['erro'];
        }
    }
}

$pageTitle = 'Login';
?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> - ESPORTS NEWS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Orbitron:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="/projeto-final/assets/css/style.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <a href="/projeto-final/" class="auth-logo">
                    <i class="fas fa-bolt"></i>
                    <span>ESPORTS<span class="text-red">NEWS</span></span>
                </a>
                <p class="auth-subtitle">Entre na sua conta</p>
            </div>

            <?php if ($erro): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($erro) ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="auth-form">
                <div class="form-group">
                    <label for="email"><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" id="email" name="email" required
                           value="<?= htmlspecialchars($email ?? '') ?>"
                           placeholder="seu@email.com">
                </div>

                <div class="form-group">
                    <label for="senha"><i class="fas fa-lock"></i> Senha</label>
                    <input type="password" id="senha" name="senha" required
                           placeholder="Sua senha">
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-sign-in-alt"></i> Entrar
                </button>
            </form>

            <div class="auth-footer">
                <p>Ainda no tem conta? <a href="/projeto-final/registro.php">Criar conta</a></p>
            </div>
        </div>
    </div>

    <script src="/projeto-final/assets/js/main.js"></script>
</body>
</html>
