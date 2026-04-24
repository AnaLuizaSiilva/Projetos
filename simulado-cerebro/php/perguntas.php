<?php
/**
 * API - Listar perguntas do simulado
 * GET: Retorna todas as perguntas com suas alternativas
 */

require_once __DIR__ . '/config.php';
setCorsHeaders();

try {
    $pdo = getConnection();

    // Buscar todas as perguntas
    $stmt = $pdo->query('SELECT id, texto, explicacao, capitulo FROM perguntas ORDER BY id');
    $perguntas = $stmt->fetchAll();

    // Para cada pergunta, buscar suas alternativas
    $stmtAlt = $pdo->prepare('SELECT id, texto, correta FROM alternativas WHERE pergunta_id = ? ORDER BY id');

    $resultado = [];
    foreach ($perguntas as $pergunta) {
        $stmtAlt->execute([$pergunta['id']]);
        $alternativas = $stmtAlt->fetchAll();

        $resultado[] = [
            'id'           => (int) $pergunta['id'],
            'texto'        => $pergunta['texto'],
            'explicacao'   => $pergunta['explicacao'],
            'capitulo'     => $pergunta['capitulo'],
            'alternativas' => array_map(function ($alt) {
                return [
                    'id'      => (int) $alt['id'],
                    'texto'   => $alt['texto'],
                    'correta' => (bool) $alt['correta'],
                ];
            }, $alternativas),
        ];
    }

    echo json_encode([
        'success'   => true,
        'total'     => count($resultado),
        'perguntas' => $resultado,
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erro ao buscar perguntas']);
}
