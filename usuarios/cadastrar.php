<?php
session_start();

require_once __DIR__ . "/../conexao.php";
require_once __DIR__ . "/../funcoes.php";

protegerPagina("../login.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";

    if ($nome === "" || $email === "" || $senha === "") {
        redirecionarComMensagem("cadastrar.php", "Preencha todos os campos.", "erro");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        redirecionarComMensagem("cadastrar.php", "Informe um email valido.", "erro");
    }

    if (strlen($senha) < 6) {
        redirecionarComMensagem("cadastrar.php", "A senha deve ter pelo menos 6 caracteres.", "erro");
    }

    $emailSeguro = mysqli_real_escape_string($conn, $email);
    $resultadoEmail = mysqli_query($conn, "SELECT id FROM usuarios WHERE email = '$emailSeguro' LIMIT 1");

    if ($resultadoEmail && mysqli_num_rows($resultadoEmail) > 0) {
        redirecionarComMensagem("cadastrar.php", "Ja existe um usuario com este email.", "erro");
    }

    $nomeSeguro = mysqli_real_escape_string($conn, $nome);
    $senhaSegura = mysqli_real_escape_string($conn, password_hash($senha, PASSWORD_DEFAULT));

    $sql = "INSERT INTO usuarios (nome, email, senha) VALUES ('$nomeSeguro', '$emailSeguro', '$senhaSegura')";

    if (mysqli_query($conn, $sql)) {
        redirecionarComMensagem("listar.php", "Usuario cadastrado com sucesso.", "sucesso");
    }

    redirecionarComMensagem("cadastrar.php", "Nao foi possivel cadastrar o usuario.", "erro");
}

$tituloPagina = "Cadastrar usuario";
$paginaAtual = "usuarios";
$caminhoBase = "../";
require_once __DIR__ . "/../layout/topo.php";
?>

<section class="page-heading">
    <div>
        <p class="eyebrow">Usuarios</p>
        <h1>Cadastrar usuario</h1>
        <p>Crie uma nova conta para acesso ao sistema.</p>
    </div>
</section>

<form class="form-card" method="POST" action="cadastrar.php">
    <div class="form-grid">
        <div class="field full">
            <label for="nome">Nome</label>
            <input id="nome" name="nome" type="text" required maxlength="100">
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" required maxlength="100">
        </div>

        <div class="field">
            <label for="senha">Senha</label>
            <input id="senha" name="senha" type="password" required maxlength="100">
        </div>
    </div>

    <div class="form-actions">
        <a class="btn btn-secondary" href="listar.php">
            <span class="material-symbols-outlined">arrow_back</span>
            Voltar
        </a>
        <button class="btn btn-primary" type="submit">
            <span class="material-symbols-outlined">save</span>
            Salvar usuario
        </button>
    </div>
</form>

<?php require_once __DIR__ . "/../layout/rodape.php"; ?>
