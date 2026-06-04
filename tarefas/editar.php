<?php
session_start();

require_once __DIR__ . "/../conexao.php";
require_once __DIR__ . "/../funcoes.php";

protegerPagina("../login.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int) ($_POST["id"] ?? 0);
    $titulo = trim($_POST["titulo"] ?? "");
    $descricao = trim($_POST["descricao"] ?? "");
    $dataTarefa = trim($_POST["data_tarefa"] ?? "");
    $status = trim($_POST["status"] ?? "");

    if ($id <= 0 || $titulo === "" || $descricao === "" || $dataTarefa === "" || $status === "") {
        redirecionarComMensagem("listar.php", "Preencha todos os campos.", "erro");
    }

    if (!preg_match("/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/", $dataTarefa)) {
        redirecionarComMensagem("editar.php?id=" . $id, "Informe uma data valida.", "erro");
    }

    if (!in_array($status, statusOpcoes(), true)) {
        redirecionarComMensagem("editar.php?id=" . $id, "Status invalido.", "erro");
    }

    $tituloSeguro = mysqli_real_escape_string($conn, $titulo);
    $descricaoSeguro = mysqli_real_escape_string($conn, $descricao);
    $dataSegura = mysqli_real_escape_string($conn, $dataTarefa);
    $statusSeguro = mysqli_real_escape_string($conn, $status);

    $sql = "
        UPDATE tarefas
        SET titulo = '$tituloSeguro',
            descricao = '$descricaoSeguro',
            data_tarefa = '$dataSegura',
            status = '$statusSeguro'
        WHERE id = $id
    ";

    if (mysqli_query($conn, $sql)) {
        redirecionarComMensagem("listar.php", "Tarefa atualizada com sucesso.", "sucesso");
    }

    redirecionarComMensagem("editar.php?id=" . $id, "Nao foi possivel atualizar a tarefa.", "erro");
}

$id = (int) ($_GET["id"] ?? 0);

if ($id <= 0) {
    redirecionarComMensagem("listar.php", "Tarefa invalida.", "erro");
}

$resultado = mysqli_query($conn, "SELECT id, titulo, descricao, data_tarefa, status FROM tarefas WHERE id = $id LIMIT 1");
$tarefa = $resultado ? mysqli_fetch_assoc($resultado) : null;

if (!$tarefa) {
    redirecionarComMensagem("listar.php", "Tarefa nao encontrada.", "erro");
}

$tituloPagina = "Editar tarefa";
$paginaAtual = "tarefas";
$caminhoBase = "../";
require_once __DIR__ . "/../layout/topo.php";
?>

<section class="page-heading">
    <div>
        <p class="eyebrow">Tarefas</p>
        <h1>Editar tarefa</h1>
        <p>Atualize o agendamento selecionado.</p>
    </div>
</section>

<form class="form-card" method="POST" action="editar.php">
    <input type="hidden" name="id" value="<?= (int) $tarefa["id"] ?>">

    <div class="form-grid">
        <div class="field full">
            <label for="titulo">Titulo</label>
            <input id="titulo" name="titulo" type="text" required maxlength="100" value="<?= e($tarefa["titulo"]) ?>">
        </div>

        <div class="field">
            <label for="data_tarefa">Data da tarefa</label>
            <input id="data_tarefa" name="data_tarefa" type="date" required value="<?= e($tarefa["data_tarefa"]) ?>">
        </div>

        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <?php foreach (statusOpcoes() as $opcao): ?>
                    <option value="<?= e($opcao) ?>" <?= $opcao === normalizarStatus($tarefa["status"]) ? "selected" : "" ?>>
                        <?= e($opcao) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="field full">
            <label for="descricao">Descricao</label>
            <textarea id="descricao" name="descricao" required><?= e($tarefa["descricao"]) ?></textarea>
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
