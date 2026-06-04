<?php
session_start();

require_once __DIR__ . "/../conexao.php";
require_once __DIR__ . "/../funcoes.php";

protegerPagina("../login.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int) ($_POST["id"] ?? 0);
    $nome = trim($_POST["nome"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";

    if ($id <= 0 || $nome === "" || $email === "") {
        redirecionarComMensagem("listar.php", "Preencha os campos obrigatorios.", "erro");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        redirecionarComMensagem("editar.php?id=" . $id, "Informe um email valido.", "erro");
    }

    if ($senha !== "" && strlen($senha) < 6) {
        redirecionarComMensagem("editar.php?id=" . $id, "A nova senha deve ter pelo menos 6 caracteres.", "erro");
    }

    $nomeSeguro = mysqli_real_escape_string($conn, $nome);
    $emailSeguro = mysqli_real_escape_string($conn, $email);

    $resultadoEmail = mysqli_query($conn, "SELECT id FROM usuarios WHERE email = '$emailSeguro' AND id <> $id LIMIT 1");
    if ($resultadoEmail && mysqli_num_rows($resultadoEmail) > 0) {
        redirecionarComMensagem("editar.php?id=" . $id, "Ja existe outro usuario com este email.", "erro");
    }

    if ($senha !== "") {
        $senhaSegura = mysqli_real_escape_string($conn, password_hash($senha, PASSWORD_DEFAULT));
        $sql = "UPDATE usuarios SET nome = '$nomeSeguro', email = '$emailSeguro', senha = '$senhaSegura' WHERE id = $id";
    } else {
        $sql = "UPDATE usuarios SET nome = '$nomeSeguro', email = '$emailSeguro' WHERE id = $id";
    }

    if (mysqli_query($conn, $sql)) {
        if ((int) $_SESSION["usuario_id"] === $id) {
            $_SESSION["usuario_nome"] = $nome;
            $_SESSION["usuario_email"] = $email;
        }

        redirecionarComMensagem("listar.php", "Usuario atualizado com sucesso.", "sucesso");
    }

    redirecionarComMensagem("editar.php?id=" . $id, "Nao foi possivel atualizar o usuario.", "erro");
}

$id = (int) ($_GET["id"] ?? 0);

if ($id <= 0) {
    redirecionarComMensagem("listar.php", "Usuario invalido.", "erro");
}

$resultado = mysqli_query($conn, "SELECT id, nome, email FROM usuarios WHERE id = $id LIMIT 1");
$usuario = $resultado ? mysqli_fetch_assoc($resultado) : null;

if (!$usuario) {
    redirecionarComMensagem("listar.php", "Usuario nao encontrado.", "erro");
}

$tituloPagina = "Editar usuario";
$paginaAtual = "usuarios";
$caminhoBase = "../";
require_once __DIR__ . "/../layout/topo.php";
?>

<section class="page-heading">
    <div>
        <p class="eyebrow">Usuarios</p>
        <h1>Editar usuario</h1>
        <p>Atualize os dados da conta selecionada.</p>
    </div>
</section>

<form class="form-card" method="POST" action="editar.php">
    <input type="hidden" name="id" value="<?= (int) $usuario["id"] ?>">

    <div class="form-grid">
        <div class="field full">
            <label for="nome">Nome</label>
            <input id="nome" name="nome" type="text" required maxlength="100" value="<?= e($usuario["nome"]) ?>">
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" required maxlength="100" value="<?= e($usuario["email"]) ?>">
        </div>

        <div class="field">
            <label for="senha">Nova senha</label>
            <input id="senha" name="senha" type="password" maxlength="100" placeholder="Manter senha atual">
        </div>
    </div>

    <div class="form-actions">
        <a class="btn btn-secondary" href="listar.php">
            <span class="material-symbols-outlined">arrow_back</span>
            Voltar
        </a>
        <button class="btn btn-primary" type="submit">
            <span class="material-symbols-outlined">save</span>
            Salvar alteracoes
        </button>
    </div>
</form>

<?php require_once __DIR__ . "/../layout/rodape.php"; ?>
