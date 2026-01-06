<?php
require 'config.php';

$id = $_GET['id'] ?? null;

if (!$id || !isset($usuarios[$id])) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuário</title>
</head>
<body>

<h2>Editar usuário</h2>

<form method="post" action="editar_action.php?id=<?= $id ?>">
    <input type="text" name="nome" value="<?= htmlspecialchars($usuarios[$id]) ?>" required>
    <button type="submit">Atualizar</button>
</form>

<a href="index.php">Voltar</a>

</body>
</html>
