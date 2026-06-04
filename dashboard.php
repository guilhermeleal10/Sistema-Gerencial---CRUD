<?php
session_start();

require_once __DIR__ . "/conexao.php";
require_once __DIR__ . "/funcoes.php";

protegerPagina("login.php");

$totalUsuarios = 0;
$totalTarefas = 0;
$tarefasPendentes = 0;
$tarefasAndamento = 0;
$tarefasConcluidas = 0;

$resultado = mysqli_query($conn, "SELECT COUNT(*) AS total FROM usuarios");
if ($resultado) {
    $linha = mysqli_fetch_assoc($resultado);
    $totalUsuarios = (int) $linha["total"];
}

$resultado = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tarefas");
if ($resultado) {
    $linha = mysqli_fetch_assoc($resultado);
    $totalTarefas = (int) $linha["total"];
}

$resultado = mysqli_query($conn, "SELECT status, COUNT(*) AS total FROM tarefas GROUP BY status");
if ($resultado) {
    while ($linha = mysqli_fetch_assoc($resultado)) {
        $status = normalizarStatus($linha["status"]);

        if ($status === "Pendente") {
            $tarefasPendentes += (int) $linha["total"];
        }

        if ($status === "Em andamento") {
            $tarefasAndamento += (int) $linha["total"];
        }

        if ($status === "Concluído") {
            $tarefasConcluidas += (int) $linha["total"];
        }
    }
}

$tarefasRecentes = mysqli_query(
    $conn,
    "SELECT id, titulo, data_tarefa, status FROM tarefas ORDER BY data_tarefa ASC, id DESC LIMIT 6"
);

$tituloPagina = "Dashboard";
$paginaAtual = "dashboard";
$caminhoBase = "";
require_once __DIR__ . "/layout/topo.php";
?>

<section class="page-heading">
    <div>
        <p class="eyebrow">Painel geral</p>
        <h1>Controle de agendamentos</h1>
        <p>Resumo dos usuarios e das tarefas internas cadastradas.</p>
    </div>

    <div class="split-actions">
        <a class="btn btn-secondary" href="usuarios/cadastrar.php">
            <span class="material-symbols-outlined">person_add</span>
            Novo usuario
        </a>
        <a class="btn btn-primary" href="tarefas/cadastrar.php">
            <span class="material-symbols-outlined">add_task</span>
            Nova tarefa
        </a>
    </div>
</section>

<section class="stats-grid">
    <article class="stat-card">
        <div>
            <small>Usuarios</small>
            <strong><?= $totalUsuarios ?></strong>
        </div>
        <span class="material-symbols-outlined stat-icon">group</span>
    </article>

    <article class="stat-card">
        <div>
            <small>Total de tarefas</small>
            <strong><?= $totalTarefas ?></strong>
        </div>
        <span class="material-symbols-outlined stat-icon">event_note</span>
    </article>

    <article class="stat-card">
        <div>
            <small>Pendentes</small>
            <strong><?= $tarefasPendentes ?></strong>
        </div>
        <span class="material-symbols-outlined stat-icon">pending_actions</span>
    </article>

    <article class="stat-card">
        <div>
            <small>Em andamento</small>
            <strong><?= $tarefasAndamento ?></strong>
        </div>
        <span class="material-symbols-outlined stat-icon">sync</span>
    </article>

    <article class="stat-card">
        <div>
            <small>Concluídas</small>
            <strong><?= $tarefasConcluidas ?></strong>
        </div>
        <span class="material-symbols-outlined stat-icon">task_alt</span>
    </article>
</section>

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Proximas tarefas</h2>
            <p>Lista rapida dos agendamentos cadastrados.</p>
        </div>
        <a class="btn btn-secondary" href="tarefas/listar.php">
            <span class="material-symbols-outlined">list_alt</span>
            Ver tarefas
        </a>
    </div>

    <?php if (!$tarefasRecentes || mysqli_num_rows($tarefasRecentes) === 0): ?>
        <div class="empty-state">
            <span class="material-symbols-outlined">event_busy</span>
            <p>Nenhuma tarefa cadastrada.</p>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Titulo</th>
                        <th>Data</th>
                        <th>Status</th>
                        <th>Acoes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($tarefa = mysqli_fetch_assoc($tarefasRecentes)): ?>
                        <tr>
                            <td><?= e($tarefa["titulo"]) ?></td>
                            <td><?= e(formatarData($tarefa["data_tarefa"])) ?></td>
                            <td><span class="<?= e(statusClasse($tarefa["status"])) ?>"><?= e(normalizarStatus($tarefa["status"])) ?></span></td>
                            <td>
                                <a class="icon-btn" title="Editar" href="tarefas/editar.php?id=<?= (int) $tarefa["id"] ?>">
                                    <span class="material-symbols-outlined">edit</span>
                                </a>
                                <a class="icon-btn danger" title="Excluir" href="tarefas/excluir.php?id=<?= (int) $tarefa["id"] ?>">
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

<?php require_once __DIR__ . "/layout/rodape.php"; ?>
