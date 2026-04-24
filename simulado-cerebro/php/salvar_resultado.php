<?php
/**
 * API - Salvar resultado do simulado
 * POST: Recebe dados do resultado e salva no banco
 */

require_once __DIR__ . '/config.php';
setCorsHeaders();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método não permitido']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['total_perguntas']) || !isset($input['acertos'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Parâmetros total_perguntas e acertos são obrigatórios']);
    exit;
}

$nome = $input['nome'] ?? 'Anônimo';
$totalPerguntas = (int) $input['total_perguntas'];
$acertos = (int) $input['acertos'];
$porcentagem = $totalPerguntas > 0 ? round(($acertos / $totalPerguntas) * 100, 2) : 0;
$tempoSegundos = isset($input['tempo_segundos']) ? (int) $input['tempo_segundos'] : null;

try {
    $pdo = getConnection();

    $stmt = $pdo->prepare(
        'INSERT INTO resultados (nome_usuario, total_perguntas, acertos, porcentagem, tempo_segundos)
         VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute([$nome, $totalPerguntas, $acertos, $porcentagem, $tempoSegundos]);

    echo json_encode([
        'success'      => true,
        'resultado_id' => (int) $pdo->lastInsertId(),
        'porcentagem'  => $porcentagem,
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erro ao salvar resultado']);
}
