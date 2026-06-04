<?php
session_start();

require_once __DIR__ . "/../conexao.php";
require_once __DIR__ . "/../funcoes.php";

protegerPagina("../login.php");

$resultado = mysqli_query($conn, "SELECT id, nome, email FROM usuarios ORDER BY id DESC");
$totalUsuarios = $resultado ? mysqli_num_rows($resultado) : 0;

$tituloPagina = "Usuarios";
$paginaAtual = "usuarios";
$caminhoBase = "../";
require_once __DIR__ . "/../layout/topo.php";
?>

<section class="page-heading">
    <div>
        <p class="eyebrow">CRUD</p>
        <h1>Usuarios</h1>
        <p>Gerencie as contas que acessam o sistema.</p>
    </div>

    <a class="btn btn-primary" href="cadastrar.php">
        <span class="material-symbols-outlined">person_add</span>
        Novo usuario
    </a>
</section>

<section class="panel">
    <div class="table-toolbar">
        <div class="search-box">
            <span class="material-symbols-outlined">search</span>
            <input type="text" placeholder="Buscar usuario" data-table-search data-table="#tabelaUsuarios" data-counter="#contadorUsuarios">
        </div>
        <strong><span id="contadorUsuarios"><?= $totalUsuarios ?></span> registro(s)</strong>
    </div>

    <?php if (!$resultado || $totalUsuarios === 0): ?>
        <div class="empty-state">
            <span class="material-symbols-outlined">group_off</span>
            <p>Nenhum usuario cadastrado.</p>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table id="tabelaUsuarios">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Acoes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($usuario = mysqli_fetch_assoc($resultado)): ?>
                        <tr>
                            <td>#<?= (int) $usuario["id"] ?></td>
                            <td><?= e($usuario["nome"]) ?></td>
                            <td><?= e($usuario["email"]) ?></td>
                            <td>
                                <a class="icon-btn" title="Editar" href="editar.php?id=<?= (int) $usuario["id"] ?>">
                                    <span class="material-symbols-outlined">edit</span>
                                </a>
                                <a class="icon-btn danger" title="Excluir" href="excluir.php?id=<?= (int) $usuario["id"] ?>">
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
