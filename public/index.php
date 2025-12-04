<?php require_once __DIR__ . '/../src/db_init.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Busca Benchmark</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="container">
    <header>
        <h1>Benchmark de Busca</h1>
    </header>

    <div class="search-panel card">
        <div class="search-row">
            <input type="text" id="search" placeholder="Digite um nome...">
            <button id="btnSearch">Buscar</button>
            <button id="btnClear">Limpar</button>
        </div>
    </div>

    <div class="stats-grid">
        <div class="small-card card">
            <div class="card-title">Sequencial</div>
            <div class="card-value" id="t_seq">—</div>
        </div>
        <div class="small-card card">
            <div class="card-title">Indexado</div>
            <div class="card-value" id="t_idx">—</div>
        </div>
        <div class="small-card card">
            <div class="card-title">Hashmap</div>
            <div class="card-value" id="t_hash">—</div>
        </div>
    </div>

    <div class="chart-container">
        <canvas id="benchmarkChart"></canvas>
    </div>

    <div id="results-container"></div>
</div>

<script src="assets/app.js"></script>

</body>
</html>