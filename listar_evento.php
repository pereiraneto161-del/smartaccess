
<?php

header("Content-Type: application/json; charset=UTF-8");

require_once "conexao.php";

try {

    // Recupera os últimos 100 eventos
    $sql = "SELECT
                id,
                tipo_evento,
                mensagem,
                DATE_FORMAT(data_hora, '%d/%m/%Y %H:%i:%s') AS data_hora
            FROM eventos
            ORDER BY id DESC
            LIMIT 100";

    $stmt = $pdo->query($sql);

    $eventos = array_reverse($stmt->fetchAll());

    // Recupera os indicadores
    $sqlContagem = "
        SELECT
            COUNT(CASE WHEN tipo_evento = 'permitido'
                THEN 1 END) AS permitidos,

            COUNT(CASE WHEN tipo_evento = 'negado'
                THEN 1 END) AS negados,

            COUNT(CASE WHEN tipo_evento = 'digitacao'
                THEN 1 END) AS digitacoes,

            COUNT(*) AS total
        FROM eventos
    ";

    $contagem = $pdo->query($sqlContagem)->fetch();

    echo json_encode([
        "sucesso" => true,
        "eventos" => $eventos,
        "estatisticas" => $contagem
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "erro" => "Erro ao consultar os eventos."
    ]);

}
