<?php
require_once __DIR__ . '/php/auth.php';
requireAuth();
$admin = getAdminData();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin Simulado</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    <!-- Mobile sidebar toggle -->
    <button class="sidebar-toggle" onclick="toggleSidebar()">&#9776;</button>

    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <span class="brain-icon">&#129504;</span>
                <h2>Aqui Dentro</h2>
                <small>Painel Administrativo</small>
            </div>

            <ul class="sidebar-nav">
                <li>
                    <a href="index.php" class="active">
                        <span class="nav-icon">&#128202;</span>
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="perguntas.php">
                        <span class="nav-icon">&#128221;</span>
                        Perguntas
                    </a>
                </li>
                <li>
                    <a href="resultados.php">
                        <span class="nav-icon">&#127942;</span>
                        Resultados
                    </a>
                </li>
                <li>
                    <a href="../index.html" target="_blank">
                        <span class="nav-icon">&#127760;</span>
                        Ver Simulado
                    </a>
                </li>
            </ul>

            <div class="sidebar-footer">
                <div class="admin-info">
                    <div class="admin-avatar"><?= strtoupper(substr($admin['nome'], 0, 1)) ?></div>
                    <div>
                        <div class="admin-name"><?= htmlspecialchars($admin['nome']) ?></div>
                        <div class="admin-email"><?= htmlspecialchars($admin['email']) ?></div>
                    </div>
                </div>
                <button class="btn-logout" onclick="location.href='logout.php'">
                    &#128682; Sair
                </button>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <h1>Dashboard</h1>
                <p>Visão geral do simulado educacional</p>
            </div>

            <!-- Stats -->
            <div class="stats-grid" id="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">&#128218;</div>
                    <div class="stat-value" id="stat-perguntas">-</div>
                    <div class="stat-label">Perguntas</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">&#128203;</div>
                    <div class="stat-value" id="stat-simulados">-</div>
                    <div class="stat-label">Simulados Realizados</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">&#127919;</div>
                    <div class="stat-value" id="stat-media">-</div>
                    <div class="stat-label">Média de Acertos</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">&#127942;</div>
                    <div class="stat-value" id="stat-melhor">-</div>
                    <div class="stat-label">Melhor Resultado</div>
                </div>
            </div>

            <!-- Últimos resultados -->
            <div class="admin-card">
                <div class="card-header">
                    <h3>&#128200; Últimos Resultados</h3>
                    <a href="resultados.php" class="btn-admin btn-admin-primary" style="text-decoration:none;">Ver todos</a>
                </div>
                <div id="ultimos-resultados">
                    <div class="empty-state">
                        <div class="empty-icon">&#128203;</div>
                        <p>Carregando resultados...</p>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
        }

        async function carregarDashboard() {
            try {
                // Carregar estatísticas
                const resEstat = await fetch('php/api_resultados.php?action=estatisticas');
                const dataEstat = await resEstat.json();

                if (dataEstat.success) {
                    const e = dataEstat.estatisticas;
                    document.getElementById('stat-perguntas').textContent = e.total_perguntas;
                    document.getElementById('stat-simulados').textContent = e.total_simulados;
                    document.getElementById('stat-media').textContent = e.media_acertos + '%';
                    document.getElementById('stat-melhor').textContent = e.melhor_resultado
                        ? e.melhor_resultado.porcentagem + '%'
                        : '-';
                }

                // Carregar últimos resultados
                const resResult = await fetch('php/api_resultados.php?action=listar');
                const dataResult = await resResult.json();

                const container = document.getElementById('ultimos-resultados');
                if (dataResult.success && dataResult.resultados.length > 0) {
                    const ultimos = dataResult.resultados.slice(0, 5);
                    let html = '<table class="admin-table"><thead><tr>';
                    html += '<th>Usuário</th><th>Acertos</th><th>Porcentagem</th><th>Tempo</th><th class="hide-mobile">Data</th>';
                    html += '</tr></thead><tbody>';

                    ultimos.forEach(r => {
                        const pct = parseFloat(r.porcentagem);
                        const badgeClass = pct >= 70 ? 'high' : pct >= 40 ? 'mid' : 'low';
                        const mins = Math.floor((r.tempo_segundos || 0) / 60).toString().padStart(2, '0');
                        const secs = ((r.tempo_segundos || 0) % 60).toString().padStart(2, '0');
                        const data = new Date(r.created_at).toLocaleDateString('pt-BR');

                        html += `<tr>
                            <td>${r.nome_usuario}</td>
                            <td>${r.acertos}/${r.total_perguntas}</td>
                            <td><span class="badge-score ${badgeClass}">${pct}%</span></td>
                            <td>${mins}:${secs}</td>
                            <td class="hide-mobile">${data}</td>
                        </tr>`;
                    });

                    html += '</tbody></table>';
                    container.innerHTML = html;
                } else {
                    container.innerHTML = '<div class="empty-state"><div class="empty-icon">&#128203;</div><p>Nenhum resultado encontrado ainda.</p></div>';
                }
            } catch (error) {
                console.error('Erro ao carregar dashboard:', error);
            }
        }

        carregarDashboard();
    </script>
</body>
</html>
