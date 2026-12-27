<?php
require 'inc.php';
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $perfil = ($_POST['perfil'] ?? '') === 'profissional' ? 'profissional' : 'cliente';

    if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $erro = 'Preenche tudo (password com pelo menos 8 caracteres).';
    } else {
        try {
            $q = $pdo->prepare('INSERT INTO users (nome, email, password, perfil) VALUES (?, ?, ?, ?)');
            $q->execute([$nome, $email, password_hash($password, PASSWORD_DEFAULT), $perfil]);
            header('Location: login.php');
            exit;
        } catch (PDOException $ex) {
            if ($ex->getCode() != 23000) throw $ex;
            $erro = 'Esse email já está registado.';
        }
    }
}
?>
<!doctype html>
<meta charset="utf-8">
<h1>Registo</h1>
<p><?= e($erro) ?></p>
<form method="post">
    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
    <p>Nome: <input name="nome" required></p>
    <p>Email: <input type="email" name="email" required></p>
    <p>Password: <input type="password" name="password" minlength="8" required></p>
    <p>Sou: <select name="perfil">
        <option value="cliente">Cliente</option>
        <option value="profissional">Profissional</option>
    </select></p>
    <button>Registar</button>
</form>
<a href="login.php">Já tenho conta</a>
