<?php
require_once 'conexao.php';
session_start();

$erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($senha, $user['senha'])) {
        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['usuario_nome'] = $user['nome'];
        header("Location: dashboard.php");
        exit;
    } else {
        $erro = "E-mail ou senha incorretos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login Administrativo - FALA UESPI</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="align-items: center; justify-content: center; background:#000; display: flex; height: 100vh; margin: 0;">
    <div class="card" style="width: 100%; max-width: 400px; border-top: 4px solid var(--accent); background:#fff;">
        <h2 style="text-align: center; color:#000;">Acesso Admin</h2><br>
        <?php if($erro) echo "<p style='color:red;'>$erro</p><br>"; ?>
        <form action="login.php" method="POST">
            <div class="form-group">
                <label style="color:#000;">E-mail Corporativo</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label style="color:#000;">Senha</label>
                <input type="password" name="senha" class="form-control" required>
            </div>
            <button type="submit" class="btn-primary" style="width: 100%;">Entrar</button>
        </form>
    </div>
</body>
</html>
