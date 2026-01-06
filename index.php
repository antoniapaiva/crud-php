<?php
require 'config.php';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>CRUD PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        table {
            border-collapse: collapse;
            width: 60%;
        }

        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
        }

        a {
            margin: 0 5px;
        }
    </style>
</head>
<body>

<h2>Lista de Usuários</h2>

<a href="adicionar.php"> Adicionar usuário</a>

<br><br>

<table>
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Ações</th>
    </tr>

    <?php foreach ($usuarios as $id => $nome): ?>
        <tr>
            <td><?= $id ?></td>
            <td><?= htmlspecialchars($nome) ?></td>
            <td>
                <a href="editar.php?id=<?= $id ?>">Editar</a>
                |
                <a href="excluir.php?id=<?= $id ?>"
                   onclick="return confirm('Deseja excluir este usuário?')">
                   Excluir
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
