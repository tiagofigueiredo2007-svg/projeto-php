<?php
require 'inc.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!doctype html>
<meta charset="utf-8">
<h1>Olá, <?= e($_SESSION['nome']) ?></h1>
<p>Perfil: <?= e($_SESSION['perfil']) ?></p>
<form method="post" action="logout.php">
    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
    <button>Sair</button>
</form>
