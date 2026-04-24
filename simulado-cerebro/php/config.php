<?php
/**
 * Configuração de conexão com o banco de dados
 * Simulado Educacional - Aqui Dentro
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'simulado_cerebro');
define('DB_USER', 'simulado_user');
define('DB_PASS', 'simulado_pass_2024');
define('DB_CHARSET', 'utf8mb4');

/**
 * Cria e retorna uma conexão PDO com o banco de dados
 */
function getConnection(): PDO {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        return new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Erro na conexão com o banco de dados']);
        exit;
    }
}

// Headers CORS para API
function setCorsHeaders(): void {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');

    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit;
    }
}
