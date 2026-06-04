<?php
session_start();

require_once __DIR__ . "/../conexao.php";
require_once __DIR__ . "/../funcoes.php";

protegerPagina("../login.php");

$resultado = mysqli_query($conn, "SELECT id, titulo, descricao, data_tarefa, status FROM tarefas ORDER BY data_tarefa ASC, id DESC");
$totalTarefas = $resultado ? mysqli_num_rows($resultado) : 0;

$tituloPagina = "Tarefas";
$paginaAtual = "tarefas";
$caminhoBase = "../";
require_once __DIR__ . "/../layout/topo.php";
?>

<section class="page-heading">
    <div>
        <p class="eyebrow">CRUD</p>
        <h1>Tarefas</h1>
        <p>Controle os agendamentos e servicos internos.</p>
    </div>

    <a class="btn btn-primary" href="cadastrar.php">
        <span class="material-symbols-outlined">add_task</span>
        Nova tarefa
    </a>
</section>

<section class="panel">
    <div class="table-toolbar">
        <div class="search-box">
            <span class="material-symbols-outlined">search</span>
            <input type="text" placeholder="Buscar tarefa" data-table-search data-table="#tabelaTarefas" data-counter="#contadorTarefas">
        </div>
        <strong><span id="contadorTarefas"><?= $totalTarefas ?></span> registro(s)</strong>
    </div>

    <?php if (!$resultado || $totalTarefas === 0): ?>
        <div class="empty-state">
            <span class="material-symbols-outlined">event_busy</span>
            <p>Nenhuma tarefa cadastrada.</p>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table id="tabelaTarefas">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Titulo</th>
                        <th>Descricao</th>
                        <th>Data</th>
                        <th>Status</th>
                        <th>Acoes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($tarefa = mysqli_fetch_assoc($resultado)): ?>
                        <tr>
                            <td>#<?= (int) $tarefa["id"] ?></td>
                            <td><?= e($tarefa["titulo"]) ?></td>
                            <td><?= e(resumirTexto($tarefa["descricao"], 70)) ?></td>
                            <td><?= e(formatarData($tarefa["data_tarefa"])) ?></td>
                            <td><span class="<?= e(statusClasse($tarefa["status"])) ?>"><?= e(normalizarStatus($tarefa["status"])) ?></span></td>
                            <td>
                                <a class="icon-btn" title="Editar" href="editar.php?id=<?= (int) $tarefa["id"] ?>">
                                    <span class="material-symbols-outlined">edit</span>
                                </a>
                                <a class="icon-btn danger" title="Excluir" href="excluir.php?id=<?= (int) $tarefa["id"] ?>">
                                    <span class="material-symbols-outlined">delete</span>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . "/../layout/rodape.php"; ?>
