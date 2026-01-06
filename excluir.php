<?php
require 'config.php';

$id = $_GET['id'] ?? null;

if ($id && isset($usuarios[$id])) {
    unset($usuarios[$id]);
}

header('Location: index.php');
exit;
