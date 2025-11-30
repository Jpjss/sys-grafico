<?php
// Configurações do Banco de Dados PostgreSQL
define('DB_HOST', 'banco.propasso.systec.ftp.sh');
define('DB_NAME', 'bd_propasso');
define('DB_USER', 'admin');
define('DB_PASS', 'systec2011.');
define('DB_PORT', '5432');

// Configuração de CORS (se necessário)
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json; charset=utf-8');

// Conexão com o banco de dados PostgreSQL
function getConnection() {
    try {
        $dsn = "pgsql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";sslmode=require";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_TIMEOUT            => 30,
        ];
        
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => 'Erro de conexão com o banco de dados',
            'message' => $e->getMessage()
        ]);
        exit;
    }
}
?>
