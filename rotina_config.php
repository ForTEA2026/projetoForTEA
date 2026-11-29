<?php
session_start();

$config = file_exists(__DIR__ . '/config.local.php')
    ? require __DIR__ . '/config.local.php'
    : [];

$host    = getenv('DB_HOST') ?: ($config['host']  ?? 'localhost');
$porta   = getenv('DB_PORT') ?: ($config['porta'] ?? 3306);
$usuario = getenv('DB_USER') ?: ($config['user']  ?? 'root');
$senha   = getenv('DB_PASS') ?: ($config['senha'] ?? '');
$banco   = getenv('DB_NAME') ?: ($config['banco'] ?? 'fortea');

$opcoes = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

// Fora do XAMPP (Render + Aiven) a conexão precisa ser segura
if ($host !== 'localhost' && $host !== '127.0.0.1') {

    $ca = file_exists(__DIR__ . '/ca.pem')
        ? __DIR__ . '/ca.pem'
        : __DIR__ . '/../ca.pem';

    if (file_exists($ca)) {
        $opcoes[PDO::MYSQL_ATTR_SSL_CA] = $ca;
    } else {
        $opcoes[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
    }

}

try {

    $pdo = new PDO(
        "mysql:host=$host;port=$porta;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha,
        $opcoes
    );

} catch (Throwable $e) {

    error_log("Erro de conexão (PDO): " . $e->getMessage());
    die("Não foi possível conectar ao banco de dados.");

}

if (!function_exists('h')) {
    function h($v) {
        return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('csrf')) {
    function csrf() {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return '<input type="hidden" name="csrf" value="' . h($_SESSION['csrf']) . '">';
    }
}

$uid = $_SESSION['usuario_id'] ?? null;

if (!$uid) { header('Location: login.php'); exit; }