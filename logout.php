<?php

session_start();

$primeiroNome = explode(" ", $_SESSION["usuario_nome"] ?? "")[0];

session_unset();
session_destroy();

// Cookie temporário (60s) só para a mensagem de despedida
if ($primeiroNome !== "") {
    setcookie("nome_saindo", $primeiroNome, time() + 60, "/");
}

header("Location: saindo.php");
exit;


session_start();

require_once "conexao.php";

apagarLembrarMe($conexao);

$primeiroNome = explode(" ", $_SESSION["usuario_nome"] ?? "")[0];

session_unset();
session_destroy();

if ($primeiroNome !== "") {
    setcookie("nome_saindo", $primeiroNome, time() + 60, "/");
}

header("Location: saindo.php");
exit;