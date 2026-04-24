<?php
require_once __DIR__ . '/php/auth.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if (empty($email) || empty($senha)) {
        $erro = 'Preencha todos os campos.';
    } else {
        $result = doLogin($email, $senha);
        if ($result['success']) {
            header('Location: index.php');
            exit;
        }
        $erro = $result['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Simulado Aqui Dentro</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <span class="brain-icon">&#129504;</span>
                <h1>Painel Admin</h1>
                <p>Simulado - Aqui Dentro</p>
            </div>

            <?php if ($erro): ?>
                <div class="alert-error show"><?= htmlspecialchars($erro) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-input"
                           placeholder="seu@email.com" required
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" class="form-input"
                           placeholder="Digite sua senha" required>
                </div>
                <button type="submit" class="btn-login">Entrar</button>
            </form>

            <p style="text-align: center; margin-top: 1.5rem; font-size: 0.75rem; color: var(--admin-text-muted);">
                <a href="../index.html" style="color: var(--admin-primary-light); text-decoration: none;">
                    &larr; Voltar ao Simulado
                </a>
            </p>
        </div>
    </div>
</body>
</html>
