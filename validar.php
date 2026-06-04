<?php
session_start();

require_once __DIR__ . "/conexao.php";

function voltarLogin($mensagem)
{
    $_SESSION["mensagem_login"] = $mensagem;
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";

if ($email === "" || $senha === "") {
    voltarLogin("Informe email e senha.");
}

$emailSeguro = mysqli_real_escape_string($conn, $email);
$sql = "SELECT id, nome, email, senha FROM usuarios WHERE email = '$emailSeguro' LIMIT 1";
$resultado = mysqli_query($conn, $sql);
$usuario = mysqli_fetch_assoc($resultado);

if (!$usuario) {
    voltarLogin("Email ou senha invalidos.");
}

$senhaSalva = (string) $usuario["senha"];
$senhaValida = password_verify($senha, $senhaSalva);

if (!$senhaValida && hash_equals($senhaSalva, $senha)) {
    $senhaValida = true;
    $novoHash = mysqli_real_escape_string($conn, password_hash($senha, PASSWORD_DEFAULT));
    $idUsuario = (int) $usuario["id"];
    mysqli_query($conn, "UPDATE usuarios SET senha = '$novoHash' WHERE id = $idUsuario");
}

if (!$senhaValida) {
    voltarLogin("Email ou senha invalidos.");
}

session_regenerate_id(true);

$_SESSION["usuario_id"] = (int) $usuario["id"];
$_SESSION["usuario_nome"] = $usuario["nome"];
$_SESSION["usuario_email"] = $usuario["email"];

header("Location: dashboard.php");
exit;

?>
