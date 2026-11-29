<?php
$erro = $_GET["erro"] ?? "";
$sucesso = $_GET["sucesso"] ?? "";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ForTEA | Cadastro</title>

    <link rel="icon" type="image/png" href="img/logonavegador.png">

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsivo.css">
</head>

<body>

<div class="pagina-contaa">

    <div class="container-conta">

        <div class="conta-imagem">

            <a href="login.php" class="voltar-site">
                ← Voltar
            </a>

            <img src="img/loginfoto.png" alt="Família">

            <div class="texto-imagem">
                <h1>Bem-vindo à ForTEA</h1>

                <p>
                    Um espaço de apoio, informação e acolhimento
                    para famílias de pessoas autistas.
                </p>
            </div>

        </div>

        <div class="conta-formulario">

            <div class="logo-conta">
                ForTEA
            </div>

            <h2>Cadastro</h2>

            <p class="conta-subtitulo">
                Crie sua conta para acessar nossa plataforma.
            </p>

            <?php if ($erro): ?>

                <div class="mensagem-erro">
                    <?php
                    if ($erro == "senhas") {
                        echo "As senhas não coincidem.";
                    } elseif ($erro == "email") {
                        echo "Este e-mail já está cadastrado.";
                    } elseif ($erro == "geral") {
                        echo "Erro ao cadastrar. Tente novamente.";
                    }
                    ?>
                </div>

            <?php endif; ?>

            <form action="processa_cadastro.php" method="POST">

                <div class="campo">
                    <label for="nome">Nome completo</label>
                    <input
                        type="text"
                        id="nome"
                        name="nome"
                        placeholder="Digite seu nome"
                        required
                    >
                </div>

                <div class="campo">
                    <label for="email">E-mail</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Digite seu e-mail"
                        required
                    >
                </div>

                <div class="campo">
                    <label for="senha">Senha</label>
                    <input
                        type="password"
                        id="senha"
                        name="senha"
                        placeholder="Crie uma senha"
                        required
                    >
                </div>

                <div class="campo">
                    <label for="confirmar">Confirmar senha</label>
                    <input
                        type="password"
                        id="confirmar"
                        name="confirmar"
                        placeholder="Repita sua senha"
                        required
                    >
                </div>

                <button type="submit" class="botao-conta">
                    Criar minha conta
                </button>

            </form>

            <p class="troca-conta">
                Já possui uma conta?
                <a href="login.php">Acesse agora</a>
            </p>

        </div>

    </div>

</div>

</body>
</html>