<?php
// src/db_init.php

$dbFile = __DIR__ . '/../data/app.db';

if (!file_exists(dirname($dbFile))) {
    mkdir(dirname($dbFile), 0777, true);
}

try {
    $pdo = new PDO('sqlite:' . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Erro DB: " . $e->getMessage());
}

// Cria tabela
$pdo->exec("CREATE TABLE IF NOT EXISTS pessoas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT,
    email TEXT,
    idade INTEGER
)");

// Cria índice
$pdo->exec("CREATE INDEX IF NOT EXISTS idx_nome ON pessoas(nome)");

// Verifica se precisa popular
$count = $pdo->query("SELECT COUNT(*) FROM pessoas")->fetchColumn();

if ($count < 5000) {
    $pdo->beginTransaction();
    
    // LISTA SEM ACENTOS para facilitar a busca
    $nomes = ['Ana','Bruno','Carlos','Daniel','Eduardo','Fernanda','Gabriel','Helena','Igor','Julia','Lucas','Mateus','Nicolas','Olivia','Pedro','Rafael','Sofia','Tiago','Ursula','Vinicius', 'Joao', 'Vitoria', 'Andre', 'Monica'];
    
    $sobrenomes = ['Silva','Santos','Oliveira','Souza','Lima','Pereira','Ferreira','Costa','Rodrigues','Almeida','Nascimento','Alves','Carvalho','Mendes','Ribeiro', 'Goncalves', 'Araujo'];

    $stmt = $pdo->prepare("INSERT INTO pessoas (nome, email, idade) VALUES (?, ?, ?)");

    for ($i = 0; $i < 5000; $i++) {
        // Gera nome sem acentos
        $nome = $nomes[array_rand($nomes)] . ' ' . $sobrenomes[array_rand($sobrenomes)];
        
        // Gera email
        $cleanName = strtolower(str_replace(' ', '', $nome));
        $email = $cleanName . rand(100,999) . "@email.com";
        $idade = rand(18, 90);

        $stmt->execute([$nome, $email, $idade]);
    }
    $pdo->commit();
}