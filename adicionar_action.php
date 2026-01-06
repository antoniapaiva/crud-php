<?php
require 'config.php';

$nome = $_POST['nome'] ?? null;

if ($nome) {
    $novoId = empty($usuarios) ? 1 : max(array_keys($usuarios)) + 1;
    $usuarios[$novoId] = $nome;
}

header('Location: index.php');
exit;
