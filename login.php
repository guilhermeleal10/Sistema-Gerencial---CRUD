<?php
session_start();

require_once __DIR__ . "/conexao.php";

if (isset($_SESSION["usuario_id"])) {
    header("Location: dashboard.php");
    exit;
}

$mensagemLogin = $_SESSION["mensagem_login"] ?? "";
unset($_SESSION["mensagem_login"]);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TechSolutions</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@400;500;600;700&display=block" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="login-page">
    <main class="login-card">
        <div class="login-brand">
            <span class="material-symbols-outlined">terminal</span>
            <div>
                <h1>TechSolutions</h1>
                <p class="login-kicker">Systems</p>
            </div>
        </div>

        <div class="login-title">
            <h2>Bem-vindo</h2>
            <p>Acesse sua conta para continuar.</p>
        </div>

        <?php if ($mensagemLogin): ?>
            <div class="alert alert-error">
                <span class="material-symbols-outlined">error</span>
                <?= htmlspecialchars($mensagemLogin, ENT_QUOTES, "UTF-8") ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="validar.php">
            <div class="field">
                <label for="email">Endereco de Email</label>
                <div class="input-with-icon">
                    <span class="material-symbols-outlined">alternate_email</span>
                    <input id="email" name="email" type="email" required placeholder="admin@admin.com">
                </div>
            </div>

            <div class="field">
                <label for="senha">Senha</label>
                <div class="input-with-icon">
                    <span class="material-symbols-outlined">lock</span>
                    <input id="senha" name="senha" type="password" required placeholder="Digite sua senha">
                </div>
            </div>

            <button class="btn btn-primary" type="submit">
                <span class="material-symbols-outlined">login</span>
                Entrar
            </button>
        </form>

        <p class="login-note">Acesso inicial: admin@admin.com / 123456</p>
    </main>
</body>

</html>
