<?php
/**
 * Autenticação do Painel Admin
 * Gerencia sessões e verificação de login
 */

session_start();

require_once __DIR__ . '/../../php/config.php';

/**
 * Verifica se o usuário está logado
 */
function isLoggedIn(): bool {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

/**
 * Redireciona para login se não autenticado
 */
function requireAuth(): void {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Retorna dados do admin logado
 */
function getAdminData(): ?array {
    if (!isLoggedIn()) return null;
    return [
        'id'    => $_SESSION['admin_id'],
        'nome'  => $_SESSION['admin_nome'],
        'email' => $_SESSION['admin_email'],
    ];
}

/**
 * Realiza o login
 */
function doLogin(string $email, string $senha): array {
    try {
        $pdo = getConnection();
        $stmt = $pdo->prepare('SELECT id, nome, email, senha FROM admin_users WHERE email = ?');
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if (!$admin) {
            return ['success' => false, 'message' => 'Email não encontrado.'];
        }

        if (!password_verify($senha, $admin['senha'])) {
            return ['success' => false, 'message' => 'Senha incorreta.'];
        }

        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_nome'] = $admin['nome'];
        $_SESSION['admin_email'] = $admin['email'];

        return ['success' => true];
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Erro no servidor. Tente novamente.'];
    }
}

/**
 * Realiza o logout
 */
function doLogout(): void {
    session_destroy();
    header('Location: login.php');
    exit;
}
