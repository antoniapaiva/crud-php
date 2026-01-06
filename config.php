<?php
session_start();

if (!isset($_SESSION['usuarios'])) {
    $_SESSION['usuarios'] = [
        1 => 'Ana',
        2 => 'Bruno',
        3 => 'Carlos',
        4 => 'Maria',
        5 => 'Antonia',
    ];
}

$usuarios = &$_SESSION['usuarios'];
