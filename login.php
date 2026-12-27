<?php
require 'inc.php';
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $q = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $q->execute([trim($_POST['email'] ?? '')]);
    $user = $q->fetch();

    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nome'] = $user['nome'];
        $_SESSION['perfil'] = $user['perfil'];
        header('Location: index.php');
        exit;
    }
    $erro = 'Email ou password errados.';
}
?>
<!doctype html>
<meta charset="utf-8">
<h1>Login</h1>
<p><?= e($erro) ?></p>
<form method="post">
    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
    <p>Email: <input type="email" name="email" required></p>
    <p>Password: <input type="password" name="password" required></p>
    <button>Entrar</button>
</form>
<a href="registo.php">Criar conta</a>
