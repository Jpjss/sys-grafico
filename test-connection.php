<?php
echo "<h1>Teste de Conexão PostgreSQL</h1>";

$configs = [
    [
        'host' => 'banco.propasso.systec.ftp.sh',
        'port' => '5432',
        'dbname' => 'bd_propasso',
        'user' => 'admin',
        'pass' => 'systec2011.'
    ]
];

foreach ($configs as $index => $config) {
    echo "<h3>Tentativa " . ($index + 1) . ":</h3>";
    echo "<pre>";
    echo "Host: {$config['host']}\n";
    echo "Port: {$config['port']}\n";
    echo "Database: {$config['dbname']}\n";
    echo "User: {$config['user']}\n";
    echo "Pass: " . str_repeat('*', strlen($config['pass'])) . "\n";
    echo "</pre>";
    
    // Teste 1: Com SSL
    try {
        $dsn = "pgsql:host={$config['host']};port={$config['port']};dbname={$config['dbname']};sslmode=require";
        $pdo = new PDO($dsn, $config['user'], $config['pass']);
        echo "<p style='color: green;'>✅ <strong>CONEXÃO SUCESSO (com SSL)!</strong></p>";
        
        // Teste uma query simples
        $stmt = $pdo->query("SELECT version()");
        $version = $stmt->fetch();
        echo "<p>Versão PostgreSQL: {$version['version']}</p>";
        
        $pdo = null;
        break;
    } catch (PDOException $e) {
        echo "<p style='color: orange;'>⚠️ Falha com SSL: " . $e->getMessage() . "</p>";
    }
    
    // Teste 2: Sem SSL
    try {
        $dsn = "pgsql:host={$config['host']};port={$config['port']};dbname={$config['dbname']}";
        $pdo = new PDO($dsn, $config['user'], $config['pass']);
        echo "<p style='color: green;'>✅ <strong>CONEXÃO SUCESSO (sem SSL)!</strong></p>";
        
        // Teste uma query simples
        $stmt = $pdo->query("SELECT version()");
        $version = $stmt->fetch();
        echo "<p>Versão PostgreSQL: {$version['version']}</p>";
        
        $pdo = null;
        break;
    } catch (PDOException $e) {
        echo "<p style='color: red;'>❌ Falha sem SSL: " . $e->getMessage() . "</p>";
    }
    
    echo "<hr>";
}

echo "<h3>Verificações Adicionais:</h3>";
echo "<ul>";
echo "<li>Extensão PDO PostgreSQL instalada: " . (extension_loaded('pdo_pgsql') ? '✅ Sim' : '❌ Não') . "</li>";
echo "<li>Extensão PostgreSQL instalada: " . (extension_loaded('pgsql') ? '✅ Sim' : '❌ Não') . "</li>";
echo "</ul>";

echo "<h3>Possíveis Soluções:</h3>";
echo "<ol>";
echo "<li>Verifique se as credenciais (usuário/senha) estão corretas</li>";
echo "<li>Confirme se o banco de dados 'bd_propasso' existe</li>";
echo "<li>Verifique se o usuário 'admin' tem permissão para acessar o banco</li>";
echo "<li>Confirme se o firewall permite conexões na porta 5432</li>";
echo "<li>Verifique se o servidor PostgreSQL aceita conexões remotas</li>";
echo "</ol>";
?>

<style>
    body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
    h1 { color: #2563eb; }
    h3 { color: #334155; margin-top: 20px; }
    pre { background: #1e293b; color: #e2e8f0; padding: 15px; border-radius: 8px; }
    p { margin: 10px 0; }
    hr { margin: 30px 0; border: none; border-top: 2px solid #e2e8f0; }
</style>
