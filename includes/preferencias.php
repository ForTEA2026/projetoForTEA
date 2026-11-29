<?php
/*
 * Aplica as preferências do usuário em TODAS as páginas:
 * modo escuro, tamanho da fonte e redução de animações.
 *
 * Funciona para quem está logada (preferências do banco) e para
 * visitantes (preferências guardadas em cookie). O header.php já lê
 * essas informações e entrega em $preferenciasUsuario; se esta variável
 * não existir, o arquivo busca por conta própria.
 *
 * Como usar: no includes/header.php, depois do <body> (ou antes do </head>):
 *     <?php include __DIR__ . '/preferencias.php'; ?>
 */

// Só abre a sessão se ainda der: depois que o HTML começou, session_start() gera erro
if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    session_start();
}

$__prefs = [
    'modo_escuro'       => 0,
    'reduzir_animacoes' => 0,
    'tamanho_fonte'     => 'normal',
];

if (isset($preferenciasUsuario) && is_array($preferenciasUsuario)) {

    // Já calculado pelo header.php (banco ou cookie do visitante)
    $__prefs = array_merge(
        $__prefs,
        array_intersect_key($preferenciasUsuario, $__prefs)
    );

} elseif (!empty($_SESSION['usuario_id'])) {

    if (!isset($conexao)) {
        require_once __DIR__ . '/../conexao.php';
    }

    if (isset($conexao)) {

        $__id = (int) $_SESSION['usuario_id'];

        $__stmt = $conexao->prepare(
            "SELECT modo_escuro, reduzir_animacoes, tamanho_fonte
             FROM preferencias_usuario
             WHERE usuario_id = ?
             LIMIT 1"
        );

        if ($__stmt) {

            $__stmt->bind_param("i", $__id);
            $__stmt->execute();

            $__res = $__stmt->get_result();

            if ($__res && $__res->num_rows > 0) {
                $__prefs = array_merge($__prefs, $__res->fetch_assoc());
            }

            $__stmt->close();

        }

    }

} elseif (isset($_COOKIE['prefs_visitante'])) {

    $__cookie = json_decode($_COOKIE['prefs_visitante'], true);

    if (is_array($__cookie)) {
        $__prefs = array_merge($__prefs, array_intersect_key($__cookie, $__prefs));
    }

}

$__tamanhos = [
    'pequena'      => '14px',
    'normal'       => '16px',
    'grande'       => '18px',
    'muito_grande' => '20px',
];

$__fonte  = $__tamanhos[$__prefs['tamanho_fonte']] ?? '16px';
$__semAni = (int) $__prefs['reduzir_animacoes'] === 1;

/*
 * A página de configurações tem o próprio tema escuro (body.modo-escuro
 * no configuracoes.css). Se o filtro de inversão também fosse aplicado
 * nela, o escuro seria invertido de volta para claro.
 */
$__paginaAtual = basename($_SERVER['SCRIPT_NAME'] ?? '');
$__escuro = (int) $__prefs['modo_escuro'] === 1
         && $__paginaAtual !== 'configuracoes.php';
?>
<style id="fortea-preferencias">

<?php if ($__fonte !== '16px'): ?>
html { font-size: <?= $__fonte ?>; }
<?php endif; ?>

/* ---------- Modo escuro (vale para o site todo) ---------- */

html.modo-escuro {
    background: #ffffff;
    filter: invert(1) hue-rotate(180deg);
}

/* Imagens, vídeos e mapas voltam às cores originais */
html.modo-escuro img,
html.modo-escuro video,
html.modo-escuro iframe,
html.modo-escuro picture,
html.modo-escuro canvas {
    filter: invert(1) hue-rotate(180deg);
}

/* Cabeçalho e rodapé mantêm as cores da marca */
html.modo-escuro header,
html.modo-escuro footer {
    filter: invert(1) hue-rotate(180deg);
}

html.modo-escuro header img,
html.modo-escuro header video,
html.modo-escuro footer img,
html.modo-escuro footer video {
    filter: none;
}

/* ---------- Reduzir animações ---------- */

html.sem-animacoes *,
html.sem-animacoes *::before,
html.sem-animacoes *::after {
    transition: none !important;
    animation: none !important;
    scroll-behavior: auto !important;
}

</style>

<script>
(function () {
    var el = document.documentElement;
    <?php if ($__escuro): ?>el.classList.add('modo-escuro');<?php endif; ?>

    <?php if ($__semAni): ?>el.classList.add('sem-animacoes');<?php endif; ?>

})();
</script>