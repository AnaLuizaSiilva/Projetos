-- ============================================
-- Simulado Educacional - Aqui Dentro
-- Seed de Perguntas sobre o livro
-- "Aqui dentro: Guia para descobrir o cérebro"
-- ============================================

USE simulado_cerebro;

-- Limpar dados existentes
DELETE FROM alternativas;
DELETE FROM perguntas;

-- Inserir administrador padrão
-- Email: admin@simulado.com | Senha: admin123
INSERT INTO admin_users (nome, email, senha) VALUES
('Administrador', 'admin@simulado.com', '$2y$10$YDsh9VdaTd14kjKP0sTdee6KI6z.oXVpfJo5/gO0jAfbDjyi.lK5a')
ON DUPLICATE KEY UPDATE nome = VALUES(nome);

-- ============================================
-- Pergunta 1
-- ============================================
INSERT INTO perguntas (id, texto, explicacao, capitulo) VALUES
(1, 'Qual é o principal órgão do sistema nervoso responsável por controlar todas as funções do corpo?',
'O cérebro é o órgão principal do sistema nervoso central. Ele controla pensamentos, memória, emoções, movimento, respiração e praticamente todas as funções do corpo. Como o livro "Aqui Dentro" explica, o cérebro é como o centro de comando do nosso organismo.',
'O Sistema Nervoso');

INSERT INTO alternativas (pergunta_id, texto, correta) VALUES
(1, 'Coração', 0),
(1, 'Cérebro', 1),
(1, 'Pulmão', 0),
(1, 'Fígado', 0);

-- ============================================
-- Pergunta 2
-- ============================================
INSERT INTO perguntas (id, texto, explicacao, capitulo) VALUES
(2, 'Como são chamadas as células especializadas que formam o sistema nervoso?',
'Os neurônios são as células especializadas do sistema nervoso. Eles são responsáveis por transmitir informações através de sinais elétricos e químicos. O cérebro humano possui aproximadamente 86 bilhões de neurônios, formando redes complexas de comunicação.',
'Neurônios e Comunicação');

INSERT INTO alternativas (pergunta_id, texto, correta) VALUES
(2, 'Plaquetas', 0),
(2, 'Neurônios', 1),
(2, 'Hemácias', 0),
(2, 'Leucócitos', 0);

-- ============================================
-- Pergunta 3
-- ============================================
INSERT INTO perguntas (id, texto, explicacao, capitulo) VALUES
(3, 'O que é a sinapse?',
'A sinapse é o ponto de comunicação entre dois neurônios. É nessa região que os sinais são transmitidos de um neurônio para outro, através de substâncias químicas chamadas neurotransmissores. Sem as sinapses, nosso cérebro não conseguiria processar informações.',
'Neurônios e Comunicação');

INSERT INTO alternativas (pergunta_id, texto, correta) VALUES
(3, 'Uma parte do coração', 0),
(3, 'Um tipo de músculo', 0),
(3, 'A conexão entre dois neurônios onde ocorre a transmissão de sinais', 1),
(3, 'Uma glândula do corpo', 0);

-- ============================================
-- Pergunta 4
-- ============================================
INSERT INTO perguntas (id, texto, explicacao, capitulo) VALUES
(4, 'Qual parte do cérebro é responsável pelo equilíbrio e coordenação dos movimentos?',
'O cerebelo está localizado na parte posterior do cérebro e é fundamental para a coordenação motora, o equilíbrio e a precisão dos movimentos. Quando você anda de bicicleta ou pega uma bola, é o cerebelo que ajuda a coordenar esses movimentos.',
'Estruturas do Cérebro');

INSERT INTO alternativas (pergunta_id, texto, correta) VALUES
(4, 'Cerebelo', 1),
(4, 'Hipotálamo', 0),
(4, 'Tronco encefálico', 0),
(4, 'Córtex frontal', 0);

-- ============================================
-- Pergunta 5
-- ============================================
INSERT INTO perguntas (id, texto, explicacao, capitulo) VALUES
(5, 'Qual substância é conhecida como o "neurotransmissor da felicidade"?',
'A serotonina é frequentemente chamada de "neurotransmissor da felicidade" porque desempenha um papel crucial na regulação do humor, sono, apetite e bem-estar geral. Níveis baixos de serotonina estão associados à depressão e ansiedade.',
'Neurotransmissores');

INSERT INTO alternativas (pergunta_id, texto, correta) VALUES
(5, 'Adrenalina', 0),
(5, 'Acetilcolina', 0),
(5, 'Serotonina', 1),
(5, 'Cortisol', 0);

-- ============================================
-- Pergunta 6
-- ============================================
INSERT INTO perguntas (id, texto, explicacao, capitulo) VALUES
(6, 'O que é a neuroplasticidade?',
'A neuroplasticidade é a capacidade do cérebro de se reorganizar, criar novas conexões neurais e se adaptar ao longo da vida. Isso significa que o cérebro pode mudar sua estrutura e função em resposta a experiências, aprendizado e até mesmo lesões. É por isso que podemos aprender coisas novas em qualquer idade.',
'Neuroplasticidade');

INSERT INTO alternativas (pergunta_id, texto, correta) VALUES
(6, 'A rigidez do cérebro que impede mudanças', 0),
(6, 'A capacidade do cérebro de se adaptar e criar novas conexões', 1),
(6, 'O envelhecimento natural do cérebro', 0),
(6, 'A proteção física do cérebro pelo crânio', 0);

-- ============================================
-- Pergunta 7
-- ============================================
INSERT INTO perguntas (id, texto, explicacao, capitulo) VALUES
(7, 'Qual é a função principal do lobo frontal do cérebro?',
'O lobo frontal é responsável por funções superiores como pensamento, planejamento, tomada de decisões, personalidade e controle dos movimentos voluntários. É a região mais desenvolvida nos seres humanos e nos diferencia de outros animais.',
'Estruturas do Cérebro');

INSERT INTO alternativas (pergunta_id, texto, correta) VALUES
(7, 'Processar a visão', 0),
(7, 'Controlar a audição', 0),
(7, 'Pensamento, planejamento e tomada de decisões', 1),
(7, 'Regular a temperatura corporal', 0);

-- ============================================
-- Pergunta 8
-- ============================================
INSERT INTO perguntas (id, texto, explicacao, capitulo) VALUES
(8, 'Quantos hemisférios possui o cérebro humano?',
'O cérebro humano é dividido em dois hemisférios: o esquerdo e o direito. Eles são conectados pelo corpo caloso, uma estrutura que permite a comunicação entre os dois lados. Cada hemisfério tem especializações diferentes, mas trabalham juntos para todas as funções.',
'Estruturas do Cérebro');

INSERT INTO alternativas (pergunta_id, texto, correta) VALUES
(8, 'Um', 0),
(8, 'Dois', 1),
(8, 'Três', 0),
(8, 'Quatro', 0);

-- ============================================
-- Pergunta 9
-- ============================================
INSERT INTO perguntas (id, texto, explicacao, capitulo) VALUES
(9, 'Qual estrutura cerebral está diretamente ligada às emoções e à memória emocional?',
'A amígdala é uma pequena estrutura em forma de amêndoa localizada no lobo temporal. Ela é fundamental para o processamento das emoções, especialmente o medo e a ansiedade. Também participa da formação de memórias emocionais, ajudando a lembrar de eventos com forte carga emocional.',
'Emoções e o Cérebro');

INSERT INTO alternativas (pergunta_id, texto, correta) VALUES
(9, 'Cerebelo', 0),
(9, 'Amígdala', 1),
(9, 'Medula espinhal', 0),
(9, 'Hipófise', 0);

-- ============================================
-- Pergunta 10
-- ============================================
INSERT INTO perguntas (id, texto, explicacao, capitulo) VALUES
(10, 'Qual é a função do hipocampo no cérebro?',
'O hipocampo é uma estrutura essencial para a formação de novas memórias e para a aprendizagem. Ele atua como um "organizador" de memórias, ajudando a transformar memórias de curto prazo em memórias de longo prazo. Sem o hipocampo, seria muito difícil aprender coisas novas.',
'Memória e Aprendizagem');

INSERT INTO alternativas (pergunta_id, texto, correta) VALUES
(10, 'Regular a fome e a sede', 0),
(10, 'Controlar os batimentos cardíacos', 0),
(10, 'Formação de memórias e aprendizagem', 1),
(10, 'Produzir hormônios de crescimento', 0);

-- ============================================
-- Pergunta 11
-- ============================================
INSERT INTO perguntas (id, texto, explicacao, capitulo) VALUES
(11, 'O que acontece com o cérebro durante o sono?',
'Durante o sono, o cérebro não "desliga". Ele continua muito ativo, realizando funções essenciais como consolidação de memórias, eliminação de toxinas, reparo celular e processamento de informações do dia. O sono é fundamental para a saúde cerebral e para o aprendizado.',
'O Cérebro e o Sono');

INSERT INTO alternativas (pergunta_id, texto, correta) VALUES
(11, 'O cérebro desliga completamente', 0),
(11, 'O cérebro continua ativo, consolidando memórias e eliminando toxinas', 1),
(11, 'Apenas a parte do sonho funciona', 0),
(11, 'O cérebro funciona apenas no modo automático de respiração', 0);

-- ============================================
-- Pergunta 12
-- ============================================
INSERT INTO perguntas (id, texto, explicacao, capitulo) VALUES
(12, 'Qual neurotransmissor está associado ao sistema de recompensa e motivação do cérebro?',
'A dopamina é o neurotransmissor principal do sistema de recompensa do cérebro. Ela é liberada quando fazemos algo prazeroso ou alcançamos um objetivo, gerando sensação de satisfação e motivação. A dopamina é importante para o aprendizado, motivação e controle motor.',
'Neurotransmissores');

INSERT INTO alternativas (pergunta_id, texto, correta) VALUES
(12, 'Dopamina', 1),
(12, 'Melatonina', 0),
(12, 'Insulina', 0),
(12, 'Adrenalina', 0);

-- ============================================
-- Pergunta 13
-- ============================================
INSERT INTO perguntas (id, texto, explicacao, capitulo) VALUES
(13, 'O que protege o cérebro fisicamente?',
'O cérebro é protegido por várias camadas: o crânio (estrutura óssea), as meninges (três membranas que envolvem o cérebro) e o líquido cefalorraquidiano (que funciona como um amortecedor). Juntos, esses elementos formam um sistema de proteção contra impactos e infecções.',
'O Sistema Nervoso');

INSERT INTO alternativas (pergunta_id, texto, correta) VALUES
(13, 'Apenas a pele da cabeça', 0),
(13, 'O crânio, as meninges e o líquido cefalorraquidiano', 1),
(13, 'Apenas o crânio', 0),
(13, 'Uma camada de gordura', 0);

-- ============================================
-- Pergunta 14
-- ============================================
INSERT INTO perguntas (id, texto, explicacao, capitulo) VALUES
(14, 'Qual lobo do cérebro é responsável por processar as informações visuais?',
'O lobo occipital, localizado na parte posterior do cérebro, é o principal responsável pelo processamento visual. É nessa região que as imagens captadas pelos olhos são interpretadas, permitindo que reconheçamos formas, cores e movimentos.',
'Estruturas do Cérebro');

INSERT INTO alternativas (pergunta_id, texto, correta) VALUES
(14, 'Lobo frontal', 0),
(14, 'Lobo temporal', 0),
(14, 'Lobo parietal', 0),
(14, 'Lobo occipital', 1);

-- ============================================
-- Pergunta 15
-- ============================================
INSERT INTO perguntas (id, texto, explicacao, capitulo) VALUES
(15, 'O que é o tronco encefálico e qual sua importância?',
'O tronco encefálico conecta o cérebro à medula espinhal e controla funções vitais automáticas como respiração, batimentos cardíacos, pressão arterial e digestão. É essencial para a sobrevivência, pois mantém as funções que não precisamos "pensar" para executar.',
'Estruturas do Cérebro');

INSERT INTO alternativas (pergunta_id, texto, correta) VALUES
(15, 'É um osso que protege o cérebro', 0),
(15, 'É a parte que controla apenas o movimento das pernas', 0),
(15, 'Conecta o cérebro à medula e controla funções vitais automáticas', 1),
(15, 'É responsável apenas pela fala', 0);
