<?php
session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

$nomeUsuario = htmlspecialchars($_SESSION["usuario_nome"] ?? $_SESSION["nome"] ?? "Usuário");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel — Boas Festas</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            /* Fundo verde claro natalino */
            background: radial-gradient(circle at top, #b7e4c7 0%, #52b788 100%);
            color: #222222;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 24px;
            overflow-x: hidden;
        }

        /* Neve animada */
        .neve {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
        }

        .neve span {
            position: absolute;
            top: -10%;
            color: rgba(255, 255, 255, 0.75);
            font-size: 1.3rem;
            animation: cair linear infinite;
        }

        .neve span:nth-child(1)  { left: 8%;  animation-duration: 11s; }
        .neve span:nth-child(2)  { left: 18%; animation-duration: 14s; animation-delay: 2s; }
        .neve span:nth-child(3)  { left: 29%; animation-duration: 10s; animation-delay: 4s; }
        .neve span:nth-child(4)  { left: 41%; animation-duration: 15s; animation-delay: 1s; }
        .neve span:nth-child(5)  { left: 53%; animation-duration: 12s; animation-delay: 3s; }
        .neve span:nth-child(6)  { left: 64%; animation-duration: 13s; animation-delay: 5s; }
        .neve span:nth-child(7)  { left: 75%; animation-duration: 9s;  animation-delay: 2s; }
        .neve span:nth-child(8)  { left: 84%; animation-duration: 14s; }
        .neve span:nth-child(9)  { left: 92%; animation-duration: 11s; animation-delay: 3s; }
        .neve span:nth-child(10) { left: 48%; animation-duration: 16s; animation-delay: 6s; }

        @keyframes cair {
            0%   { transform: translateY(0) rotate(0deg); opacity: 0; }
            15%  { opacity: 1; }
            85%  { opacity: 1; }
            100% { transform: translateY(110vh) rotate(360deg); opacity: 0; }
        }

        /* Cartão principal */
        .container {
            position: relative;
            z-index: 1;
            background-color: #ffffff;
            width: 100%;
            max-width: 720px;
            border-radius: 18px;
            box-shadow: 0 15px 40px rgba(20, 83, 45, 0.25);
            overflow: hidden;
        }

        /* Luzes pisca-pisca de Natal em verde médio */
        .luzes-natal {
            background-color: #198754;
            padding: 10px 16px;
            display: flex;
            justify-content: space-around;
        }

        .luzes-natal span {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            animation: piscar 1.2s infinite alternate;
        }

        .luzes-natal span:nth-child(odd) {
            background-color: #ff4d4d;
            box-shadow: 0 0 10px #ff4d4d;
        }

        .luzes-natal span:nth-child(even) {
            background-color: #ffd166;
            box-shadow: 0 0 10px #ffd166;
            animation-delay: 0.6s;
        }

        @keyframes piscar {
            from { opacity: 0.45; transform: scale(0.9); }
            to   { opacity: 1; transform: scale(1.2); }
        }

        /* Cabeçalho em verde claro vibrante */
        .topo-painel {
            background: linear-gradient(90deg, #2d9e68 0%, #74c69d 100%);
            color: #ffffff;
            padding: 20px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            border-bottom: 4px solid #d4a373;
        }

        .status-login {
            display: block;
            font-size: 0.8rem;
            color: #e9f5db;
            margin-bottom: 4px;
        }

        .topo-painel h1 {
            font-size: 1.4rem;
            font-weight: 500;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.15);
        }

        .btn-sair {
            background-color: #c1121f;
            color: #ffffff;
            border: none;
            padding: 10px 22px;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.2s, transform 0.15s;
        }

        .btn-sair:hover {
            background-color: #9b0e18;
            transform: translateY(-2px);
        }

        /* Conteúdo de Boas Festas */
        .boas-festas {
            padding: 34px 28px;
            text-align: center;
        }

        .selo-natal {
            display: inline-block;
            background-color: #fdf0d5;
            color: #9b2226;
            font-weight: bold;
            font-size: 0.85rem;
            padding: 6px 16px;
            border-radius: 20px;
            border: 1px solid #f4d58d;
            margin-bottom: 14px;
        }

        .boas-festas h2 {
            color: #c1121f;
            font-size: 1.9rem;
            margin-bottom: 16px;
        }

        .mensagem-festas {
            color: #444444;
            font-size: 1.06rem;
            line-height: 1.65;
            max-width: 600px;
            margin: 0 auto 26px auto;
        }

        /* Moldura e imagem responsiva */
        .moldura-imagem {
            width: 100%;
            border-radius: 12px;
            overflow: hidden;
            border: 3px solid #f4d58d;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.12);
        }

        .imagem-natal {
            width: 100%;
            max-height: 380px;
            object-fit: cover;
            display: block;
        }

        .legenda-foto {
            background-color: #fdfbf7;
            color: #5c5346;
            font-size: 0.85rem;
            padding: 10px;
            border-top: 1px solid #f4d58d;
        }
    </style>
</head>
<body>

    <div class="neve" aria-hidden="true">
        <span>❄</span><span>❅</span><span>❆</span><span>❄</span><span>❅</span>
        <span>❆</span><span>❄</span><span>❅</span><span>❆</span><span>❄</span>
    </div>

    <main class="container">
        <div class="luzes-natal" aria-hidden="true">
            <span></span><span></span><span></span><span></span><span></span>
            <span></span><span></span><span></span><span></span><span></span>
        </div>

        <header class="topo-painel">
            <div>
                <span class="status-login">● Você está logado no sistema</span>
                <h1>Bem-vindo(a), <strong><?php echo $nomeUsuario; ?></strong>!</h1>
            </div>

            <form action="logout.php" method="post">
                <button type="submit" class="btn-sair">Sair</button>
            </form>
        </header>

        <section class="boas-festas">
            <span class="selo-natal">🎄 Especial de Fim de Ano</span>
            
            <h2>Boas Festas e um Próspero Ano-Novo! ✨</h2>
            
            <p class="mensagem-festas">
                Agradecemos por fazer parte da nossa escola de muito aprendizado.
                Que o Natal traga muita paz, alegria para você e sua família!!
            </p>

            <figure class="moldura-imagem">
                <img 
                    src="https://us-prod.asyncgw.teams.microsoft.com/v1/4933d4a2-4fe5-4629-a9e0-42dcbc1cea00/objects/0-eus-d6-c039a4a7b8602f457f08056eb81f7778/views/imgpsh_fullsize" 
                    alt="Árvore de Natal iluminada com luzes douradas, bolas vermelhas e enfeites festivos" 
                    class="imagem-natal"
                >
                <figcaption class="legenda-foto">
                    Com carinho, toda a equipe escolar • Imagem: marcelito e tangerino
                </figcaption>
            </figure>
        </section>
    </main>

</body>
</html>