<?php
require_once 'config.php';

echo "<h1>Estrutura do Banco de Dados - bd_propasso</h1>";

try {
    $pdo = getConnection();
    
    // Listar todas as tabelas
    echo "<h2>Tabelas do Banco:</h2>";
    $sql = "SELECT table_name 
            FROM information_schema.tables 
            WHERE table_schema = 'public' 
            ORDER BY table_name";
    
    $stmt = $pdo->query($sql);
    $tabelas = $stmt->fetchAll();
    
    echo "<ul>";
    foreach ($tabelas as $tabela) {
        echo "<li><strong>" . $tabela['table_name'] . "</strong>";
        
        // Buscar colunas de cada tabela
        $sqlColunas = "SELECT column_name, data_type 
                       FROM information_schema.columns 
                       WHERE table_name = :table_name 
                       AND table_schema = 'public'
                       ORDER BY ordinal_position";
        
        $stmtColunas = $pdo->prepare($sqlColunas);
        $stmtColunas->execute(['table_name' => $tabela['table_name']]);
        $colunas = $stmtColunas->fetchAll();
        
        echo "<ul>";
        foreach ($colunas as $coluna) {
            echo "<li>{$coluna['column_name']} ({$coluna['data_type']})</li>";
        }
        echo "</ul>";
        echo "</li>";
    }
    echo "</ul>";
    
    // Buscar tabelas relacionadas a produtos e vendas
    echo "<h2>Buscando tabelas com 'produto' ou 'venda' no nome:</h2>";
    $sqlProdutos = "SELECT table_name 
                    FROM information_schema.tables 
                    WHERE table_schema = 'public' 
                    AND (table_name ILIKE '%produto%' OR table_name ILIKE '%venda%' OR table_name ILIKE '%item%')
                    ORDER BY table_name";
    
    $stmtProdutos = $pdo->query($sqlProdutos);
    $tabelasProdutos = $stmtProdutos->fetchAll();
    
    if (count($tabelasProdutos) > 0) {
        echo "<ul>";
        foreach ($tabelasProdutos as $tabela) {
            echo "<li><strong style='color: blue;'>" . $tabela['table_name'] . "</strong></li>";
        }
        echo "</ul>";
    } else {
        echo "<p>Nenhuma tabela encontrada com esses termos.</p>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Erro: " . $e->getMessage() . "</p>";
}
?>

<style>
    body { font-family: Arial, sans-serif; padding: 20px; }
    h1 { color: #2563eb; }
    h2 { color: #334155; margin-top: 30px; }
    ul { line-height: 1.8; }
    li { margin: 5px 0; }
</style>
