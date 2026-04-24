<?php
/**
 * API Admin - CRUD de Perguntas
 */

require_once __DIR__ . '/auth.php';

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Não autorizado']);
    exit;
}

setCorsHeaders();

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

try {
    $pdo = getConnection();

    switch ($action) {
        case 'listar':
            listarPerguntas($pdo);
            break;
        case 'obter':
            obterPergunta($pdo);
            break;
        case 'criar':
            criarPergunta($pdo);
            break;
        case 'editar':
            editarPergunta($pdo);
            break;
        case 'excluir':
            excluirPergunta($pdo);
            break;
        default:
            http_response_code(400);
            echo json_encode(['error' => 'Ação inválida']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erro interno do servidor']);
}

function listarPerguntas(PDO $pdo): void {
    $stmt = $pdo->query('SELECT p.id, p.texto, p.capitulo, p.created_at,
        (SELECT COUNT(*) FROM alternativas a WHERE a.pergunta_id = p.id) as total_alternativas
        FROM perguntas p ORDER BY p.id');
    $perguntas = $stmt->fetchAll();

    echo json_encode(['success' => true, 'perguntas' => $perguntas], JSON_UNESCAPED_UNICODE);
}

function obterPergunta(PDO $pdo): void {
    $id = (int) ($_GET['id'] ?? 0);
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode(['error' => 'ID inválido']);
        return;
    }

    $stmt = $pdo->prepare('SELECT * FROM perguntas WHERE id = ?');
    $stmt->execute([$id]);
    $pergunta = $stmt->fetch();

    if (!$pergunta) {
        http_response_code(404);
        echo json_encode(['error' => 'Pergunta não encontrada']);
        return;
    }

    $stmtAlt = $pdo->prepare('SELECT id, texto, correta FROM alternativas WHERE pergunta_id = ? ORDER BY id');
    $stmtAlt->execute([$id]);
    $alternativas = $stmtAlt->fetchAll();

    $pergunta['alternativas'] = $alternativas;
    echo json_encode(['success' => true, 'pergunta' => $pergunta], JSON_UNESCAPED_UNICODE);
}

function criarPergunta(PDO $pdo): void {
    $input = json_decode(file_get_contents('php://input'), true);

    if (empty($input['texto']) || empty($input['explicacao']) || empty($input['alternativas'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Preencha todos os campos obrigatórios']);
        return;
    }

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('INSERT INTO perguntas (texto, explicacao, capitulo) VALUES (?, ?, ?)');
        $stmt->execute([$input['texto'], $input['explicacao'], $input['capitulo'] ?? null]);
        $perguntaId = (int) $pdo->lastInsertId();

        foreach ($input['alternativas'] as $alt) {
            $stmtAlt = $pdo->prepare('INSERT INTO alternativas (pergunta_id, texto, correta) VALUES (?, ?, ?)');
            $stmtAlt->execute([$perguntaId, $alt['texto'], $alt['correta'] ? 1 : 0]);
        }

        $pdo->commit();
        echo json_encode(['success' => true, 'id' => $perguntaId, 'message' => 'Pergunta criada com sucesso!'], JSON_UNESCAPED_UNICODE);
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function editarPergunta(PDO $pdo): void {
    $input = json_decode(file_get_contents('php://input'), true);
    $id = (int) ($input['id'] ?? 0);

    if ($id <= 0 || empty($input['texto']) || empty($input['explicacao'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Dados inválidos']);
        return;
    }

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('UPDATE perguntas SET texto = ?, explicacao = ?, capitulo = ? WHERE id = ?');
        $stmt->execute([$input['texto'], $input['explicacao'], $input['capitulo'] ?? null, $id]);

        // Remover alternativas antigas e inserir novas
        $pdo->prepare('DELETE FROM alternativas WHERE pergunta_id = ?')->execute([$id]);

        foreach ($input['alternativas'] as $alt) {
            $stmtAlt = $pdo->prepare('INSERT INTO alternativas (pergunta_id, texto, correta) VALUES (?, ?, ?)');
            $stmtAlt->execute([$id, $alt['texto'], $alt['correta'] ? 1 : 0]);
        }

        $pdo->commit();
        echo json_encode(['success' => true, 'message' => 'Pergunta atualizada com sucesso!'], JSON_UNESCAPED_UNICODE);
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function excluirPergunta(PDO $pdo): void {
    $input = json_decode(file_get_contents('php://input'), true);
    $id = (int) ($input['id'] ?? 0);

    if ($id <= 0) {
        http_response_code(400);
        echo json_encode(['error' => 'ID inválido']);
        return;
    }

    $stmt = $pdo->prepare('DELETE FROM perguntas WHERE id = ?');
    $stmt->execute([$id]);

    echo json_encode(['success' => true, 'message' => 'Pergunta excluída com sucesso!'], JSON_UNESCAPED_UNICODE);
}
