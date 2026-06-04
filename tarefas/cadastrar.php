<?php
session_start();

require_once __DIR__ . "/../conexao.php";
require_once __DIR__ . "/../funcoes.php";

protegerPagina("../login.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titulo = trim($_POST["titulo"] ?? "");
    $descricao = trim($_POST["descricao"] ?? "");
    $dataTarefa = trim($_POST["data_tarefa"] ?? "");
    $status = trim($_POST["status"] ?? "");

    if ($titulo === "" || $descricao === "" || $dataTarefa === "" || $status === "") {
        redirecionarComMensagem("cadastrar.php", "Preencha todos os campos.", "erro");
    }

    if (!preg_match("/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/", $dataTarefa)) {
        redirecionarComMensagem("cadastrar.php", "Informe uma data valida.", "erro");
    }

    if (!in_array($status, statusOpcoes(), true)) {
        redirecionarComMensagem("cadastrar.php", "Status invalido.", "erro");
    }

    $tituloSeguro = mysqli_real_escape_string($conn, $titulo);
    $descricaoSeguro = mysqli_real_escape_string($conn, $descricao);
    $dataSegura = mysqli_real_escape_string($conn, $dataTarefa);
    $statusSeguro = mysqli_real_escape_string($conn, $status);

    $sql = "
        INSERT INTO tarefas (titulo, descricao, data_tarefa, status)
        VALUES ('$tituloSeguro', '$descricaoSeguro', '$dataSegura', '$statusSeguro')
    ";

    if (mysqli_query($conn, $sql)) {
        redirecionarComMensagem("listar.php", "Tarefa cadastrada com sucesso.", "sucesso");
    }

    redirecionarComMensagem("cadastrar.php", "Nao foi possivel cadastrar a tarefa.", "erro");
}

$tituloPagina = "Cadastrar tarefa";
$paginaAtual = "tarefas";
$caminhoBase = "../";
require_once __DIR__ . "/../layout/topo.php";
?>

<section class="page-heading">
    <div>
        <p class="eyebrow">Tarefas</p>
        <h1>Cadastrar tarefa</h1>
        <p>Registre um novo agendamento interno.</p>
    </div>
</section>

<form class="form-card" method="POST" action="cadastrar.php">
    <div class="form-grid">
        <div class="field full">
            <label for="titulo">Titulo</label>
            <input id="titulo" name="titulo" type="text" required maxlength="100">
        </div>

        <div class="field">
            <label for="data_tarefa">Data da tarefa</label>
            <input id="data_tarefa" name="data_tarefa" type="date" required>
        </div>

        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <?php foreach (statusOpcoes() as $opcao): ?>
                    <option value="<?= e($opcao) ?>"><?= e($opcao) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="field full">
            <label for="descricao">Descricao</label>
            <textarea id="descricao" name="descricao" required></textarea>
        </div>
    </div>

    <div class="form-actions">
        <a class="btn btn-secondary" href="listar.php">
            <span class="material-symbols-outlined">arrow_back</span>
            Voltar
        </a>
        <button class="btn btn-primary" type="submit">
            <span class="material-symbols-outlined">save</span>
            Salvar tarefa
        </button>
    </div>
</form>

<?php require_once __DIR__ . "/../layout/rodape.php"; ?>
