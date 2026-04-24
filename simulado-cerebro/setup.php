<?php
/**
 * Script de configuração do banco de dados
 * Execute este arquivo uma vez para criar o banco e popular com dados iniciais
 *
 * Uso: php setup.php
 * Ou acesse via navegador: http://localhost:8000/setup.php
 */

echo "<pre>\n";
echo "============================================\n";
echo "  Configuração - Simulado Aqui Dentro\n";
echo "============================================\n\n";

$host = 'localhost';
$user = 'simulado_user';
$pass = 'simulado_pass_2024';

// Primeiro tentar conectar como root para criar o banco e o usuário
try {
    echo "[1/4] Conectando ao MySQL...\n";
    $rootPdo = new PDO("mysql:host=$host", 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    echo "  -> Conectado com sucesso!\n\n";

    echo "[2/4] Criando banco de dados e usuário...\n";

    // Executar schema
    $schema = file_get_contents(__DIR__ . '/sql/schema.sql');
    $statements = array_filter(array_map('trim', explode(';', $schema)));
    foreach ($statements as $stmt) {
        if (!empty($stmt) && !str_starts_with($stmt, '--')) {
            $rootPdo->exec($stmt);
        }
    }
    echo "  -> Banco de dados e tabelas criados!\n";

    // Criar usuário
    try {
        $rootPdo->exec("CREATE USER IF NOT EXISTS '$user'@'localhost' IDENTIFIED BY '$pass'");
        $rootPdo->exec("GRANT ALL PRIVILEGES ON simulado_cerebro.* TO '$user'@'localhost'");
        $rootPdo->exec("FLUSH PRIVILEGES");
        echo "  -> Usuário do banco criado!\n\n";
    } catch (Exception $e) {
        echo "  -> Usuário já existe ou erro ao criar (continuando...)\n\n";
    }

    echo "[3/4] Populando dados iniciais...\n";

    // Executar seed
    $seed = file_get_contents(__DIR__ . '/sql/seed.sql');
    $statements = array_filter(array_map('trim', explode(';', $seed)));
    foreach ($statements as $stmt) {
        if (!empty($stmt) && !str_starts_with($stmt, '--')) {
            $rootPdo->exec($stmt);
        }
    }
    echo "  -> 15 perguntas inseridas!\n";
    echo "  -> Admin padrão criado!\n\n";

    echo "[4/4] Verificando instalação...\n";
    $pdo = new PDO("mysql:host=$host;dbname=simulado_cerebro;charset=utf8mb4", $user, $pass);
    $count = $pdo->query('SELECT COUNT(*) FROM perguntas')->fetchColumn();
    $adminCount = $pdo->query('SELECT COUNT(*) FROM admin_users')->fetchColumn();
    echo "  -> Perguntas no banco: $count\n";
    echo "  -> Administradores: $adminCount\n\n";

    echo "============================================\n";
    echo "  INSTALAÇÃO CONCLUÍDA COM SUCESSO!\n";
    echo "============================================\n\n";
    echo "Acesse o simulado: http://localhost:8000/\n";
    echo "Painel admin:      http://localhost:8000/admin/login.php\n\n";
    echo "Login admin padrão:\n";
    echo "  Email: admin@simulado.com\n";
    echo "  Senha: admin123\n\n";
    echo "IMPORTANTE: Altere a senha padrão após o primeiro login!\n";

} catch (PDOException $e) {
    echo "ERRO: " . $e->getMessage() . "\n\n";
    echo "Verifique se o MySQL está rodando e se as credenciais estão corretas.\n";
    echo "Tente: sudo service mysql start\n";
}

echo "</pre>\n";
