<?php
// src/functions.php

function get_db() {
    return new PDO('sqlite:' . __DIR__ . '/../data/app.db');
}

/* 1. BUSCA SEQUENCIAL */
function search_sequential($pdo, $q, $limit = 10) {
    $stmt = $pdo->query("SELECT * FROM pessoas");
    $results = [];
    $q = mb_strtolower($q); // Transforma busca em minúsculo

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        // mb_stripos verifica se contém o texto ignorando Case
        if (mb_stripos($row['nome'], $q) !== false) {
            $results[] = $row;
            if (count($results) >= $limit) break;
        }
    }
    return $results;
}

/* 2. BUSCA INDEXADA (SQL) */
function search_indexed($pdo, $q, $limit = 10) {
    // No SQLite, LIKE é case-insensitive para caracteres ASCII (A-Z)
    $stmt = $pdo->prepare("SELECT * FROM pessoas WHERE nome LIKE ? LIMIT ?");
    $stmt->execute(['%' . $q . '%', $limit]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* 3. HASHMAP (Memória) */
function build_hashmap($pdo) {
    $stmt = $pdo->query("SELECT * FROM pessoas");
    $map = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $key = mb_strtolower($row['nome']); // Chave em minúsculo
        if (!isset($map[$key])) $map[$key] = [];
        $map[$key][] = $row;
    }
    return $map;
}

function search_hashmap($map, $q, $limit = 10) {
    $q = mb_strtolower(trim($q));
    $results = [];

    // Busca Exata (O(1))
    if (isset($map[$q])) {
        return array_slice($map[$q], 0, $limit);
    }

    // Busca Parcial (Fallback)
    foreach ($map as $key => $list) {
        if (strpos($key, $q) !== false) {
            foreach ($list as $item) {
                $results[] = $item;
                if (count($results) >= $limit) return $results;
            }
        }
    }
    return $results;
}