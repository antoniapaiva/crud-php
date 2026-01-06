<?php
require 'config.php';

$id   = $_GET['id'] ?? null;
$nome = $_POST['nome'] ?? null;

if ($id && $nome && isset($usuarios[$id])) {
    $usuarios[$id] = $nome;
}

header('Location: index.php');
exit;
