<?php
/**
 * API Admin - Resultados e Estatísticas
 */

require_once __DIR__ . '/auth.php';

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Não autorizado']);
    exit;
}

setCorsHeaders();

$action = $_GET['action'] ?? '';

try {
    $pdo = getConnection();

    switch ($action) {
        case 'listar':
            listarResultados($pdo);
            break;
        case 'estatisticas':
            obterEstatisticas($pdo);
            break;
        case 'excluir':
            excluirResultado($pdo);
            break;
        default:
            http_response_code(400);
            echo json_encode(['error' => 'Ação inválida']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erro interno do servidor']);
}

function listarResultados(PDO $pdo): void {
    $stmt = $pdo->query('SELECT * FROM resultados ORDER BY created_at DESC LIMIT 100');
    $resultados = $stmt->fetchAll();

    echo json_encode(['success' => true, 'resultados' => $resultados], JSON_UNESCAPED_UNICODE);
}

function obterEstatisticas(PDO $pdo): void {
    // Total de simulados realizados
    $totalSimulados = $pdo->query('SELECT COUNT(*) as total FROM resultados')->fetch()['total'];

    // Média de acertos
    $mediaAcertos = $pdo->query('SELECT COALESCE(AVG(porcentagem), 0) as media FROM resultados')->fetch()['media'];

    // Total de perguntas
    $totalPerguntas = $pdo->query('SELECT COUNT(*) as total FROM perguntas')->fetch()['total'];

    // Melhor resultado
    $melhorResultado = $pdo->query('SELECT nome_usuario, porcentagem FROM resultados ORDER BY porcentagem DESC LIMIT 1')->fetch();

    // Últimos 7 dias
    $ultimosDias = $pdo->query("SELECT DATE(created_at) as dia, COUNT(*) as total, AVG(porcentagem) as media
        FROM resultados
        WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
        GROUP BY DATE(created_at)
        ORDER BY dia")->fetchAll();

    echo json_encode([
        'success' => true,
        'estatisticas' => [
            'total_simulados'  => (int) $totalSimulados,
            'media_acertos'    => round((float) $mediaAcertos, 1),
            'total_perguntas'  => (int) $totalPerguntas,
            'melhor_resultado' => $melhorResultado ?: null,
            'ultimos_dias'     => $ultimosDias,
        ],
    ], JSON_UNESCAPED_UNICODE);
}

function excluirResultado(PDO $pdo): void {
    $input = json_decode(file_get_contents('php://input'), true);
    $id = (int) ($input['id'] ?? 0);

    if ($id <= 0) {
        http_response_code(400);
        echo json_encode(['error' => 'ID inválido']);
        return;
    }

    $stmt = $pdo->prepare('DELETE FROM resultados WHERE id = ?');
    $stmt->execute([$id]);

    echo json_encode(['success' => true, 'message' => 'Resultado excluído!'], JSON_UNESCAPED_UNICODE);
}
