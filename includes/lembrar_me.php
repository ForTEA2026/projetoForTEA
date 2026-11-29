<?php

function opcoesCookieLembrar($expira) {
    return [
        'expires'  => $expira,
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax'
    ];
}

function criarLembrarMe($conexao, $usuarioId) {

    $seletor   = bin2hex(random_bytes(12));
    $validador = bin2hex(random_bytes(32));
    $hash      = hash('sha256', $validador);
    $expira    = time() + 60 * 60 * 24 * 30; // 30 dias
    $expiraSql = date('Y-m-d H:i:s', $expira);

    $stmt = $conexao->prepare(
        "INSERT INTO login_tokens (usuario_id, seletor, validador_hash, expira_em)
         VALUES (?, ?, ?, ?)"
    );

    if ($stmt) {
        $stmt->bind_param("isss", $usuarioId, $seletor, $hash, $expiraSql);
        $stmt->execute();
        $stmt->close();
    }

    setcookie('lembrar_me', $seletor . ':' . $validador, opcoesCookieLembrar($expira));
}

function apagarLembrarMe($conexao) {

    if (!empty($_COOKIE['lembrar_me'])) {

        $partes = explode(':', $_COOKIE['lembrar_me'], 2);

        $stmt = $conexao->prepare("DELETE FROM login_tokens WHERE seletor = ?");

        if ($stmt) {
            $stmt->bind_param("s", $partes[0]);
            $stmt->execute();
            $stmt->close();
        }
    }

    setcookie('lembrar_me', '', opcoesCookieLembrar(time() - 3600));
}

function loginAutomatico($conexao) {

    if (!empty($_SESSION['usuario_id']) || empty($_COOKIE['lembrar_me'])) {
        return;
    }

    $partes = explode(':', $_COOKIE['lembrar_me'], 2);

    if (count($partes) !== 2) {
        apagarLembrarMe($conexao);
        return;
    }

    [$seletor, $validador] = $partes;

    $stmt = $conexao->prepare(
        "SELECT t.usuario_id, t.validador_hash, t.expira_em, u.nome, u.email
         FROM login_tokens t
         JOIN usuarios u ON u.id = t.usuario_id
         WHERE t.seletor = ?
         LIMIT 1"
    );

    if (!$stmt) {
        return;
    }

    $stmt->bind_param("s", $seletor);
    $stmt->execute();
    $linha = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (
        !$linha ||
        strtotime($linha['expira_em']) < time() ||
        !hash_equals($linha['validador_hash'], hash('sha256', $validador))
    ) {
        apagarLembrarMe($conexao);
        return;
    }

    session_regenerate_id(true);

    $_SESSION['usuario_id']    = $linha['usuario_id'];
    $_SESSION['usuario_nome']  = $linha['nome'];
    $_SESSION['usuario_email'] = $linha['email'];

    // Troca o token a cada entrada automática
    apagarLembrarMe($conexao);
    criarLembrarMe($conexao, $linha['usuario_id']);
}