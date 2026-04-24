<?php
/**
 * API - Verificar resposta
 * POST: Recebe pergunta_id e alternativa_id, retorna se está correta
 */

require_once __DIR__ . '/config.php';
setCorsHeaders();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método não permitido']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['pergunta_id']) || !isset($input['alternativa_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Parâmetros pergunta_id e alternativa_id são obrigatórios']);
    exit;
}

$perguntaId = (int) $input['pergunta_id'];
$alternativaId = (int) $input['alternativa_id'];

try {
    $pdo = getConnection();

    // Verificar se a alternativa selecionada é correta
    $stmt = $pdo->prepare('SELECT correta FROM alternativas WHERE id = ? AND pergunta_id = ?');
    $stmt->execute([$alternativaId, $perguntaId]);
    $alternativa = $stmt->fetch();

    if (!$alternativa) {
        http_response_code(404);
        echo json_encode(['error' => 'Alternativa não encontrada']);
        exit;
    }

    // Buscar a alternativa correta
    $stmtCorreta = $pdo->prepare('SELECT id, texto FROM alternativas WHERE pergunta_id = ? AND correta = 1');
    $stmtCorreta->execute([$perguntaId]);
    $correta = $stmtCorreta->fetch();

    // Buscar explicação da pergunta
    $stmtExplicacao = $pdo->prepare('SELECT explicacao FROM perguntas WHERE id = ?');
    $stmtExplicacao->execute([$perguntaId]);
    $pergunta = $stmtExplicacao->fetch();

    $acertou = (bool) $alternativa['correta'];

    echo json_encode([
        'success'    => true,
        'correta'    => $acertou,
        'resposta_correta' => [
            'id'    => (int) $correta['id'],
            'texto' => $correta['texto'],
        ],
        'explicacao' => $pergunta['explicacao'],
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erro ao verificar resposta']);
}
