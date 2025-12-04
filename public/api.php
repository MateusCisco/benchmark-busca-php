<?php
// public/api.php

// Desativa exibição de erros na tela para não quebrar o JSON
ini_set('display_errors', 0);
error_reporting(E_ALL);

header("Content-Type: application/json; charset=utf-8");

try {
    require_once __DIR__ . "/../src/functions.php";

    $q = $_GET["q"] ?? "";

    if (strlen($q) < 2) {
        echo json_encode([]);
        exit;
    }

    $pdo = get_db();
    
    // Garante construção do hashmap
    $hashmap = build_hashmap($pdo); 

    // Medidas
    $start = microtime(true);
    $seq = search_sequential($pdo, $q);
    $t_seq = number_format((microtime(true) - $start) * 1000, 2);

    $start = microtime(true);
    $idx = search_indexed($pdo, $q);
    $t_idx = number_format((microtime(true) - $start) * 1000, 2);

    $start = microtime(true);
    $hash = search_hashmap($hashmap, $q);
    $t_hash = number_format((microtime(true) - $start) * 1000, 2);

    echo json_encode([
        "t_seq" => $t_seq . " ms",
        "t_idx" => $t_idx . " ms",
        "t_hash" => $t_hash . " ms",
        "idx" => $idx // Retornamos a lista indexada para exibir na tabela
    ]);

} catch (Exception $e) {
    // Se der erro, devolve JSON de erro
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
}