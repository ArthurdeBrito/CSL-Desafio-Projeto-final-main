<?php
require_once __DIR__ . '/includes/auth.php';

if (estaLogado()) {
    header('Location: /projeto-final/index.php');
    exit;
}

$erro = '';
$sucesso = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirmarSenha = $_POST['confirmar_senha'] ?? '';

    if (empty($nome) || empty($email) || empty($senha)) {
        $erro = 'Preencha todos os campos.';
    } elseif (strlen($senha) < 6) {
        $erro = 'A senha deve ter pelo menos 6 caracteres.';
    } elseif ($senha !== $confirmarSenha) {
        $erro = 'As senhas não coincidem.';
    } else {
        $resultado = registrarUsuario($nome, $email, $senha);
        if ($resultado['sucesso']) {
            login($email, $senha);
            header('Location: /projeto-final/index.php');
            exit;
        } else {
            $erro = $resultado['erro'];
        }
    }
}

$pageTitle = 'Criar Conta';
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
                <p class="auth-subtitle">Crie sua conta</p>
            </div>

            <?php if ($erro): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($erro) ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="auth-form">
                <div class="form-group">
                    <label for="nome"><i class="fas fa-user"></i> Nome</label>
                    <input type="text" id="nome" name="nome" required
                           value="<?= htmlspecialchars($nome ?? '') ?>"
                           placeholder="Seu nome completo">
                </div>

                <div class="form-group">
                    <label for="email"><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" id="email" name="email" required
                           value="<?= htmlspecialchars($email ?? '') ?>"
                           placeholder="seu@email.com">
                </div>

                <div class="form-group">
                    <label for="senha"><i class="fas fa-lock"></i> Senha</label>
                    <input type="password" id="senha" name="senha" required
                           placeholder="Mínimo 6 caracteres" minlength="6">
                </div>

                <div class="form-group">
                    <label for="confirmar_senha"><i class="fas fa-lock"></i> Confirmar Senha</label>
                    <input type="password" id="confirmar_senha" name="confirmar_senha" required
                           placeholder="Repita a senha">
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-user-plus"></i> Criar Conta
                </button>
            </form>

            <div class="auth-footer">
                <p>Já tem conta? <a href="/projeto-final/login.php">Fazer login</a></p>
            </div>
        </div>
    </div>

    <script src="/projeto-final/assets/js/main.js"></script>
</body>
</html>
