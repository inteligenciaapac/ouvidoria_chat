<?php
require_once 'conexao.php';
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Online - UniOuv</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- MENU LATERAL -->
<nav class="sidebar" aria-label="Menu Principal">

    <div class="logo-area">
        <img src="img/uespi.png"
         alt="Logo UESPI"
         class="logo-uespi">

    <div class="logo-texto">
        <h2>UniOuv</h2>
        <small>Ouvidoria Geral</small>
    </div>
    </div>

    <ul class="nav-links">

        <li><a href="index.php">Inicio</a></li>

        <li><a href="manifestacao.php">
            Nova Manifestação
        </a></li>

        <li><a href="index.php#acompanhar">
            Acompanhar_Protocolo
        </a></li>

        <li><a href="transparencia.php">
            Transparência
        </a></li>

        <li><a href="index.php#faq">
            FAQ
        </a></li>

        <li><a href="chat.php" class="active">
            Chat Online
        </a></li>

        <li>
            <a href="https://wa.me/5586999999999"
               target="_blank">
               WhatsApp
            </a>
        </li>

        <li class="login-item">
            <a href="login.php" class="login-admin">
                Login Admin
            </a>
        </li>

    </ul>

</nav>

<!-- BARRA SUPERIOR -->
<div class="accessibility-bar">

    <button class="access-btn"
            id="toggle-contrast">
            Alto Contraste
    </button>

    <button class="access-btn"
            id="toggle-dark">
            Modo Escuro
    </button>

</div>

<!-- CONTEÚDO -->
<main class="main-content">

    <!-- BANNER -->
    <div class="banner">

        <img src="img/ouvidoria1.png"
             alt="Logo Ouvidoria"
             class="logo-topo">

        <h1>Chat Online</h1>

        <p>
            Atendimento virtual da Ouvidoria Universitária.
        </p>

    </div>

    <!-- CHAT -->
    <section class="section">

        <h2>Atendimento</h2>

        <div class="chat-box" id="chat-box">

            <div class="message bot">
                Olá 👋<br>
                Bem-vindo ao atendimento online da Ouvidoria.
            </div>

        </div>

        <form class="chat-form" id="chat-form">

    <input type="text"
           id="mensagem"
           class="form-control"
           placeholder="Digite sua mensagem..."
           required>

    <br>

    <button type="submit"
            class="btn-primary">

        Enviar

    </button>

</form>

    </section>

</main>

<script src="script.js"></script>

 <!-- INÍCIO DO COMPONENTE VLIBRAS -->
    <div vw class="enabled">
        <div vw-access-button class="active"></div>
        <div vw-plugin-wrapper>
            <div vw-plugin-top></div>
        </div>
    </div>
    <script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>
    <script>
        new window.VLibras.Widget('https://vlibras.gov.br/app');
    </script>
    <!-- FIM DO COMPONENTE VLIBRAS -->

    <script src="script.js"></script>
</body>
</html>