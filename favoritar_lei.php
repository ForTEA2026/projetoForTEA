<?php

session_start();

require_once "conexao.php";

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['usuario_id'])) {
    http_response_code(401);
    echo json_encode(['erro' => 'login']);
    exit;
}

$usuarioId = (int) $_SESSION['usuario_id'];
$titulo    = trim($_POST['titulo'] ?? '');
$lei       = trim($_POST['lei'] ?? '');
$url       = trim($_POST['url'] ?? '');
$tipo      = 'lei';

if ($titulo === '') {
    http_response_code(400);
    echo json_encode(['erro' => 'dados']);
    exit;
}

try {

    // Já está favoritada?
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

        // medico_nome é NOT NULL na tabela, então vai vazio para as leis
        $medicoNome = '';

        $ins = $conexao->prepare(
            "INSERT INTO favoritos (usuario_id, tipo, titulo, medico_nome, especialidade, url)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $ins->bind_param("isssss", $usuarioId, $tipo, $titulo, $medicoNome, $lei, $url);
        $ins->execute();

        echo json_encode(['favoritado' => true]);
    }

} catch (Throwable $e) {

    error_log("favoritar_lei: " . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        'erro'    => 'servidor',
        'detalhe' => $e->getMessage() // TESTE: apague esta linha quando tudo funcionar
    ]);
}