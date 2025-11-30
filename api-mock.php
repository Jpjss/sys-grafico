<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json; charset=utf-8');

// Recebe os parâmetros da requisição
$limite = isset($_GET['limite']) ? (int)$_GET['limite'] : 10;
$ordem = isset($_GET['ordem']) ? $_GET['ordem'] : 'desc';

// Validação
$limite = max(1, min($limite, 50));

// Dados mockados (simulação)
$produtos = [
    ['produto' => 'Notebook Dell', 'total_vendas' => 15420.50],
    ['produto' => 'Mouse Logitech', 'total_vendas' => 8750.30],
    ['produto' => 'Teclado Mecânico', 'total_vendas' => 12350.00],
    ['produto' => 'Monitor LG 27"', 'total_vendas' => 9800.75],
    ['produto' => 'Webcam HD', 'total_vendas' => 5600.20],
    ['produto' => 'Headset Gamer', 'total_vendas' => 11200.00],
    ['produto' => 'SSD 1TB', 'total_vendas' => 13450.80],
    ['produto' => 'Memória RAM 16GB', 'total_vendas' => 7890.40],
    ['produto' => 'Placa de Vídeo RTX', 'total_vendas' => 18900.00],
    ['produto' => 'Processador Intel i7', 'total_vendas' => 16700.50],
    ['produto' => 'Gabinete RGB', 'total_vendas' => 4200.00],
    ['produto' => 'Fonte 650W', 'total_vendas' => 6300.25],
    ['produto' => 'Mousepad XL', 'total_vendas' => 2150.00],
    ['produto' => 'Cadeira Gamer', 'total_vendas' => 14800.00],
    ['produto' => 'Mesa Gamer', 'total_vendas' => 10500.00],
];

// Adiciona variação aleatória aos valores para simular tempo real
foreach ($produtos as &$produto) {
    $variacao = rand(-500, 500);
    $produto['total_vendas'] = max(0, $produto['total_vendas'] + $variacao);
}

// Ordenação
usort($produtos, function($a, $b) use ($ordem) {
    if ($ordem === 'asc') {
        return $a['total_vendas'] <=> $b['total_vendas'];
    }
    return $b['total_vendas'] <=> $a['total_vendas'];
});

// Limita os resultados
$resultados = array_slice($produtos, 0, $limite);

// Prepara os dados para o gráfico
$labels = [];
$valores = [];
$cores = [];

// Paleta de cores
$paletaCores = [
    'rgba(59, 130, 246, 0.8)',   // Azul
    'rgba(16, 185, 129, 0.8)',   // Verde
    'rgba(249, 115, 22, 0.8)',   // Laranja
    'rgba(139, 92, 246, 0.8)',   // Roxo
    'rgba(236, 72, 153, 0.8)',   // Rosa
    'rgba(234, 179, 8, 0.8)',    // Amarelo
    'rgba(239, 68, 68, 0.8)',    // Vermelho
    'rgba(6, 182, 212, 0.8)',    // Ciano
    'rgba(168, 85, 247, 0.8)',   // Violeta
    'rgba(34, 197, 94, 0.8)',    // Verde Claro
];

foreach ($resultados as $index => $row) {
    $labels[] = $row['produto'];
    $valores[] = (float)$row['total_vendas'];
    $cores[] = $paletaCores[$index % count($paletaCores)];
}

// Resposta JSON
$response = [
    'success' => true,
    'timestamp' => date('Y-m-d H:i:s'),
    'total_registros' => count($resultados),
    'dados' => [
        'labels' => $labels,
        'valores' => $valores,
        'cores' => $cores
    ]
];

echo json_encode($response, JSON_UNESCAPED_UNICODE);
?>
