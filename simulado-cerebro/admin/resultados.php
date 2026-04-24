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
    <title>Resultados - Admin Simulado</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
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
                    <a href="index.php">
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
                    <a href="resultados.php" class="active">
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
                <button class="btn-logout" onclick="location.href='logout.php'">&#128682; Sair</button>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <h1>Resultados</h1>
                <p>Histórico de todos os simulados realizados</p>
            </div>

            <!-- Stats rápidas -->
            <div class="stats-grid" id="result-stats">
                <div class="stat-card">
                    <div class="stat-icon">&#128203;</div>
                    <div class="stat-value" id="r-total">-</div>
                    <div class="stat-label">Total</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">&#127919;</div>
                    <div class="stat-value" id="r-media">-</div>
                    <div class="stat-label">Média</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">&#128077;</div>
                    <div class="stat-value" id="r-aprovados">-</div>
                    <div class="stat-label">Aprovados (&#8805;60%)</div>
                </div>
            </div>

            <!-- Tabela de resultados -->
            <div class="admin-card">
                <div class="card-header">
                    <h3>&#128200; Todos os Resultados</h3>
                </div>
                <div id="resultados-container">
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

        async function carregarResultados() {
            try {
                const [resResult, resEstat] = await Promise.all([
                    fetch('php/api_resultados.php?action=listar'),
                    fetch('php/api_resultados.php?action=estatisticas'),
                ]);

                const dataResult = await resResult.json();
                const dataEstat = await resEstat.json();

                // Stats
                if (dataEstat.success) {
                    const e = dataEstat.estatisticas;
                    document.getElementById('r-total').textContent = e.total_simulados;
                    document.getElementById('r-media').textContent = e.media_acertos + '%';
                }

                // Tabela
                const container = document.getElementById('resultados-container');
                if (dataResult.success && dataResult.resultados.length > 0) {
                    let aprovados = 0;
                    let html = '<table class="admin-table"><thead><tr>';
                    html += '<th>ID</th><th>Usuário</th><th>Acertos</th><th>Porcentagem</th><th>Tempo</th><th class="hide-mobile">Data</th><th>Ação</th>';
                    html += '</tr></thead><tbody>';

                    dataResult.resultados.forEach(r => {
                        const pct = parseFloat(r.porcentagem);
                        if (pct >= 60) aprovados++;
                        const badgeClass = pct >= 70 ? 'high' : pct >= 40 ? 'mid' : 'low';
                        const mins = Math.floor((r.tempo_segundos || 0) / 60).toString().padStart(2, '0');
                        const secs = ((r.tempo_segundos || 0) % 60).toString().padStart(2, '0');
                        const data = new Date(r.created_at).toLocaleDateString('pt-BR');
                        const hora = new Date(r.created_at).toLocaleTimeString('pt-BR', { hour: '2-digit', minute: '2-digit' });

                        html += `<tr>
                            <td>#${r.id}</td>
                            <td>${r.nome_usuario}</td>
                            <td>${r.acertos}/${r.total_perguntas}</td>
                            <td><span class="badge-score ${badgeClass}">${pct}%</span></td>
                            <td>${mins}:${secs}</td>
                            <td class="hide-mobile">${data} ${hora}</td>
                            <td>
                                <button class="btn-admin btn-admin-delete" onclick="excluirResultado(${r.id})">&#128465;</button>
                            </td>
                        </tr>`;
                    });

                    html += '</tbody></table>';
                    container.innerHTML = html;

                    document.getElementById('r-aprovados').textContent = aprovados;
                } else {
                    container.innerHTML = '<div class="empty-state"><div class="empty-icon">&#127942;</div><p>Nenhum resultado encontrado.</p></div>';
                    document.getElementById('r-aprovados').textContent = '0';
                }
            } catch (error) {
                console.error('Erro:', error);
            }
        }

        async function excluirResultado(id) {
            if (!confirm('Excluir este resultado?')) return;
            try {
                const res = await fetch('php/api_resultados.php?action=excluir', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id }),
                });
                const data = await res.json();
                if (data.success) carregarResultados();
            } catch (error) {
                console.error('Erro:', error);
            }
        }

        carregarResultados();
    </script>
</body>
</html>
