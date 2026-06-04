<?php
session_start();

require_once __DIR__ . "/../conexao.php";
require_once __DIR__ . "/../funcoes.php";

protegerPagina("../login.php");

$id = (int) ($_GET["id"] ?? 0);

if ($id <= 0) {
    redirecionarComMensagem("listar.php", "Tarefa invalida.", "erro");
}

if (isset($_GET["confirmar"])) {
    if (mysqli_query($conn, "DELETE FROM tarefas WHERE id = $id")) {
        redirecionarComMensagem("listar.php", "Tarefa excluida com sucesso.", "sucesso");
    }

    redirecionarComMensagem("listar.php", "Nao foi possivel excluir a tarefa.", "erro");
}

$resultado = mysqli_query($conn, "SELECT id, titulo, data_tarefa, status FROM tarefas WHERE id = $id LIMIT 1");
$tarefa = $resultado ? mysqli_fetch_assoc($resultado) : null;

if (!$tarefa) {
    redirecionarComMensagem("listar.php", "Tarefa nao encontrada.", "erro");
}

$tituloPagina = "Excluir tarefa";
$paginaAtual = "tarefas";
$caminhoBase = "../";
require_once __DIR__ . "/../layout/topo.php";
?>

<section class="page-heading">
    <div>
        <p class="eyebrow">Tarefas</p>
        <h1>Excluir tarefa</h1>
        <p>Confirme a remocao do agendamento selecionado.</p>
    </div>
</section>

<section class="panel confirm-box">
    <div class="panel-heading">
        <div>
            <h2><?= e($tarefa["titulo"]) ?></h2>
            <p><?= e(formatarData($tarefa["data_tarefa"])) ?> - <?= e(normalizarStatus($tarefa["status"])) ?></p>
        </div>
    </div>

    <div class="table-toolbar">
        <a class="btn btn-secondary" href="listar.php">
            <span class="material-symbols-outlined">arrow_back</span>
            Cancelar
        </a>
        <a class="btn btn-danger" href="excluir.php?id=<?= (int) $tarefa["id"] ?>&confirmar=1">
            <span class="material-symbols-outlined">delete_forever</span>
            Excluir
        </a>
    </div>
</section>

<?php require_once __DIR__ . "/../layout/rodape.php"; ?>
