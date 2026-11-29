<?php

session_start();

require_once "conexao.php";

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['usuario_id'])) {
    http_response_code(401);
    echo json_encode(['erro' => 'login']);
    exit;
}

$usuarioId      = (int) $_SESSION['usuario_id'];
$profissionalId = (int) ($_POST['id'] ?? 0);
$url            = trim($_POST['url'] ?? '');
$tipo           = 'profissional';

if ($profissionalId <= 0) {
    http_response_code(400);
    echo json_encode(['erro' => 'dados']);
    exit;
}

try {

    // Nome e especialidade vêm do banco (não do navegador)
    $stmt = $conexao->prepare(
        "SELECT nome, especialidade FROM profissionais WHERE id = ? LIMIT 1"
    );
    $stmt->bind_param("i", $profissionalId);
    $stmt->execute();

    $profissional = $stmt->get_result()->fetch_assoc();

    if (!$profissional) {
        http_response_code(404);
        echo json_encode(['erro' => 'nao_encontrado']);
        exit;
    }

    $titulo        = $profissional['nome'];
    $especialidade = $profissional['especialidade'] ?? '';

    // Só aceita link relativo no formato pagina.php#prof-ID
    if (!preg_match('/^[A-Za-z0-9_\-\.]+\.php#prof-\d+$/', $url)) {
        $url = 'profissionais.php#prof-' . $profissionalId;
    }

    // Já está favoritado?
    $stmt = $conexao->prepare(
        "SELECT id FROM favoritos WHERE usuario_id = ? AND tipo = ? AND titulo = ? LIMIT 1"
    );
    $stmt->bind_param("iss", $usuarioId, $tipo, $titulo);
    $stmt->execute();

    $existe = $stmt->get_result()->fetch_assoc();

    if ($existe) {

        $del = $conexao->prepare(
            "DELETE FROM favoritos WHERE id = ? AND usuario_id = ?"
        );
        $del->bind_param("ii", $existe['id'], $usuarioId);
        $del->execute();

        echo json_encode(['favoritado' => false]);

    } else {

        // medico_nome é NOT NULL na tabela favoritos: recebe o nome do profissional
        $ins = $conexao->prepare(
            "INSERT INTO favoritos (usuario_id, tipo, titulo, medico_nome, especialidade, url)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $ins->bind_param("isssss", $usuarioId, $tipo, $titulo, $titulo, $especialidade, $url);
        $ins->execute();

        echo json_encode(['favoritado' => true]);
    }

} catch (Throwable $e) {

    error_log("favoritar_profissional: " . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        'erro'    => 'servidor',
        'detalhe' => $e->getMessage() // TESTE: apague esta linha quando tudo funcionar
    ]);
}