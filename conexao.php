<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "empresa_agendamento";

mysqli_report(MYSQLI_REPORT_OFF);

$conn = mysqli_connect($host, $user, $pass);

if (!$conn) {
    die("Erro de conexao: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

if (!mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS empresa_agendamento CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
    die("Erro ao criar banco de dados: " . mysqli_error($conn));
}

if (!mysqli_select_db($conn, $db)) {
    die("Erro ao selecionar banco de dados: " . mysqli_error($conn));
}

$sqlUsuarios = "
    CREATE TABLE IF NOT EXISTS usuarios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nome VARCHAR(100),
        email VARCHAR(100),
        senha VARCHAR(100)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
";

if (!mysqli_query($conn, $sqlUsuarios)) {
    die("Erro ao criar tabela usuarios: " . mysqli_error($conn));
}

$sqlTarefas = "
    CREATE TABLE IF NOT EXISTS tarefas (
        id INT AUTO_INCREMENT PRIMARY KEY,
        titulo VARCHAR(100),
        descricao TEXT,
        data_tarefa DATE,
        status VARCHAR(50)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
";

if (!mysqli_query($conn, $sqlTarefas)) {
    die("Erro ao criar tabela tarefas: " . mysqli_error($conn));
}

mysqli_query($conn, "UPDATE tarefas SET status = 'Concluído' WHERE status = 'Concluido'");

$resultadoUsuarios = mysqli_query($conn, "SELECT COUNT(*) AS total FROM usuarios");
$linhaUsuarios = mysqli_fetch_assoc($resultadoUsuarios);

if ((int) $linhaUsuarios["total"] === 0) {
    $nome = mysqli_real_escape_string($conn, "Administrador");
    $email = mysqli_real_escape_string($conn, "admin@admin.com");
    $senha = mysqli_real_escape_string($conn, password_hash("123456", PASSWORD_DEFAULT));

    mysqli_query(
        $conn,
        "INSERT INTO usuarios (nome, email, senha) VALUES ('$nome', '$email', '$senha')"
    );
}

?>
