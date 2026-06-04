<?php 
require_once 'conexao.php'; 

// Estatísticas Públicas simuladas/reais
$totM = $pdo->query("SELECT COUNT(*) FROM manifestacoes")->fetchColumn();
$totR = $pdo->query("SELECT COUNT(*) FROM manifestacoes WHERE status='Respondido'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Ouvidoria Universitária - FALA UESPI</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Menu Lateral Fixo -->
    <nav class="sidebar" aria-label="Menu Principal">
        <div class="logo-area">
            <img src="img/uespi.png" alt="Logo UESPI" class="logo-uespi">
            <div class="logo-texto">
                <h2>Fala UESPI</h2>
                <small>Ouvidoria Geral</small>
            </div>
        </div>
        <ul class="nav-links">
            <li><a href="index.php" class="active">Inicio</a></li>
            <li><a href="manifestacao.php">Nova Manifestação</a></li>
            <li><a href="#acompanhar">Acompanhar_Protocolo</a></li>
            <li><a href="transparencia.php">Transparência</a></li>
            <li><a href="#faq">FAQ</a></li>
            <li><a href="https://wa.me/5586994844627" target="_blank">WhatsApp</a></li>
            <li><a href="chat.php">Chat</a></li>
            <li class="login-item"><a href="login.php" class="login-admin"> Login Admin </a></li>
        </ul>
    </nav>

    <!-- Barra Superior de Acessibilidade -->
    <div class="accessibility-bar">
    <button class="access-btn" onclick="window.pureVolume ? null : document.querySelector('[vw-access-button]').click();">
        Acessível em Libras
    </button>

    <button class="access-btn" id="toggle-contrast">
        Alto Contraste
    </button>

    <button class="access-btn" id="toggle-dark">
        Modo Escuro
    </button>

    <!-- Botões de Zoom da Fonte -->
    <button class="access-btn" id="font-increase" title="Aumentar Fonte">
        🔍+
    </button>

    <button class="access-btn" id="font-decrease" title="Diminuir Fonte">
        🔍-
    </button>
</div>

    <!-- Conteúdo Principal -->
    <main class="main-content">
        <div class="container">
            <div class="banner">
                <img src="img/ouvidoria1.png" alt="Logo Ouvidoria" class="logo-topo">
                <h1>Ouvidoria Universitária</h1>
                <p>Canal direto de comunicação entre a comunidade acadêmica, sociedade e a gestão da Universidade.</p>
            </div>

            <!-- Cards de Acesso Rápido -->
            <div class="grid-cards">
                <div class="card">
                    <h3>Nova Manifestação</h3>
                    <p>Abra uma nova denúncia, reclamação, elogio, sugestão ou pedido de informação.</p>
                    <br>
                    <a href="manifestacao.php" class="btn-primary" style="text-decoration:none; display:inline-block;">Registrar</a>
                </div>
                <div class="card" id="acompanhar">
                    <h3>Consultar Protocolo</h3>
                    <form action="manifestacao.php" method="GET">
                        <input type="text" name="protocolo" class="form-control" placeholder="Ex: OUVI-2026..." required>
                        <br>
                        <button type="submit" class="btn-primary">Buscar</button>
                    </form>
                </div>
            </div>

            <!-- Painel Estatístico -->
            <h2>Estatísticas de Atendimento</h2><br>
            <div class="grid-cards">
                <div class="card" style="text-align: center;">
                    <h2><?php echo $totM; ?></h2>
                    <p>Manifestações Recebidas</p>
                </div>
                <div class="card" style="text-align: center; border-top-color: var(--accent);">
                    <h2><?php echo $totR; ?></h2>
                    <p>Demandas Respondidas</p>
                </div>
            </div>

            <!-- Seção de FAQs -->
            <h2 id="faq">Perguntas Frequentes</h2><br>
            <div class="grid-cards">
                <?php
                $faqs = $pdo->query("SELECT * FROM faq LIMIT 3")->fetchAll();
                foreach($faqs as $f) {
                    echo "<div class='card'><h4>{$f['pergunta']}</h4><p style='font-size:0.9rem; color:#555;'>{$f['resposta']}</p></div>";
                }
                ?>
            </div>
        </div>
    </main>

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