<?php

session_start();

require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";

    $sql = "SELECT id, nome, email, senha
            FROM usuarios
            WHERE email = ?";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $resultado = $stmt->get_result();
    $usuario = $resultado->fetch_assoc();

    $stmt->close();

    if (!$usuario) {
        header("Location: login.php?erro=email");
        exit;
    }

    if (!password_verify($senha, $usuario["senha"])) {
        header("Location: login.php?erro=senha");
        exit;
    }

    session_regenerate_id(true);

    $_SESSION["usuario_id"] = $usuario["id"];
    $_SESSION["usuario_nome"] = $usuario["nome"];
    $_SESSION["usuario_email"] = $usuario["email"];

    header("Location: entrando.php");
    exit;

    if (isset($_POST["lembrar"])) {
    criarLembrarMe($conexao, $usuario["id"]);
}
}

header("Location: login.php");
exit;