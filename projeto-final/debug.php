<?php
session_start();
require_once __DIR__ . '/config/database.php';

// RESETAR SENHA DO ADMIN
$novoHash = password_hash('admin123', PASSWORD_DEFAULT);
$stmt = $pdo->prepare("UPDATE usuarios SET senha = ? WHERE email = ?");
$stmt->execute([$novoHash, 'admin@esportsnews.com']);

// VERIFICAR
$stmt2 = $pdo->prepare("SELECT senha FROM usuarios WHERE email = ?");
$stmt2->execute(['admin@esportsnews.com']);
$hashSalvo = $stmt2->fetchColumn();

echo "<h3>Senha resetada!</h3>";
echo "Hash gerado: " . htmlspecialchars($novoHash) . "<br>";
echo "Hash no banco: " . htmlspecialchars($hashSalvo) . "<br>";
echo "Hashes iguais: " . ($novoHash === $hashSalvo ? 'SIM' : 'NÃO') . "<br>";
echo "password_verify: " . (password_verify('admin123', $hashSalvo) ? '<b style="color:green">OK!</b>' : '<b style="color:red">FALHOU</b>') . "<br>";
echo "<br><a href='/projeto-final/login.php'>Ir para Login</a>";
