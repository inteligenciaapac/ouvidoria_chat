<?php
require_once 'conexao.php';

$mensagem = "";
$manifestacao_encontrada = null;
$historico_respostas = [];

// Tratar envio de manifestação
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar'])) {
    $protocolo = "OUVI-" . date('Ymd') . rand(1000, 9999);
    $tipo = $_POST['tipo'];
    $anonimo = isset($_POST['anonimo']) ? 1 : 0;
    $nome = !$anonimo ? $_POST['nome'] : null;
    $cpf = !$anonimo ? $_POST['cpf'] : null;
    $email = !$anonimo ? $_POST['email'] : null;
    $telefone = (!$anonimo && isset($_POST['telefone'])) 
    ? $_POST['telefone'] 
    : null;
    $campus = $_POST['campus'];
    $assunto = $_POST['assunto'];
    $descricao = $_POST['descricao'];
    
    // Upload de arquivo
    $nome_arquivo = null;
    if (isset($_FILES['arquivo']) && $_FILES['arquivo']['error'] == 0) {
        $ext = pathinfo($_FILES['arquivo']['name'], PATHINFO_EXTENSION);
        $nome_arquivo = $protocolo . "." . $ext;
        move_uploaded_file($_FILES['arquivo']['tmp_name'], "uploads/" . $nome_arquivo);
    }

    $sql = "INSERT INTO manifestacoes (protocolo, tipo, anonimo, nome, cpf, email, telefone, campus, assunto, descricao, arquivo) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    if($stmt->execute([$protocolo, $tipo, $anonimo, $nome, $cpf, $email, $telefone, $campus, $assunto, $descricao, $nome_arquivo])) {
        $mensagem = "<div style='background:green; color:#fff; padding:15px; border-radius:5px;'>Manifestação enviada com sucesso! Guarde seu protocolo: <strong>$protocolo</strong></div>";
    }
}

// Tratar busca de protocolo
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['protocolo'])) {
    $prot = $_GET['protocolo'];
    $stmt = $pdo->prepare("SELECT * FROM manifestacoes WHERE protocolo = ?");
    $stmt->execute([$prot]);
    $manifestacao_encontrada = $stmt->fetch();

    if ($manifestacao_encontrada) {
        $stmt_resp = $pdo->prepare("SELECT r.*, u.nome as atendente FROM respostas r JOIN usuarios u ON r.usuario_id = u.id WHERE r.manifestacao_id = ? ORDER BY r.criado_em DESC");
        $stmt_resp->execute([$manifestacao_encontrada['id']]);
        $historico_respostas = $stmt_resp->fetchAll();
    } else {
        $mensagem = "<div style='background:red; color:#fff; padding:15px; border-radius:5px;'>Protocolo não localizado.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Manifestação - UniOuv</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="sidebar">
        <div class="logo-area"><h2>UniOuv</h2></div>
        <ul class="nav-links">
            <li><a href="index.php">Voltar ao Início</a></li>
        </ul>
    </nav>

    <main class="main-content">
        <div class="container">
            <?php echo $mensagem; ?>

            <!-- Exibição de Resultados da Busca por Protocolo -->
            <?php if ($manifestacao_encontrada): ?>
                <div class="card">
                    <h2>Protocolo: <?php echo $manifestacao_encontrada['protocolo']; ?></h2>
                    <p><strong>Status atual:</strong> <?php echo $manifestacao_encontrada['status']; ?></p>
                    <p><strong>Assunto:</strong> <?php echo $manifestacao_encontrada['assunto']; ?></p>
                    <hr style="margin:15px 0;"><br>
                    <h3>Linha do Tempo / Histórico</h3><br>
                    <div class="timeline">
                        <div class="timeline-item">
                            <small><?php echo $manifestacao_encontrada['criado_em']; ?></small>
                            <p>Manifestação inicial cadastrada no sistema.</p>
                        </div>
                        <?php foreach($historico_respostas as $resp): ?>
                            <div class="timeline-item">
                                <small><?php echo $resp['criado_em']; ?> - Por: <?php echo $resp['atendente']; ?></small>
                                <p><strong>Resposta institucional:</strong> <?php echo nl2br($resp['resposta']); ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            <!-- Formulário padrão de Entrada -->
            <?php else: ?>
                <div class="card">
                    <h2>Nova Manifestação</h2><br>
                    <form action="manifestacao.php" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label><input type="checkbox" id="anonimo" name="anonimo"> Enviar como Anônimo (Sua identidade será preservada)</label>
                        </div>

                        <div id="campos-identificacao">
                            <div class="form-group">
                                <label>Nome Completo</label>
                                <input type="text" name="nome" class="form-control req-id" required>
                            </div>
                            <div class="form-group">
                                <label>CPF</label>
                                <input type="text" name="cpf" class="form-control req-id" placeholder="000.000.000-00" required>
                            </div>
                            <div class="form-group">
                                <label>E-mail</label>
                                <input type="email" name="email" class="form-control req-id" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Tipo de Manifestação</label>
                            <select name="tipo" class="form-control" required>
                                <option value="Denúncia">Denúncia</option>
                                <option value="Reclamação">Reclamação</option>
                                <option value="Sugestão">Sugestão</option>
                                <option value="Elogio">Elogio</option>
                                <option value="Solicitação">Solicitação</option>
                                <option value="Informação">Informação</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Campus</label>
                            <select name="campus" class="form-control" required>
                                <option value="Campus Central">Campus Central</option>
                                <option value="Campus Norte">Campus Norte</option>
                                <option value="Campus Sul">Campus Sul</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Assunto</label>
                            <input type="text" name="assunto" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Descrição Detalhada</label>
                            <textarea name="descricao" rows="6" class="form-control" required></textarea>
                        </div>

                        <div class="form-group">
                            <label>Anexar Documento (Opcional)</label>
                            <input type="file" name="arquivo" class="form-control">
                        </div>

                        <button type="submit" name="registrar" class="btn-primary">Enviar Manifestação</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </main>
    <script src="script.js"></script>
</body>
</html>
