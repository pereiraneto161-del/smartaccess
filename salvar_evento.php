
<?php

header("Content-Type: application/json; charset=UTF-8");

require_once "conexao.php";

// Recebe os dados enviados pelo JavaScript
$dados = json_decode(file_get_contents("php://input"), true);

if (!$dados || !isset($dados["mensagem"])) {

    http_response_code(400);

    echo json_encode([
        "sucesso" => false,
        "erro" => "Dados inválidos."
    ]);

    exit;
}

$mensagemOriginal = trim($dados["mensagem"]);

if ($mensagemOriginal === "" || strlen($mensagemOriginal) > 255) {

    http_response_code(400);

    echo json_encode([
        "sucesso" => false,
        "erro" => "Mensagem vazia ou muito longa."
    ]);

    exit;
}

// Identifica o tipo de evento
if (strpos($mensagemOriginal, "Digitado:") === 0) {

    $tipo = "digitacao";
    $mensagem = "Tecla pressionada (conteúdo protegido)";

} elseif (strpos($mensagemOriginal, "Senha correta!") !== false) {

    $tipo = "permitido";
    $mensagem = "Senha correta! Acesso permitido.";

} elseif (strpos($mensagemOriginal, "Senha incorreta!") !== false) {

    $tipo = "negado";
    $mensagem = "Senha incorreta! Acesso negado.";

} elseif (strpos($mensagemOriginal, "SmartAccess pronto!") !== false) {

    $tipo = "inicializacao";
    $mensagem = "SmartAccess iniciado e pronto.";

} else {

    $tipo = "mensagem";
    $mensagem = $mensagemOriginal;
}

try {

    $sql = "INSERT INTO eventos
            (tipo_evento, mensagem)
            VALUES (:tipo, :mensagem)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":tipo" => $tipo,
        ":mensagem" => $mensagem
    ]);

    echo json_encode([
        "sucesso" => true,
        "id" => $pdo->lastInsertId(),
        "mensagem" => "Evento armazenado com sucesso."
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "erro" => "Não foi possível armazenar o evento."
    ]);

}
