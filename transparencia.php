<?php 
require_once 'conexao.php'; 

// Estatísticas Públicas
$totM = $pdo->query("SELECT COUNT(*) FROM manifestacoes")->fetchColumn();
$totR = $pdo->query("SELECT COUNT(*) FROM manifestacoes WHERE status='Respondido'")->fetchColumn();

$tempoMedio = "5 dias úteis";

// FAQs
$faqs = $pdo->query("SELECT * FROM faq LIMIT 5")->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal da Transparência - UniOuv</title>

    <link rel="stylesheet" href="style.css">

    
</head>

<body>



<!-- MENU LATERAL FIXO -->
<nav class="sidebar" aria-label="Menu Principal">
    <div class="logo-area">
       <img src="img/uespi.png"
         alt="Logo UESPI"
         class="logo-uespi">

    <div class="logo-texto">
        <h2>Fala UESPI</h2>
        <small>Ouvidoria Geral</small>
    </div>
    </div>

    <ul class="nav-links">
        <li><a href="index.php">Inicio</a></li>
        <li><a href="manifestacao.php">Nova Manifestação</a></li>
        <li><a href="index.php#acompanhar">Acompanhar_Protocolo</a></li>
        <li><a href="transparencia.php" class="active">Transparência</a></li>
        <li><a href="index.php#faq">FAQ</a></li>
        <li><a href="https://wa.me/5586994844627" target="_blank">WhatsApp</a></li>
            <li class="login-item">
       <a href="login.php" class="login-admin"> Login Admin </a> </li> </ul> </nav>

<!-- BARRA DE ACESSIBILIDADE -->
<div class="accessibility-bar">
    <button class="access-btn" id="toggle-contrast">Alto Contraste</button>
    <button class="access-btn" id="toggle-dark">Modo Escuro</button>
</div>

<!-- CONTEÚDO -->
<main class="main-content">

    <div class="banner">
       <img src="img/ouvidoria1.png"
         alt="Logo Ouvidoria"
         class="logo-topo">

    <h1>Portal da Transparência</h1>

    <p>
        Informações públicas da Ouvidoria Universitária,
        garantindo transparência e acesso à informação.
    </div>

    <!-- SOBRE -->
    <section class="section">

        <h2>Sobre a Ouvidoria</h2>

        <p>
            A Ouvidoria da Universidade é um canal oficial de comunicação
            entre a comunidade acadêmica e a gestão institucional,
            responsável por receber denúncias, reclamações,
            sugestões, elogios e solicitações.
        </p>

        <br>

        <div class="cards-grid">

            <div class="card-transp">
                <h3>Denúncias</h3>
                <p>
                    Registro de irregularidades ou descumprimento de normas.
                </p>
            </div>

            <div class="card-transp">
                <h3>Reclamações</h3>
                <p>
                    Comunicação de problemas relacionados aos serviços prestados.
                </p>
            </div>

            <div class="card-transp">
                <h3>Sugestões</h3>
                <p>
                    Propostas para melhoria do atendimento e serviços.
                </p>
            </div>

            <div class="card-transp">
                <h3>Elogios</h3>
                <p>
                    Reconhecimento de boas práticas e atendimentos.
                </p>
            </div>

        </div>
    </section>

    <!-- ESTATÍSTICAS -->
    <section class="section">

        <h2>Estatísticas Públicas</h2>

        <div class="cards-grid">

            <div class="card-transp stats">
                <h2><?php echo $totM; ?></h2>
                <p>Manifestações Recebidas</p>
            </div>

            <div class="card-transp stats">
                <h2><?php echo $totR; ?></h2>
                <p>Demandas Respondidas</p>
            </div>

            <div class="card-transp stats">
                <h2><?php echo $tempoMedio; ?></h2>
                <p>Tempo Médio de Resposta</p>
            </div>

        </div>
    </section>

    <!-- CANAIS -->
    <section class="section">

        <h2>Canais de Atendimento</h2>

        <ul>
            <li><strong>Email:</strong> ouvidoria@uespi.br</li>
            <li><strong>Telefone:</strong> (86) 994844627</li>
            <li><strong>WhatsApp:</strong> (86) 994844627</li>
            <li><strong>Atendimento:</strong> Segunda a Sexta das 8h às 13h</li>
        </ul>

        <a href="manifestacao.php" class="btn-primary">
            Registrar Manifestação
        </a>

    </section>

    <!-- LEGISLAÇÃO -->
    <section class="section">

        <h2>Legislação e Normas</h2>

        <ul>
            <li>Lei nº 12.527/2011 - Lei de Acesso à Informação</li>
            <li>Lei nº 13.460/2017 - Direitos do Usuário do Serviço Público</li>
            <li>Lei Geral de Proteção de Dados (LGPD)</li>
            <li>Normativas internas da Ouvidoria</li>
        </ul>

    </section>

    <!-- RELATÓRIOS -->
    <section class="section">

        <h2>Relatórios e Transparência</h2>

        <div class="cards-grid">

            <div class="card-transp">
                <h3>Relatório Anual</h3>
                <p>
                    Dados estatísticos e indicadores da Ouvidoria.
                </p>
            </div>

            <div class="card-transp">
                <h3>Carta de Serviços</h3>
                <p>
                    Informações sobre serviços, prazos e atendimento.
                </p>
            </div>

            <div class="card-transp">
                <h3>Proteção de Dados</h3>
                <p>
                    Garantia de sigilo e segurança das informações.
                </p>
            </div>

        </div>

    </section>

    <!-- FAQ -->
    <section class="section">

        <h2>Perguntas Frequentes</h2>

        <div class="cards-grid">

            <?php
            foreach($faqs as $f) {
                echo "
                <div class='card-transp'>
                    <h3>{$f['pergunta']}</h3>
                    <p>{$f['resposta']}</p>
                </div>";
            }
            ?>

        </div>

    </section>

    <!-- ACESSIBILIDADE -->
    <section class="section">

        <h2>Acessibilidade</h2>

        <ul>
            <li>Compatibilidade com leitores de tela</li>
            <li>Modo alto contraste</li>
            <li>Modo escuro</li>
            <li>Layout responsivo para dispositivos móveis</li>
        </ul>

    </section>

    <!-- CONTATO -->
    <section class="section">

        <h2>Contato Institucional</h2>

        <p><strong>Ouvidoria Geral da Universidade</strong></p>
        <p>Teresina - PI</p>
        <p>Email: ouvidoria@uespi.br</p>
        <p>Telefone: (86) 994844627</p>

    </section>

    <footer>
        © 2026 - Universidade Estadual do Piauí
    </footer>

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