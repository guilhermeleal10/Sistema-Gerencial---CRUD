<?php
session_start();

require_once __DIR__ . "/../conexao.php";
require_once __DIR__ . "/../funcoes.php";

protegerPagina("../login.php");

$id = (int) ($_GET["id"] ?? 0);

if ($id <= 0) {
    redirecionarComMensagem("listar.php", "Usuario invalido.", "erro");
}

if (isset($_GET["confirmar"])) {
    if ((int) $_SESSION["usuario_id"] === $id) {
        redirecionarComMensagem("listar.php", "Voce nao pode excluir o usuario logado.", "erro");
    }

    if (mysqli_query($conn, "DELETE FROM usuarios WHERE id = $id")) {
        redirecionarComMensagem("listar.php", "Usuario excluido com sucesso.", "sucesso");
    }

    redirecionarComMensagem("listar.php", "Nao foi possivel excluir o usuario.", "erro");
}

$resultado = mysqli_query($conn, "SELECT id, nome, email FROM usuarios WHERE id = $id LIMIT 1");
$usuario = $resultado ? mysqli_fetch_assoc($resultado) : null;

if (!$usuario) {
    redirecionarComMensagem("listar.php", "Usuario nao encontrado.", "erro");
}

$tituloPagina = "Excluir usuario";
$paginaAtual = "usuarios";
$caminhoBase = "../";
require_once __DIR__ . "/../layout/topo.php";
?>

<section class="page-heading">
    <div>
        <p class="eyebrow">Usuarios</p>
        <h1>Excluir usuario</h1>
        <p>Confirme a remocao do registro selecionado.</p>
    </div>
</section>

<section class="panel confirm-box">
    <div class="panel-heading">
        <div>
            <h2><?= e($usuario["nome"]) ?></h2>
            <p><?= e($usuario["email"]) ?></p>
        </div>
    </div>

    <div class="table-toolbar">
        <a class="btn btn-secondary" href="listar.php">
            <span class="material-symbols-outlined">arrow_back</span>
            Cancelar
        </a>
        <a class="btn btn-danger" href="excluir.php?id=<?= (int) $usuario["id"] ?>&confirmar=1">
            <span class="material-symbols-outlined">delete_forever</span>
            Excluir
        </a>
    </div>
</section>

<?php require_once __DIR__ . "/../layout/rodape.php"; ?>
