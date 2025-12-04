// Variável global para armazenar a instância do gráfico
let myChart = null;

const input = document.getElementById("search");
const btnSearch = document.getElementById("btnSearch");
const btnClear = document.getElementById("btnClear");

// Eventos
btnSearch.addEventListener("click", search);
input.addEventListener("keypress", (e) => { 
    if(e.key === 'Enter') search(); 
});

btnClear.addEventListener("click", () => {
    input.value = "";
    clearDisplay();
});

function clearDisplay(){
    document.querySelector("#results-container").innerHTML = "";
    document.getElementById("t_seq").textContent = "—";
    document.getElementById("t_idx").textContent = "—";
    document.getElementById("t_hash").textContent = "—";
    
    // Limpa o gráfico se existir
    if (myChart) {
        myChart.destroy();
        myChart = null;
    }
}

async function search(){
    const q = input.value.trim();
    if(q.length < 2) {
        alert("Digite pelo menos 2 letras");
        return;
    }

    try {
        const res = await fetch("api.php?q=" + encodeURIComponent(q));
        const data = await res.json();

        // 1. Atualiza os Textos dos Tempos
        document.getElementById("t_seq").textContent  = data.t_seq;
        document.getElementById("t_idx").textContent  = data.t_idx;
        document.getElementById("t_hash").textContent = data.t_hash;

        // 2. Renderiza o Gráfico
        // O PHP retorna strings como "12.50 ms", o parseFloat extrai apenas o número "12.50"
        const timeSeq = parseFloat(data.t_seq);
        const timeIdx = parseFloat(data.t_idx);
        const timeHash = parseFloat(data.t_hash);

        renderChart(timeSeq, timeIdx, timeHash);

        // 3. Renderiza a Tabela (Exibindo resultados da busca indexada como padrão)
        // Você pode escolher qual lista exibir: data.seq, data.idx ou data.hash
        renderTable(data.idx);

    } catch (error) {
        console.error(error);
        alert("Erro na requisição. Verifique o console (F12).");
    }
}

function renderChart(seq, idx, hash) {
    const ctx = document.getElementById('benchmarkChart').getContext('2d');

    // Se já existir um gráfico anterior, destrua-o antes de criar o novo
    if (myChart) {
        myChart.destroy();
    }

    myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Sequencial (PHP)', 'Indexada (SQL)', 'Hashmap (Memória)'],
            datasets: [{
                label: 'Tempo de Resposta (ms)',
                data: [seq, idx, hash],
                backgroundColor: [
                    'rgba(239, 68, 68, 0.7)',  // Vermelho (Sequencial)
                    'rgba(59, 130, 246, 0.7)', // Azul (Indexado)
                    'rgba(16, 185, 129, 0.7)'  // Verde (Hashmap)
                ],
                borderColor: [
                    'rgba(239, 68, 68, 1)',
                    'rgba(59, 130, 246, 1)',
                    'rgba(16, 185, 129, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Milissegundos (ms)'
                    }
                }
            },
            plugins: {
                legend: {
                    display: false // Oculta a legenda superior pois as barras já têm nomes
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.raw + ' ms';
                        }
                    }
                }
            }
        }
    });
}

function renderTable(lista) {
    const container = document.querySelector("#results-container");
    
    if (!lista || lista.length === 0) {
        container.innerHTML = "<p style='text-align:center; padding:20px; color:#666;'>Nenhum resultado encontrado.</p>";
        return;
    }

    let html = `
    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; margin-top:10px; background:white; border-radius:8px; overflow:hidden; box-shadow:0 2px 5px rgba(0,0,0,0.05); font-size:14px;">
            <thead style="background:#f8fafc; color:#64748b;">
                <tr>
                    <th style="padding:12px; text-align:left; border-bottom:2px solid #e2e8f0;">Nome</th>
                    <th style="padding:12px; text-align:left; border-bottom:2px solid #e2e8f0;">Email</th>
                    <th style="padding:12px; text-align:left; border-bottom:2px solid #e2e8f0;">Idade</th>
                </tr>
            </thead>
            <tbody>
    `;

    // Limita a exibição a 10 resultados para não travar a tela se vierem muitos
    const limit = 10;
    const itemsToShow = lista.slice(0, limit);

    itemsToShow.forEach(pessoa => {
        html += `
            <tr style="border-bottom:1px solid #f1f5f9;">
                <td style="padding:10px; font-weight:600; color:#334155;">${pessoa.nome}</td>
                <td style="padding:10px; color:#64748b;">${pessoa.email}</td>
                <td style="padding:10px; color:#334155;">${pessoa.idade}</td>
            </tr>
        `;
    });

    html += `</tbody></table></div>`;
    
    if (lista.length > limit) {
        html += `<p style="text-align:center; font-size:12px; color:#999; margin-top:5px;">Exibindo 10 de ${lista.length} resultados</p>`;
    }

    container.innerHTML = html;
}