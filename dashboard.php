<?php
require_once 'conexao.php';
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

// Lógica de resposta/alteração de status interna
if (isset($_POST['responder_demanda'])) {
    $m_id = $_POST['manifestacao_id'];
    $resposta = $_POST['resposta'];
    $novo_status = $_POST['status'];

    $stmt1 = $pdo->prepare("INSERT INTO respostas (manifestacao_id, usuario_id, resposta) VALUES (?, ?, ?)");
    $stmt1->execute([$m_id, $_SESSION['usuario_id'], $resposta]);

    $stmt2 = $pdo->prepare("UPDATE manifestacoes SET status = ? WHERE id = ?");
    $stmt2->execute([$novo_status, $m_id]);
}

// Filtro Avançado Simples
$status_filtro = isset($_GET['f_status']) ? $_GET['f_status'] : '%';
$manifestacoes = $pdo->prepare("SELECT * FROM manifestacoes WHERE status LIKE ? ORDER BY CAST(protocolo AS UNSIGNED) ASC");
$manifestacoes->execute([$status_filtro]);
$lista = $manifestacoes->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel de Controle - UniOuv</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="sidebar">
        <div class="logo-area">
            
            <h2>UniOuv Admin</h2>
            <p style="font-size:0.8rem;">Olá, <?php echo $_SESSION['usuario_nome']; ?></p>
        </div>
        <ul class="nav-links">
            <li><a href="dashboard.php" class="active">Visão Geral</a></li>
            <li><a href="index.php">Ver Site Público</a></li>
            <li><a href="logout.php" style="color:red;">Sair</a></li>
        </ul>
    </nav>

    <main class="main-content">
        <div class="container">
            <h2>Dashboard Operacional</h2><br>

            <!-- Filtros Rápidos -->
            <form method="GET" action="dashboard.php" style="margin-bottom:20px; display:flex; gap:10px;">
                <select name="f_status" class="form-control" style="max-width:200px;">
                    <option value="%">Todos os Status</option>
                    <option value="Recebido">Recebido</option>
                    <option value="Em Análise">Em Análise</option>
                    <option value="Respondido">Respondido</option>
                </select>
                <button type="submit" class="btn-primary">Filtrar</button>
            </form>

            <!-- Tabela Estilo Grid SaaS -->
            <div class="card" style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background: #000; color: #fff;">
                            <th style="padding: 12px;">Protocolo</th>
                            <th style="padding: 12px;">Tipo</th>
                            <th style="padding: 12px;">Solicitante</th>
                            <th style="padding: 12px;">Status</th>
                            <th style="padding: 12px;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($lista as $item): ?>
                        <tr style="border-bottom: 1px solid #ddd;">
                            <td style="padding: 12px;"><?php echo $item['protocolo']; ?></td>
                            <td style="padding: 12px;"><?php echo $item['tipo']; ?></td>
                            <td style="padding: 12px;"><?php echo $item['anonimo'] ? 'Anônimo' : $item['nome']; ?></td>
                            <td style="padding: 12px;"><strong><?php echo $item['status']; ?></strong></td>
                            <td style="padding: 12px;">
                                <!-- Botão de Gatilho de Detalhes Simples -->
                                <button onclick="document.getElementById('modal-<?php echo $item['id']; ?>').style.display='block'" class="access-btn">Analisar</button>
                            </td>
                        </tr>

                        <!-- Modal Simples de Resposta incorporado -->
                        <div id="modal-<?php echo $item['id']; ?>"style="display:none;position:fixed;top:5%;left:50%;transform:translateX(-50%);width:90%;max-width:900px;max-height:90vh;overflow-y:auto;background:#fff;padding:30px;box-shadow:0px 0px 15px rgba(0,0,0,0.5);z-index:999;border-radius:8px;color:#000;">
                            <h3>Responder Protocolo: <?php echo $item['protocolo']; ?></h3><br>
                            <p><strong>Descrição:</strong> <?php echo $item['descricao']; ?></p><br>
                            <form method="POST" action="dashboard.php">
                                <input type="hidden" name="manifestacao_id" value="<?php echo $item['id']; ?>">
                                <div class="form-group">
                                    <label>Alterar Status</label>
                                    <select name="status" class="form-control">
                                        <option value="Em Análise">Em Análise</option>
                                        <option value="Respondido">Respondido</option>
                                        <option value="Arquivado">Arquivado</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Resposta Institucional</label>
                                    <textarea name="resposta" rows="4" class="form-control" required></textarea>
                                </div>
                                <button type="submit" name="responder_demanda" class="btn-primary">Enviar Despacho</button>
                                <button type="button" onclick="document.getElementById('modal-<?php echo $item['id']; ?>').style.display='none'" class="btn-primary" style="background:gray;">Fechar</button>
                            </form>
                        </div>

                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
