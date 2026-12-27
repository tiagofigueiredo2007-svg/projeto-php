<?php
// Coisas usadas em todas as páginas
session_start();
require __DIR__ . '/config.php';

$pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Escapa texto antes de o mostrar (evita XSS)
function e($texto) {
    return htmlspecialchars($texto);
}

// Token CSRF: prova que o formulário veio do nosso site
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
    http_response_code(403);
    exit('Pedido inválido');
}
