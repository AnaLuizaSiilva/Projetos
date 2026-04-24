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
    <title>Perguntas - Admin Simulado</title>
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
                    <a href="perguntas.php" class="active">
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
                <button class="btn-logout" onclick="location.href='logout.php'">&#128682; Sair</button>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
                <div>
                    <h1>Perguntas</h1>
                    <p>Gerencie as perguntas do simulado</p>
                </div>
                <button class="btn-admin btn-admin-primary" onclick="abrirModalCriar()">
                    &#10010; Nova Pergunta
                </button>
            </div>

            <!-- Alert -->
            <div id="alert-msg" class="alert-success"></div>

            <!-- Tabela de perguntas -->
            <div class="admin-card">
                <div id="perguntas-container">
                    <div class="empty-state">
                        <div class="empty-icon">&#128221;</div>
                        <p>Carregando perguntas...</p>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal Criar/Editar Pergunta -->
    <div class="modal-overlay" id="modal-pergunta">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modal-titulo">Nova Pergunta</h3>
                <button class="modal-close" onclick="fecharModal()">&times;</button>
            </div>

            <form class="modal-form" id="form-pergunta" onsubmit="salvarPergunta(event)">
                <input type="hidden" id="pergunta-id" value="">

                <div class="form-group">
                    <label for="pergunta-texto">Texto da Pergunta *</label>
                    <textarea id="pergunta-texto" class="form-input" rows="3"
                              placeholder="Digite a pergunta..." required></textarea>
                </div>

                <div class="form-group">
                    <label for="pergunta-explicacao">Explicação (exibida ao errar) *</label>
                    <textarea id="pergunta-explicacao" class="form-input" rows="3"
                              placeholder="Explicação detalhada da resposta correta..." required></textarea>
                </div>

                <div class="form-group">
                    <label for="pergunta-capitulo">Capítulo / Tema</label>
                    <input type="text" id="pergunta-capitulo" class="form-input"
                           placeholder="Ex: Neurônios e Comunicação">
                </div>

                <div class="form-group">
                    <label>Alternativas * <small style="color: var(--admin-text-muted);">(selecione a correta)</small></label>
                    <div id="alternativas-container"></div>
                    <button type="button" class="btn-add-alt" onclick="adicionarAlternativa()">
                        + Adicionar alternativa
                    </button>
                </div>

                <div style="display:flex; gap:1rem; justify-content:flex-end; margin-top:1.5rem;">
                    <button type="button" class="btn-admin btn-admin-edit" onclick="fecharModal()">Cancelar</button>
                    <button type="submit" class="btn-admin btn-admin-primary" id="btn-salvar">Salvar Pergunta</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let alternativaCount = 0;

        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
        }

        function showAlert(msg, isSuccess = true) {
            const el = document.getElementById('alert-msg');
            el.className = isSuccess ? 'alert-success show' : 'alert-error show';
            el.textContent = msg;
            setTimeout(() => el.classList.remove('show'), 4000);
        }

        // Carregar perguntas
        async function carregarPerguntas() {
            try {
                const res = await fetch('php/api_perguntas.php?action=listar');
                const data = await res.json();
                const container = document.getElementById('perguntas-container');

                if (data.success && data.perguntas.length > 0) {
                    let html = '<table class="admin-table"><thead><tr>';
                    html += '<th>ID</th><th>Pergunta</th><th class="hide-mobile">Capítulo</th><th>Alt.</th><th>Ações</th>';
                    html += '</tr></thead><tbody>';

                    data.perguntas.forEach(p => {
                        html += `<tr>
                            <td>#${p.id}</td>
                            <td class="truncate">${p.texto}</td>
                            <td class="hide-mobile">${p.capitulo ? '<span class="badge-chapter">' + p.capitulo + '</span>' : '-'}</td>
                            <td>${p.total_alternativas}</td>
                            <td>
                                <button class="btn-admin btn-admin-edit" onclick="editarPergunta(${p.id})">&#9998; Editar</button>
                                <button class="btn-admin btn-admin-delete" onclick="excluirPergunta(${p.id})">&#128465; Excluir</button>
                            </td>
                        </tr>`;
                    });

                    html += '</tbody></table>';
                    container.innerHTML = html;
                } else {
                    container.innerHTML = '<div class="empty-state"><div class="empty-icon">&#128221;</div><p>Nenhuma pergunta cadastrada.</p></div>';
                }
            } catch (error) {
                console.error('Erro:', error);
            }
        }

        // Modal
        function abrirModalCriar() {
            document.getElementById('modal-titulo').textContent = 'Nova Pergunta';
            document.getElementById('pergunta-id').value = '';
            document.getElementById('pergunta-texto').value = '';
            document.getElementById('pergunta-explicacao').value = '';
            document.getElementById('pergunta-capitulo').value = '';
            document.getElementById('alternativas-container').innerHTML = '';
            alternativaCount = 0;

            for (let i = 0; i < 4; i++) adicionarAlternativa();

            document.getElementById('modal-pergunta').classList.add('show');
        }

        function fecharModal() {
            document.getElementById('modal-pergunta').classList.remove('show');
        }

        function adicionarAlternativa(texto = '', correta = false) {
            alternativaCount++;
            const container = document.getElementById('alternativas-container');
            const div = document.createElement('div');
            div.className = 'alternativa-group';
            div.id = `alt-group-${alternativaCount}`;
            div.innerHTML = `
                <input type="text" class="form-input alt-texto" placeholder="Texto da alternativa"
                       value="${texto}" required>
                <input type="radio" name="alt-correta" value="${alternativaCount}" ${correta ? 'checked' : ''}>
                <label>Correta</label>
                <button type="button" style="background:none;border:none;color:var(--admin-danger);cursor:pointer;font-size:1.2rem;"
                        onclick="removerAlternativa('alt-group-${alternativaCount}')">&#10006;</button>
            `;
            container.appendChild(div);
        }

        function removerAlternativa(id) {
            const groups = document.querySelectorAll('.alternativa-group');
            if (groups.length <= 2) {
                alert('Mínimo de 2 alternativas.');
                return;
            }
            document.getElementById(id).remove();
        }

        // Editar pergunta
        async function editarPergunta(id) {
            try {
                const res = await fetch(`php/api_perguntas.php?action=obter&id=${id}`);
                const data = await res.json();

                if (data.success) {
                    const p = data.pergunta;
                    document.getElementById('modal-titulo').textContent = 'Editar Pergunta';
                    document.getElementById('pergunta-id').value = p.id;
                    document.getElementById('pergunta-texto').value = p.texto;
                    document.getElementById('pergunta-explicacao').value = p.explicacao;
                    document.getElementById('pergunta-capitulo').value = p.capitulo || '';

                    document.getElementById('alternativas-container').innerHTML = '';
                    alternativaCount = 0;
                    p.alternativas.forEach(alt => {
                        adicionarAlternativa(alt.texto, parseInt(alt.correta) === 1);
                    });

                    document.getElementById('modal-pergunta').classList.add('show');
                }
            } catch (error) {
                console.error('Erro:', error);
            }
        }

        // Salvar pergunta
        async function salvarPergunta(e) {
            e.preventDefault();

            const id = document.getElementById('pergunta-id').value;
            const texto = document.getElementById('pergunta-texto').value.trim();
            const explicacao = document.getElementById('pergunta-explicacao').value.trim();
            const capitulo = document.getElementById('pergunta-capitulo').value.trim();

            const altGroups = document.querySelectorAll('.alternativa-group');
            const corretaRadio = document.querySelector('input[name="alt-correta"]:checked');

            if (!corretaRadio) {
                alert('Selecione a alternativa correta!');
                return;
            }

            const alternativas = [];
            let hasCorrect = false;

            altGroups.forEach(group => {
                const textoAlt = group.querySelector('.alt-texto').value.trim();
                const radio = group.querySelector('input[type="radio"]');
                if (textoAlt) {
                    const isCorrect = radio.checked;
                    if (isCorrect) hasCorrect = true;
                    alternativas.push({ texto: textoAlt, correta: isCorrect });
                }
            });

            if (alternativas.length < 2) {
                alert('Adicione pelo menos 2 alternativas.');
                return;
            }

            if (!hasCorrect) {
                alert('Selecione a alternativa correta!');
                return;
            }

            const action = id ? 'editar' : 'criar';
            const body = { texto, explicacao, capitulo, alternativas };
            if (id) body.id = parseInt(id);

            try {
                const res = await fetch(`php/api_perguntas.php?action=${action}`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(body),
                });
                const data = await res.json();

                if (data.success) {
                    fecharModal();
                    showAlert(data.message);
                    carregarPerguntas();
                } else {
                    alert(data.error || 'Erro ao salvar.');
                }
            } catch (error) {
                console.error('Erro:', error);
                alert('Erro de conexão.');
            }
        }

        // Excluir pergunta
        async function excluirPergunta(id) {
            if (!confirm('Tem certeza que deseja excluir esta pergunta?')) return;

            try {
                const res = await fetch('php/api_perguntas.php?action=excluir', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id }),
                });
                const data = await res.json();

                if (data.success) {
                    showAlert(data.message);
                    carregarPerguntas();
                }
            } catch (error) {
                console.error('Erro:', error);
            }
        }

        carregarPerguntas();
    </script>
</body>
</html>
