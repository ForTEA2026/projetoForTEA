<?php require 'rotina_config.php';
$s = $pdo->prepare('SELECT r.*, (SELECT COUNT(*) FROM rotina_itens WHERE rotina_id=r.id) AS total FROM rotinas r WHERE usuario_id=? ORDER BY id DESC');
$s->execute([$uid]); $rotinas = $s->fetchAll();
$prev = $pdo->prepare('SELECT emoji, imagem FROM rotina_itens WHERE rotina_id=? ORDER BY ordem, id LIMIT 4');
if (file_exists(__DIR__ . '/conexao.php')) { include_once __DIR__ . '/conexao.php'; }
include __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="css/rotina.css">
 <link
        rel="stylesheet"
        href="css/responsivo.css"
    >

<style>
/* ===== Aviso bonito de confirmação ===== */
.rv-modal {
    position: fixed;
    inset: 0;
    z-index: 100000;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(20, 32, 60, .55);
    backdrop-filter: blur(3px);
    animation: rvFade .2s ease;
}

.rv-modal[hidden] { display: none; }

.rv-modal-caixa {
    width: 100%;
    max-width: 400px;
    padding: 30px 26px 24px;
    border-radius: 24px;
    background: #fff;
    text-align: center;
    box-shadow: 0 24px 60px rgba(20, 32, 60, .35);
    animation: rvPula .25s ease;
}

.rv-modal-icone {
    width: 68px;
    height: 68px;
    margin: 0 auto 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #fdecec;
    color: #d64545;
    font-size: 28px;
}

.rv-modal-caixa h2 {
    margin: 0 0 8px;
    font-size: 1.35rem;
    color: #1c2a4a;
}

.rv-modal-caixa p {
    margin: 0 0 22px;
    color: #5b6b82;
    font-size: 1rem;
    line-height: 1.5;
}

.rv-modal-botoes {
    display: flex;
    gap: 10px;
}

.rv-modal-botoes button {
    flex: 1;
    padding: 13px 16px;
    border: 2px solid transparent;
    border-radius: 14px;
    font: inherit;
    font-size: 1rem;
    font-weight: 700;
    cursor: pointer;
    transition: transform .15s ease, background .2s ease;
}

.rv-modal-botoes button:hover { transform: translateY(-2px); }

.rv-modal-botoes button:focus-visible {
    outline: 3px solid #2454A6;
    outline-offset: 2px;
}

.rv-modal-nao {
    background: #eef3fb;
    color: #21479b;
}

.rv-modal-nao:hover { background: #e0eafa; }

.rv-modal-sim {
    background: #d64545;
    color: #fff;
}

.rv-modal-sim:hover { background: #b83232; }

@keyframes rvFade { from { opacity: 0; } to { opacity: 1; } }
@keyframes rvPula { from { opacity: 0; transform: translateY(12px) scale(.96); } to { opacity: 1; transform: none; } }

@media (prefers-reduced-motion: reduce) {
    .rv-modal, .rv-modal-caixa { animation: none; }
}

body.reduzir-animacoes .rv-modal,
body.reduzir-animacoes .rv-modal-caixa { animation: none; }

@media (max-width: 420px) {
    .rv-modal-botoes { flex-direction: column-reverse; }
}
</style>

<div class="rotina-pagina">
<div class="rv-wrap">

  <div class="rv-hero rv-com-emojis">
    <div class="rv-flutuantes" aria-hidden="true"><span>☀️</span><span>🎒</span><span>🪥</span><span>🍎</span><span>🌙</span></div>
    <h1>Rotina visual</h1>
    <p class="rv-lead">Monte o dia em cartões com imagem e texto. A criança vê o que vem agora e marca o que já fez.</p>
    <form method="post" action="rotina_acao.php" class="rv-pilula">
      <?= csrf() ?><input type="hidden" name="acao" value="nova">
      <label for="nome" class="rv-sr">Nome da nova rotina</label>
      <input id="nome" name="nome" maxlength="80" placeholder="Dê um nome: Dia de escola, Fim de semana…" required>
      <button class="rv-btn">Criar rotina</button>
    </form>
  </div>

  <div class="rv-passos">
    <div class="rv-passo"><b>1. Monte</b><span>Escolha atividades prontas ou use fotos suas.</span></div>
    <div class="rv-passo"><b>2. Use</b><span>A criança vê o que vem agora e toca em Feito.</span></div>
    <div class="rv-passo"><b>3. Imprima</b><span>Leve a rotina para a geladeira ou para a escola.</span></div>
  </div>

  <h2>Minhas rotinas</h2>
  <?php if (!$rotinas): ?>
    <p class="rv-vazio">Você ainda não tem rotinas. Dê um nome na caixa lá em cima e clique em <strong>Criar rotina</strong>.</p>
  <?php endif; ?>
  <div class="rv-rgrade">
    <?php foreach ($rotinas as $k => $r): $prev->execute([$r['id']]); $pv = $prev->fetchAll(); ?>
    <div class="rv-rcard rv-c<?= $k % 5 ?>">
      <div class="rv-pre" aria-hidden="true">
        <?php foreach ($pv as $p): echo $p['imagem'] ? '<img src="ver_imagem.php?f=' . h($p['imagem']) . '" alt="">' : '<span>' . h($p['emoji'] ?: '⭐') . '</span>'; endforeach; ?>
        <?php if (!$pv) echo '<span>🗓️</span>'; ?>
      </div>
      <div><h3><?= h($r['nome']) ?></h3><small><?= (int)$r['total'] ?> atividades</small></div>
      <div class="rv-acoes">
        <a class="rv-btn" href="rotina_ver.php?id=<?= $r['id'] ?>">Usar hoje</a>
        <a class="rv-btn rv-sec" href="rotina_editar.php?id=<?= $r['id'] ?>">Editar</a>
        <form method="post" action="rotina_acao.php" data-confirmar="A rotina “<?= h($r['nome']) ?>” e as fotos dela serão apagadas. Isso não pode ser desfeito.">
          <?= csrf() ?><input type="hidden" name="acao" value="excluir_rotina">
          <input type="hidden" name="rotina_id" value="<?= $r['id'] ?>">
          <button class="rv-btn rv-sec rv-perigo">Excluir</button>
        </form>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>
</div>

<!-- Aviso de confirmação -->
<div class="rv-modal" id="rvConfirma" role="alertdialog" aria-modal="true"
     aria-labelledby="rvConfirmaTitulo" aria-describedby="rvConfirmaTexto" hidden>
  <div class="rv-modal-caixa">
    <div class="rv-modal-icone" aria-hidden="true"><i class="fa-solid fa-trash-can"></i></div>
    <h2 id="rvConfirmaTitulo">Excluir rotina?</h2>
    <p id="rvConfirmaTexto"></p>
    <div class="rv-modal-botoes">
      <button type="button" class="rv-modal-nao" id="rvConfirmaNao">Cancelar</button>
      <button type="button" class="rv-modal-sim" id="rvConfirmaSim">Sim, excluir</button>
    </div>
  </div>
</div>

<script>
(function () {

    var modal  = document.getElementById('rvConfirma');
    var texto  = document.getElementById('rvConfirmaTexto');
    var btnNao = document.getElementById('rvConfirmaNao');
    var btnSim = document.getElementById('rvConfirmaSim');

    var formAlvo = null;
    var voltarFoco = null;

    function abrir(form) {
        formAlvo = form;
        voltarFoco = document.activeElement;
        texto.textContent = form.getAttribute('data-confirmar');
        modal.hidden = false;
        document.body.style.overflow = 'hidden';
        btnNao.focus(); // foco no "Cancelar": evita excluir sem querer
    }

    function fechar() {
        modal.hidden = true;
        document.body.style.overflow = '';
        formAlvo = null;
        if (voltarFoco && voltarFoco.focus) voltarFoco.focus();
    }

    // Intercepta qualquer formulário com data-confirmar
    document.addEventListener('submit', function (e) {
        var f = e.target;
        if (f && f.hasAttribute && f.hasAttribute('data-confirmar')) {
            e.preventDefault();
            abrir(f);
        }
    }, true);

    btnNao.addEventListener('click', fechar);

    btnSim.addEventListener('click', function () {
        var f = formAlvo;
        modal.hidden = true;
        document.body.style.overflow = '';
        if (f) f.submit();
    });

    // Clique fora da caixa fecha
    modal.addEventListener('click', function (e) {
        if (e.target === modal) fechar();
    });

    document.addEventListener('keydown', function (e) {
        if (modal.hidden) return;

        if (e.key === 'Escape') {
            fechar();
        }

        // Mantém o Tab dentro do aviso
        if (e.key === 'Tab') {
            var primeiro = btnNao, ultimo = btnSim;
            if (e.shiftKey && document.activeElement === primeiro) {
                e.preventDefault(); ultimo.focus();
            } else if (!e.shiftKey && document.activeElement === ultimo) {
                e.preventDefault(); primeiro.focus();
            }
        }
    });

})();
</script>

</body></html>