// Variáveis globais
let chart = null;
let isAutoUpdate = true;
let updateInterval = null;
let currentData = null;

// Elementos DOM
const limiteSelect = document.getElementById('limite');
const intervaloSelect = document.getElementById('intervalo');
const ordemSelect = document.getElementById('ordem');
const btnAtualizar = document.getElementById('btnAtualizar');
const btnToggleAuto = document.getElementById('btnToggleAuto');
const loadingDiv = document.getElementById('loading');
const canvas = document.getElementById('salesChart');
const lastUpdateSpan = document.getElementById('lastUpdate');
const totalProdutosSpan = document.getElementById('totalProdutos');
const statusAtualizacaoP = document.getElementById('statusAtualizacao');
const proximaAtualizacaoP = document.getElementById('proximaAtualizacao');
const totalVendasP = document.getElementById('totalVendas');

// Inicialização
document.addEventListener('DOMContentLoaded', () => {
    // Event Listeners
    limiteSelect.addEventListener('change', () => fetchData());
    ordemSelect.addEventListener('change', () => fetchData());
    intervaloSelect.addEventListener('change', () => {
        updateProximaAtualizacao();
        if (isAutoUpdate) {
            restartAutoUpdate();
        }
    });
    btnAtualizar.addEventListener('click', () => fetchData());
    btnToggleAuto.addEventListener('click', toggleAutoUpdate);

    // Buscar dados iniciais
    fetchData();
    
    // Iniciar atualização automática
    startAutoUpdate();
});

// Função para buscar dados via AJAX
async function fetchData() {
    try {
        showLoading(true);
        
        const limite = limiteSelect.value;
        const ordem = ordemSelect.value;
        
        // Use 'api-mock.php' para testar com dados simulados
        // Depois troque para 'api.php' quando configurar o banco
        const response = await fetch(`api-mock.php?limite=${limite}&ordem=${ordem}`);
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        
        if (data.success) {
            currentData = data;
            updateChart(data);
            updateInfo(data);
            updateLastUpdate();
        } else {
            console.error('Erro nos dados:', data.error);
            alert('Erro ao carregar dados: ' + (data.error || 'Erro desconhecido'));
        }
        
    } catch (error) {
        console.error('Erro ao buscar dados:', error);
        alert('Erro ao conectar com o servidor. Verifique se o PHP está rodando.');
    } finally {
        showLoading(false);
    }
}

// Criar ou atualizar o gráfico
function updateChart(data) {
    const ctx = canvas.getContext('2d');
    
    // Destruir gráfico anterior
    if (chart) {
        chart.destroy();
    }
    
    // Calcular altura dinâmica
    const altura = Math.max(400, data.dados.labels.length * 60);
    canvas.parentElement.style.height = altura + 'px';
    
    // Criar novo gráfico
    chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: data.dados.labels,
            datasets: [{
                label: 'Vendas (R$)',
                data: data.dados.valores,
                backgroundColor: data.dados.cores,
                borderColor: data.dados.cores.map(cor => cor.replace('0.8', '1')),
                borderWidth: 2,
                borderRadius: 8,
                barThickness: 40
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            animation: {
                duration: 1000,
                easing: 'easeInOutQuart'
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.9)',
                    padding: 12,
                    titleFont: { size: 14, weight: 'bold' },
                    bodyFont: { size: 13 },
                    callbacks: {
                        label: (context) => {
                            const valor = context.parsed.x;
                            return `R$ ${valor.toLocaleString('pt-BR', { 
                                minimumFractionDigits: 2, 
                                maximumFractionDigits: 2 
                            })}`;
                        }
                    }
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    },
                    ticks: {
                        callback: (value) => {
                            return `R$ ${Number(value).toLocaleString('pt-BR')}`;
                        },
                        font: { size: 11 }
                    }
                },
                y: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: { size: 12, weight: '500' }
                    }
                }
            }
        }
    });
}

// Atualizar informações do dashboard
function updateInfo(data) {
    // Total de produtos
    totalProdutosSpan.textContent = `${data.total_registros} produtos`;
    
    // Total de vendas
    const totalVendas = data.dados.valores.reduce((a, b) => a + b, 0);
    totalVendasP.textContent = `R$ ${totalVendas.toLocaleString('pt-BR', { 
        minimumFractionDigits: 2, 
        maximumFractionDigits: 2 
    })}`;
}

// Atualizar horário da última atualização
function updateLastUpdate() {
    const now = new Date();
    const timeString = now.toLocaleTimeString('pt-BR', { 
        hour: '2-digit', 
        minute: '2-digit', 
        second: '2-digit' 
    });
    lastUpdateSpan.textContent = timeString;
}

// Mostrar/ocultar loading
function showLoading(show) {
    if (show) {
        loadingDiv.classList.remove('hidden');
    } else {
        loadingDiv.classList.add('hidden');
    }
}

// Iniciar atualização automática
function startAutoUpdate() {
    const intervalo = parseInt(intervaloSelect.value);
    
    if (updateInterval) {
        clearInterval(updateInterval);
    }
    
    updateInterval = setInterval(() => {
        if (isAutoUpdate) {
            fetchData();
        }
    }, intervalo);
    
    updateProximaAtualizacao();
}

// Reiniciar atualização automática (quando muda o intervalo)
function restartAutoUpdate() {
    if (isAutoUpdate) {
        startAutoUpdate();
    }
}

// Alternar atualização automática
function toggleAutoUpdate() {
    isAutoUpdate = !isAutoUpdate;
    
    if (isAutoUpdate) {
        btnToggleAuto.textContent = 'Pausar';
        btnToggleAuto.classList.add('btn-primary');
        btnToggleAuto.classList.remove('btn-outline');
        statusAtualizacaoP.textContent = 'Ativa';
        startAutoUpdate();
    } else {
        btnToggleAuto.textContent = 'Iniciar';
        btnToggleAuto.classList.remove('btn-primary');
        btnToggleAuto.classList.add('btn-outline');
        statusAtualizacaoP.textContent = 'Pausada';
        if (updateInterval) {
            clearInterval(updateInterval);
        }
    }
    
    updateProximaAtualizacao();
}

// Atualizar texto "Próxima Atualização"
function updateProximaAtualizacao() {
    const intervalo = parseInt(intervaloSelect.value);
    proximaAtualizacaoP.textContent = `${intervalo / 1000}s`;
}
