<?php
require_once 'config.php';

// Recebe os parâmetros da requisição
$limite = isset($_GET['limite']) ? (int)$_GET['limite'] : 10;
$ordem = isset($_GET['ordem']) ? $_GET['ordem'] : 'desc';

// Validação
$limite = max(1, min($limite, 50)); // Entre 1 e 50
$ordem = ($ordem === 'asc') ? 'ASC' : 'DESC';

try {
    $pdo = getConnection();
    
    // Query para buscar os dados de vendas
    // AJUSTE A QUERY CONFORME SUA TABELA
    $sql = "SELECT 
                produto,
                SUM(valor_venda) as total_vendas
            FROM vendas
            GROUP BY produto
            ORDER BY total_vendas $ordem
            LIMIT :limite";
    
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
    $stmt->execute();
    
    $resultados = $stmt->fetchAll();
    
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
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Erro ao buscar dados',
        'message' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>
