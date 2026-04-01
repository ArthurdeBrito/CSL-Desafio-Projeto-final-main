<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

function registrarUsuario($nome, $email, $senha, $tipo = 'usuario') {
    global $pdo;

    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        return ['sucesso' => false, 'erro' => 'Este email já está cadastrado.'];
    }

    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, tipo) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nome, $email, $senhaHash, $tipo]);

    return ['sucesso' => true, 'id' => $pdo->lastInsertId()];
}

function login($email, $senha) {
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ? AND ativo = 1");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($senha, $usuario['senha'])) {
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['usuario_email'] = $usuario['email'];
        $_SESSION['usuario_tipo'] = $usuario['tipo'];
        return ['sucesso' => true];
    }

    return ['sucesso' => false, 'erro' => 'Email ou senha incorretos.'];
}

function logout() {
    session_destroy();
    header('Location: /projeto-final/login.php');
    exit;
}

function estaLogado() {
    return isset($_SESSION['usuario_id']);
}

function ehAdmin() {
    return isset($_SESSION['usuario_tipo']) && $_SESSION['usuario_tipo'] === 'admin';
}

function ehEditor() {
    return isset($_SESSION['usuario_tipo']) && in_array($_SESSION['usuario_tipo'], ['admin', 'editor']);
}

function exigirLogin() {
    if (!estaLogado()) {
        header('Location: /projeto-final/login.php');
        exit;
    }
}

function exigirAdmin() {
    exigirLogin();
    if (!ehAdmin()) {
        header('Location: /projeto-final/index.php');
        exit;
    }
}

function usuarioAtual() {
    if (!estaLogado()) return null;
    return [
        'id' => $_SESSION['usuario_id'],
        'nome' => $_SESSION['usuario_nome'],
        'email' => $_SESSION['usuario_email'],
        'tipo' => $_SESSION['usuario_tipo']
    ];
}
