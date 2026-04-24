/**
 * Simulado Educacional - Aqui Dentro
 * Guia para descobrir o cérebro
 * JavaScript Principal
 */

class SimuladoCerebro {
    constructor() {
        this.perguntas = [];
        this.perguntaAtual = 0;
        this.respostas = {};
        this.pontuacao = 0;
        this.nomeUsuario = '';
        this.timerInterval = null;
        this.tempoInicio = null;
        this.tempoTotal = 0;

        this.screens = {
            welcome: document.getElementById('welcome-screen'),
            quiz: document.getElementById('quiz-screen'),
            result: document.getElementById('result-screen'),
            loading: document.getElementById('loading-screen'),
        };

        this.init();
    }

    init() {
        document.getElementById('btn-iniciar').addEventListener('click', () => this.iniciarSimulado());
        document.getElementById('input-nome').addEventListener('keypress', (e) => {
            if (e.key === 'Enter') this.iniciarSimulado();
        });
    }

    showScreen(screenName) {
        Object.values(this.screens).forEach(screen => {
            if (screen) screen.style.display = 'none';
        });
        if (this.screens[screenName]) {
            this.screens[screenName].style.display = 'block';
            this.screens[screenName].classList.add('fade-in');
        }
    }

    async carregarPerguntas() {
        try {
            const response = await fetch('php/perguntas.php');
            const data = await response.json();
            if (data.success) {
                this.perguntas = data.perguntas;
                return true;
            }
            throw new Error('Falha ao carregar perguntas');
        } catch (error) {
            console.error('Erro ao carregar perguntas:', error);
            this.mostrarErro('Não foi possível carregar as perguntas. Verifique a conexão com o servidor.');
            return false;
        }
    }

    async iniciarSimulado() {
        this.nomeUsuario = document.getElementById('input-nome').value.trim() || 'Anônimo';
        this.showScreen('loading');

        const loaded = await this.carregarPerguntas();
        if (!loaded) {
            this.showScreen('welcome');
            return;
        }

        this.perguntaAtual = 0;
        this.respostas = {};
        this.pontuacao = 0;
        this.tempoInicio = Date.now();
        this.iniciarTimer();

        this.showScreen('quiz');
        this.renderizarPergunta();
    }

    iniciarTimer() {
        if (this.timerInterval) clearInterval(this.timerInterval);
        this.timerInterval = setInterval(() => {
            this.tempoTotal = Math.floor((Date.now() - this.tempoInicio) / 1000);
            this.atualizarTimer();
        }, 1000);
    }

    atualizarTimer() {
        const minutos = Math.floor(this.tempoTotal / 60).toString().padStart(2, '0');
        const segundos = (this.tempoTotal % 60).toString().padStart(2, '0');
        const timerEl = document.getElementById('timer');
        if (timerEl) {
            timerEl.textContent = `${minutos}:${segundos}`;
        }
    }

    pararTimer() {
        if (this.timerInterval) {
            clearInterval(this.timerInterval);
            this.timerInterval = null;
        }
    }

    renderizarPergunta() {
        const pergunta = this.perguntas[this.perguntaAtual];
        if (!pergunta) return;

        // Atualizar progresso
        const total = this.perguntas.length;
        const atual = this.perguntaAtual + 1;
        document.getElementById('question-counter').textContent = `Pergunta ${atual} de ${total}`;
        document.getElementById('score-display').textContent = `${this.pontuacao}/${this.perguntaAtual}`;

        const progressPercent = (atual / total) * 100;
        document.getElementById('progress-fill').style.width = `${progressPercent}%`;

        // Capitulo badge
        const chapterBadge = document.getElementById('chapter-badge');
        if (pergunta.capitulo) {
            chapterBadge.textContent = pergunta.capitulo;
            chapterBadge.style.display = 'inline-block';
        } else {
            chapterBadge.style.display = 'none';
        }

        // Texto da pergunta
        document.getElementById('question-text').textContent = pergunta.texto;

        // Alternativas
        const optionsContainer = document.getElementById('options-container');
        optionsContainer.innerHTML = '';

        const letters = ['A', 'B', 'C', 'D', 'E'];
        pergunta.alternativas.forEach((alt, index) => {
            const btn = document.createElement('button');
            btn.className = 'option-btn';
            btn.innerHTML = `
                <span class="option-letter">${letters[index]}</span>
                <span class="option-text">${alt.texto}</span>
            `;
            btn.addEventListener('click', () => this.selecionarResposta(pergunta.id, alt.id, btn));

            // Se já respondeu essa pergunta, restaurar estado
            if (this.respostas[pergunta.id]) {
                btn.classList.add('disabled');
                const resposta = this.respostas[pergunta.id];
                if (alt.id === resposta.alternativaId) {
                    btn.classList.add(resposta.correta ? 'correct' : 'incorrect');
                }
                if (alt.correta) {
                    btn.classList.add('correct');
                }
            }

            optionsContainer.appendChild(btn);
        });

        // Feedback
        const feedbackBox = document.getElementById('feedback-box');
        if (this.respostas[pergunta.id]) {
            this.mostrarFeedback(this.respostas[pergunta.id]);
        } else {
            feedbackBox.classList.remove('show', 'correct', 'incorrect');
        }

        // Navegação
        this.atualizarNavegacao();
    }

    async selecionarResposta(perguntaId, alternativaId, btnElement) {
        if (this.respostas[perguntaId]) return;

        // Desabilitar todas as opções
        const allBtns = document.querySelectorAll('.option-btn');
        allBtns.forEach(btn => btn.classList.add('disabled'));

        // Marcar seleção
        btnElement.classList.add('selected');

        try {
            const response = await fetch('php/verificar.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    pergunta_id: perguntaId,
                    alternativa_id: alternativaId,
                }),
            });

            const data = await response.json();

            if (data.success) {
                this.respostas[perguntaId] = {
                    alternativaId: alternativaId,
                    correta: data.correta,
                    respostaCorreta: data.resposta_correta,
                    explicacao: data.explicacao,
                };

                if (data.correta) {
                    this.pontuacao++;
                    btnElement.classList.remove('selected');
                    btnElement.classList.add('correct');
                } else {
                    btnElement.classList.remove('selected');
                    btnElement.classList.add('incorrect');

                    // Destacar a resposta correta
                    allBtns.forEach(btn => {
                        const pergunta = this.perguntas[this.perguntaAtual];
                        const altTexto = btn.querySelector('.option-text').textContent;
                        const altCorreta = pergunta.alternativas.find(a => a.texto === altTexto);
                        if (altCorreta && altCorreta.correta) {
                            btn.classList.add('correct');
                        }
                    });
                }

                // Atualizar score display
                document.getElementById('score-display').textContent = `${this.pontuacao}/${Object.keys(this.respostas).length}`;

                this.mostrarFeedback(this.respostas[perguntaId]);
                this.atualizarNavegacao();
            }
        } catch (error) {
            console.error('Erro ao verificar resposta:', error);
            allBtns.forEach(btn => btn.classList.remove('disabled'));
            btnElement.classList.remove('selected');
        }
    }

    mostrarFeedback(resposta) {
        const feedbackBox = document.getElementById('feedback-box');
        const feedbackHeader = document.getElementById('feedback-header');
        const feedbackExplanation = document.getElementById('feedback-explanation');

        feedbackBox.classList.remove('correct', 'incorrect');
        feedbackBox.classList.add('show');

        if (resposta.correta) {
            feedbackBox.classList.add('correct');
            feedbackHeader.innerHTML = '<span>&#10004;</span> Parabéns! Resposta correta!';
        } else {
            feedbackBox.classList.add('incorrect');
            feedbackHeader.innerHTML = `<span>&#10008;</span> Resposta incorreta. A correta é: ${resposta.respostaCorreta.texto}`;
        }

        feedbackExplanation.textContent = resposta.explicacao;
    }

    atualizarNavegacao() {
        const btnAnterior = document.getElementById('btn-anterior');
        const btnProximo = document.getElementById('btn-proximo');
        const perguntaAtual = this.perguntas[this.perguntaAtual];

        // Anterior
        btnAnterior.style.visibility = this.perguntaAtual > 0 ? 'visible' : 'hidden';

        // Próximo
        const respondida = perguntaAtual && this.respostas[perguntaAtual.id];
        const isUltima = this.perguntaAtual === this.perguntas.length - 1;

        if (respondida) {
            btnProximo.style.display = 'inline-flex';
            if (isUltima) {
                btnProximo.innerHTML = '<span>Ver Resultado</span> <span>&#10148;</span>';
                btnProximo.onclick = () => this.finalizarSimulado();
            } else {
                btnProximo.innerHTML = '<span>Próxima</span> <span>&#10148;</span>';
                btnProximo.onclick = () => this.proximaPergunta();
            }
        } else {
            btnProximo.style.display = 'none';
        }
    }

    proximaPergunta() {
        if (this.perguntaAtual < this.perguntas.length - 1) {
            this.perguntaAtual++;
            this.renderizarPergunta();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    }

    perguntaAnterior() {
        if (this.perguntaAtual > 0) {
            this.perguntaAtual--;
            this.renderizarPergunta();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    }

    async finalizarSimulado() {
        this.pararTimer();

        // Salvar resultado
        try {
            await fetch('php/salvar_resultado.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    nome: this.nomeUsuario,
                    total_perguntas: this.perguntas.length,
                    acertos: this.pontuacao,
                    tempo_segundos: this.tempoTotal,
                }),
            });
        } catch (error) {
            console.error('Erro ao salvar resultado:', error);
        }

        this.mostrarResultado();
    }

    mostrarResultado() {
        this.showScreen('result');

        const total = this.perguntas.length;
        const acertos = this.pontuacao;
        const erros = total - acertos;
        const porcentagem = Math.round((acertos / total) * 100);

        // Círculo de progresso
        const circleFill = document.getElementById('circle-fill');
        const circumference = 2 * Math.PI * 78;
        circleFill.style.strokeDasharray = circumference;
        circleFill.style.strokeDashoffset = circumference;

        // Determinar classe de cor
        let colorClass;
        if (porcentagem >= 80) colorClass = 'excellent';
        else if (porcentagem >= 60) colorClass = 'good';
        else if (porcentagem >= 40) colorClass = 'average';
        else colorClass = 'poor';

        circleFill.classList.add(colorClass);

        // Animar círculo
        setTimeout(() => {
            const offset = circumference - (porcentagem / 100) * circumference;
            circleFill.style.strokeDashoffset = offset;
        }, 300);

        // Porcentagem
        document.getElementById('result-percentage').textContent = `${porcentagem}%`;

        // Mensagem
        const msgEl = document.getElementById('result-message');
        const detailsEl = document.getElementById('result-details');

        if (porcentagem >= 80) {
            msgEl.textContent = 'Excelente!';
            msgEl.style.color = 'var(--success)';
            detailsEl.textContent = `Parabéns, ${this.nomeUsuario}! Você demonstrou um ótimo conhecimento sobre o cérebro! Continue explorando o fascinante mundo da neurociência.`;
        } else if (porcentagem >= 60) {
            msgEl.textContent = 'Muito Bem!';
            msgEl.style.color = 'var(--accent)';
            detailsEl.textContent = `Bom trabalho, ${this.nomeUsuario}! Você tem uma boa base de conhecimento. Revise os tópicos que errou para aprender ainda mais sobre o cérebro.`;
        } else if (porcentagem >= 40) {
            msgEl.textContent = 'Continue Estudando!';
            msgEl.style.color = 'var(--warning)';
            detailsEl.textContent = `${this.nomeUsuario}, você está no caminho certo! Releia o livro "Aqui Dentro" com atenção e refaça o simulado para melhorar sua pontuação.`;
        } else {
            msgEl.textContent = 'Não Desista!';
            msgEl.style.color = 'var(--danger)';
            detailsEl.textContent = `${this.nomeUsuario}, o cérebro é um tema fascinante e há muito a aprender! Leia o livro "Aqui Dentro" e tente novamente. Cada tentativa é uma oportunidade de aprender.`;
        }

        // Stats
        document.getElementById('stat-acertos').textContent = acertos;
        document.getElementById('stat-erros').textContent = erros;

        const minutos = Math.floor(this.tempoTotal / 60).toString().padStart(2, '0');
        const segundos = (this.tempoTotal % 60).toString().padStart(2, '0');
        document.getElementById('stat-tempo').textContent = `${minutos}:${segundos}`;

        // Botões
        document.getElementById('btn-refazer').addEventListener('click', () => this.refazerSimulado());
        document.getElementById('btn-inicio').addEventListener('click', () => this.voltarInicio());
    }

    refazerSimulado() {
        this.perguntaAtual = 0;
        this.respostas = {};
        this.pontuacao = 0;
        this.tempoInicio = Date.now();
        this.tempoTotal = 0;
        this.iniciarTimer();

        this.showScreen('quiz');
        this.renderizarPergunta();
    }

    voltarInicio() {
        this.pararTimer();
        this.showScreen('welcome');
    }

    mostrarErro(mensagem) {
        const container = document.getElementById('error-container');
        if (container) {
            container.innerHTML = `
                <div class="glass-card" style="text-align: center; max-width: 500px; margin: 2rem auto;">
                    <p style="color: var(--danger); font-size: 1.1rem; margin-bottom: 1rem;">
                        <span style="font-size: 2rem;">&#9888;</span><br>
                        ${mensagem}
                    </p>
                    <button class="btn-primary-custom" onclick="location.reload()">Tentar Novamente</button>
                </div>
            `;
            container.style.display = 'block';
        }
    }
}

// Inicializar quando o DOM estiver pronto
document.addEventListener('DOMContentLoaded', () => {
    window.simulado = new SimuladoCerebro();
});
