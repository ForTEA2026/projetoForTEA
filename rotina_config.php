<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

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

    // Nome das constantes muda entre versões do PHP; constant() evita erro se não existir
    $constCa = defined('Pdo\Mysql::ATTR_SSL_CA') ? 'Pdo\Mysql::ATTR_SSL_CA' : 'PDO::MYSQL_ATTR_SSL_CA';
    $constVf = defined('Pdo\Mysql::ATTR_SSL_VERIFY_SERVER_CERT') ? 'Pdo\Mysql::ATTR_SSL_VERIFY_SERVER_CERT' : 'PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT';

    if (file_exists($ca) && defined($constCa)) {
        $opcoes[constant($constCa)] = $ca;
    } elseif (defined($constVf)) {
        $opcoes[constant($constVf)] = false;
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


/* ---------- Funções usadas pelas páginas de rotina ---------- */

if (!function_exists('h')) {
    function h($v) {
        return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('csrf')) {
    // Campo escondido com o token (o rotina_acao.php deve conferir $_POST['csrf'])
    function csrf() {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return '<input type="hidden" name="csrf" value="' . h($_SESSION['csrf']) . '">';
    }
}

if (!function_exists('minha_rotina')) {
    // Devolve a rotina só se ela for do usuário logado
    function minha_rotina($pdo, $uid, $id) {
        $s = $pdo->prepare('SELECT * FROM rotinas WHERE id = ? AND usuario_id = ? LIMIT 1');
        $s->execute([$id, $uid]);
        return $s->fetch() ?: null;
    }
}

if (!function_exists('cartao')) {
    // HTML interno do cartão de uma atividade
    function cartao($it) {
        $midia = !empty($it['imagem'])
            ? '<img src="ver_imagem.php?f=' . h($it['imagem']) . '" alt="">'
            : '<span>' . h($it['emoji'] ?: '⭐') . '</span>';

        $hora = !empty($it['horario'])
            ? '<small>' . h(substr($it['horario'], 0, 5)) . '</small>'
            : '';

        return $midia . '<strong>' . h($it['titulo']) . '</strong>' . $hora;
    }
}


/* ---------- Só entra quem está logado ---------- */

$uid = $_SESSION['usuario_id'] ?? null;

if (!$uid) {
    header('Location: login.php');
    exit;
}