<?php
$tituloPagina = $tituloPagina ?? "TechSolutions";
$paginaAtual = $paginaAtual ?? "";
$caminhoBase = $caminhoBase ?? "";
$nomeUsuario = $_SESSION["usuario_nome"] ?? "Usuario";
$emailUsuario = $_SESSION["usuario_email"] ?? "";
$mensagemAtual = obterMensagem();
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($tituloPagina) ?> - TechSolutions</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@400;500;600;700&display=block" rel="stylesheet">
    <link rel="stylesheet" href="<?= e($caminhoBase) ?>assets/css/style.css">
</head>

<body>
    <div class="app-shell">
        <aside class="sidebar">
            <a class="brand" href="<?= e($caminhoBase) ?>dashboard.php">
                <span class="material-symbols-outlined brand-icon">terminal</span>
                <span>
                    <strong>TechSolutions</strong>
                    <small>Admin Console</small>
                </span>
            </a>

            <nav class="side-nav">
                <a class="nav-link <?= $paginaAtual === "dashboard" ? "active" : "" ?>" href="<?= e($caminhoBase) ?>dashboard.php">
                    <span class="material-symbols-outlined">dashboard</span>
                    Dashboard
                </a>
                <a class="nav-link <?= $paginaAtual === "usuarios" ? "active" : "" ?>" href="<?= e($caminhoBase) ?>usuarios/listar.php">
                    <span class="material-symbols-outlined">group</span>
                    Usuarios
                </a>
                <a class="nav-link <?= $paginaAtual === "tarefas" ? "active" : "" ?>" href="<?= e($caminhoBase) ?>tarefas/listar.php">
                    <span class="material-symbols-outlined">assignment</span>
                    Tarefas
                </a>
            </nav>

            <a class="logout-link" href="<?= e($caminhoBase) ?>logout.php">
                <span class="material-symbols-outlined">logout</span>
                Sair do sistema
            </a>
        </aside>

        <div class="main-area">
            <header class="topbar">
                <div>
                    <p class="eyebrow">Sistema interno</p>
                    <strong><?= e($tituloPagina) ?></strong>
                </div>

                <div class="user-chip">
                    <span class="material-symbols-outlined">account_circle</span>
                    <span>
                        <strong><?= e($nomeUsuario) ?></strong>
                        <small><?= e($emailUsuario) ?></small>
                    </span>
                </div>
            </header>

            <main class="content">
                <?php if ($mensagemAtual["texto"]): ?>
                    <div class="alert <?= $mensagemAtual["tipo"] === "sucesso" ? "alert-success" : "alert-error" ?>">
                        <span class="material-symbols-outlined"><?= $mensagemAtual["tipo"] === "sucesso" ? "check_circle" : "error" ?></span>
                        <?= e($mensagemAtual["texto"]) ?>
                    </div>
                <?php endif; ?>
