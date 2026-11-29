<?php

$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "fortea";

$conexao = new mysqli($host, $usuario, $senha, $banco);

if ($conexao->connect_error) {
    die("Erro na conexão: " . $conexao->connect_error);
}

$conexao->set_charset("utf8");

require_once __DIR__ . "/includes/lembrar_me.php";

if (empty($_SESSION['usuario_id']) && !empty($_COOKIE['lembrar_me'])) {

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    loginAutomatico($conexao);
}
?>