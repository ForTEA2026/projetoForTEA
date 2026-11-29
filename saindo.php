<?php
$nome = $_COOKIE["nome_saindo"] ?? "";

// Apaga o cookie depois de usar
setcookie("nome_saindo", "", time() - 3600, "/");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ForTEA | Saindo...</title>
    <link rel="icon" type="image/png" href="img/logonavegador.png">

    <meta http-equiv="refresh" content="3;url=index.php">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #7b5fd6, #4a90e2);
            color: #fff;
            animation: sairTela 0.6s ease 2.4s forwards;
        }

        .logo {
            width: 110px;
            margin-bottom: 20px;
            animation: aparecer 0.8s ease forwards, acenar 1.2s ease-in-out 0.8s infinite;
        }

        h1 {
            font-size: 2rem;
            opacity: 0;
            animation: subir 0.8s ease 0.4s forwards;
        }

        p {
            margin-top: 8px;
            opacity: 0;
            animation: subir 0.8s ease 0.8s forwards;
        }

        .barra {
            width: 220px;
            height: 6px;
            margin: 28px auto 0;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 10px;
            overflow: hidden;
        }

        .barra span {
            display: block;
            height: 100%;
            width: 100%;
            background: #fff;
            border-radius: 10px;
            animation: esvaziar 2.4s ease forwards;
        }

        @keyframes aparecer {
            from { opacity: 0; transform: scale(0.6); }
            to   { opacity: 1; transform: scale(1); }
        }
        @keyframes acenar {
            0%, 100% { transform: rotate(0deg); }
            25%      { transform: rotate(-6deg); }
            75%      { transform: rotate(6deg); }
        }
        @keyframes subir {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes esvaziar {
            to { width: 0; }
        }
        @keyframes sairTela {
            to { opacity: 0; }
        }
    </style>
</head>
<body>

    <div>
        <img src="img/logoatualizada.png" alt="ForTEA" class="logo">

        <h1>
            <?php if ($nome !== ""): ?>
                Até logo, <?= htmlspecialchars($nome) ?>!
            <?php else: ?>
                Até logo!
            <?php endif; ?>
        </h1>
        <p>Você saiu da sua conta com segurança.</p>

        <div class="barra"><span></span></div>
    </div>

    <script>
        setTimeout(() => window.location.href = "index.php", 3000);
    </script>

</body>
</html>