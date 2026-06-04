<?php

function e($valor)
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, "UTF-8");
}

function protegerPagina($caminhoLogin)
{
    if (!isset($_SESSION["usuario_id"])) {
        header("Location: " . $caminhoLogin);
        exit;
    }
}

function definirMensagem($texto, $tipo)
{
    $_SESSION["mensagem"] = $texto;
    $_SESSION["tipo_mensagem"] = $tipo;
}

function obterMensagem()
{
    $mensagem = [
        "texto" => $_SESSION["mensagem"] ?? "",
        "tipo" => $_SESSION["tipo_mensagem"] ?? "",
    ];

    unset($_SESSION["mensagem"], $_SESSION["tipo_mensagem"]);

    return $mensagem;
}

function redirecionarComMensagem($destino, $texto, $tipo = "sucesso")
{
    definirMensagem($texto, $tipo);
    header("Location: " . $destino);
    exit;
}

function jsValor($valor)
{
    return htmlspecialchars(
        json_encode($valor, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP),
        ENT_QUOTES,
        "UTF-8"
    );
}

function statusOpcoes()
{
    return ["Pendente", "Em andamento", "Concluído"];
}

function normalizarStatus($status)
{
    if ($status === "Concluido") {
        return "Concluído";
    }

    return $status;
}

function statusClasse($status)
{
    $status = normalizarStatus($status);

    if ($status === "Concluído") {
        return "status-badge status-done";
    }

    if ($status === "Em andamento") {
        return "status-badge status-progress";
    }

    return "status-badge status-pending";
}

function formatarData($data)
{
    if (!$data) {
        return "-";
    }

    return date("d/m/Y", strtotime($data));
}

function resumirTexto($texto, $limite = 70)
{
    $texto = trim((string) $texto);

    if (strlen($texto) <= $limite) {
        return $texto;
    }

    return substr($texto, 0, $limite) . "...";
}

?>
