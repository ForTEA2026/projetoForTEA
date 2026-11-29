<?php

ini_set('display_errors', '0');
error_reporting(E_ALL);

$config = file_exists(__DIR__ . '/config.local.php')
    ? require __DIR__ . '/config.local.php'
    : [];

$host    = getenv('DB_HOST') ?: ($config['host']  ?? 'localhost');
$porta   = getenv('DB_PORT') ?: ($config['porta'] ?? 3306);
$usuario = getenv('DB_USER') ?: ($config['user']  ?? 'root');
$senha   = getenv('DB_PASS') ?: ($config['senha'] ?? '');
$banco   = getenv('DB_NAME') ?: ($config['banco'] ?? '');

$conexao = mysqli_init();

$flags = 0;

// Fora do XAMPP (Render + Aiven) a conexão precisa ser segura
if ($host !== 'localhost' && $host !== '127.0.0.1') {

    $ca = __DIR__ . '/ca.pem';

    if (file_exists($ca)) {
        $conexao->ssl_set(null, null, $ca, null, null);
        $flags = MYSQLI_CLIENT_SSL;
    } else {
        $flags = MYSQLI_CLIENT_SSL | MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT;
    }

}

try {

    $conexao->real_connect($host, $usuario, $senha, $banco, (int) $porta, null, $flags);
    $conexao->set_charset("utf8mb4");

} catch (Throwable $e) {

    error_log("Erro de conexão com o banco: " . $e->getMessage());
    die("Não foi possível conectar ao banco de dados.");

}

require_once __DIR__ . "/includes/lembrar_me.php";

if (empty($_SESSION['usuario_id']) && !empty($_COOKIE['lembrar_me'])) {

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    loginAutomatico($conexao);
}