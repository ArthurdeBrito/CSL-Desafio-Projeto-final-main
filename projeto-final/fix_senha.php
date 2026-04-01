<?php
require_once __DIR__ . '/config/database.php';

$novaSenha = password_hash('admin123', PASSWORD_DEFAULT);
$stmt = $pdo->prepare("UPDATE usuarios SET senha = ? WHERE email = 'admin@esportsnews.com'");
$stmt->execute([$novaSenha]);

echo "Senha atualizada com sucesso!<br>";
echo "Hash: " . $novaSenha . "<br>";

// Verificar
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = 'admin@esportsnews.com'");
$stmt->execute();
$user = $stmt->fetch();
echo "Verificação: " . (password_verify('admin123', $user['senha']) ? 'OK - senha bate!' : 'ERRO') . "<br>";
echo "<br><a href='/projeto-final/login.php'>Ir para login</a>";
