-- =====================================================
-- Brasil Notícias - Banco de Dados
-- Script para criar e popular o banco de dados
-- =====================================================

CREATE DATABASE IF NOT EXISTS newsportal;
USE newsportal;

-- =====================================================
-- Tabela de Categorias
-- =====================================================
CREATE TABLE IF NOT EXISTS tblcategory (
  id int(11) NOT NULL AUTO_INCREMENT,
  CategoryName varchar(200) NOT NULL,
  Description text,
  PostingDate timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UpdationDate timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  Is_Active int(1) DEFAULT 1,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO tblcategory (id, CategoryName, Description) VALUES
(1, 'Política', 'Notícias sobre política nacional e internacional'),
(2, 'Economia', 'Notícias sobre economia, finanças e mercado'),
(3, 'Esportes', 'Notícias esportivas do Brasil e do mundo'),
(4, 'Tecnologia', 'Notícias sobre tecnologia e inovação'),
(5, 'Cultura', 'Notícias sobre cultura, arte e entretenimento'),
(6, 'Saúde', 'Notícias sobre saúde e bem-estar'),
(7, 'Educação', 'Notícias sobre educação no Brasil'),
(8, 'Meio Ambiente', 'Notícias sobre meio ambiente e sustentabilidade');

-- =====================================================
-- Tabela de Subcategorias
-- =====================================================
CREATE TABLE IF NOT EXISTS tblsubcategory (
  SubCategoryId int(11) NOT NULL AUTO_INCREMENT,
  Subcategory varchar(200) NOT NULL,
  CategoryId int(11) NOT NULL,
  PostingDate timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UpdationDate timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  Is_Active int(1) DEFAULT 1,
  PRIMARY KEY (SubCategoryId)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO tblsubcategory (SubCategoryId, Subcategory, CategoryId) VALUES
(1, 'Governo Federal', 1),
(2, 'Congresso', 1),
(3, 'Bolsa de Valores', 2),
(4, 'Emprego', 2),
(5, 'Futebol', 3),
(6, 'Olimpíadas', 3),
(7, 'Inteligência Artificial', 4),
(8, 'Startups', 4),
(9, 'Música', 5),
(10, 'Cinema', 5),
(11, 'SUS', 6),
(12, 'Pesquisa', 6),
(13, 'Ensino Superior', 7),
(14, 'ENEM', 7),
(15, 'Amazônia', 8),
(16, 'Energia Renovável', 8);

-- =====================================================
-- Tabela de Posts (Notícias)
-- =====================================================
CREATE TABLE IF NOT EXISTS tblposts (
  id int(11) NOT NULL AUTO_INCREMENT,
  PostTitle varchar(500) NOT NULL,
  CategoryId int(11) NOT NULL,
  SubCategoryId int(11) DEFAULT NULL,
  PostDetails longtext NOT NULL,
  PostingDate timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UpdationDate timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  Is_Active int(1) DEFAULT 1,
  viewCounter int(11) DEFAULT 0,
  PostImage varchar(300) DEFAULT NULL,
  PostUrl varchar(500) DEFAULT NULL,
  postedBy varchar(200) DEFAULT 'Redação',
  lastUpdatedBy varchar(200) DEFAULT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO tblposts (id, PostTitle, CategoryId, SubCategoryId, PostDetails, PostingDate, Is_Active, viewCounter, postedBy) VALUES
(1, 'Governo anuncia novo pacote de investimentos em infraestrutura para o Brasil',
 1, 1,
 '<p>O governo federal anunciou nesta semana um ambicioso pacote de investimentos em infraestrutura que promete transformar a malha viária e logística do país. O programa prevê a construção de novas rodovias, ferrovias e a modernização de portos em diversas regiões do Brasil.</p><p>De acordo com o Ministério dos Transportes, serão investidos mais de R$ 50 bilhões nos próximos quatro anos, com foco especial nas regiões Norte e Nordeste, que historicamente receberam menos recursos para infraestrutura.</p><p>Entre os principais projetos estão a duplicação de trechos da BR-101, a construção de uma nova ferrovia ligando o Centro-Oeste aos portos do Norte e a modernização do Porto de Santos, o maior da América Latina.</p><p>Especialistas apontam que os investimentos podem gerar mais de 200 mil empregos diretos e indiretos, além de reduzir significativamente os custos logísticos do país, tornando os produtos brasileiros mais competitivos no mercado internacional.</p>',
 '2026-04-28 10:00:00', 1, 156, 'Redação'),

(2, 'Seleção Brasileira se prepara para as eliminatórias da Copa do Mundo 2030',
 3, 5,
 '<p>A Seleção Brasileira de futebol masculino iniciou sua preparação para os próximos jogos das eliminatórias sul-americanas para a Copa do Mundo de 2030. O técnico convocou 26 jogadores para os duelos contra Argentina e Colômbia.</p><p>Entre as novidades da convocação, destaca-se a presença de jovens talentos que vêm se destacando nos clubes europeus. A comissão técnica aposta em uma renovação gradual do elenco, mesclando experiência e juventude.</p><p>Os treinos acontecem no Centro de Treinamento da CBF, na Granja Comary, em Teresópolis (RJ). O primeiro jogo será contra a Argentina, no Maracanã, e promete casa cheia para apoiar a seleção canarinho.</p><p>O Brasil ocupa atualmente a quarta posição nas eliminatórias e precisa vencer para se manter na zona de classificação direta para o Mundial.</p>',
 '2026-04-27 14:30:00', 1, 342, 'Redação Esportes'),

(3, 'Inteligência Artificial brasileira ganha destaque internacional com novo modelo de linguagem',
 4, 7,
 '<p>Pesquisadores brasileiros desenvolveram um modelo de inteligência artificial focado no processamento de linguagem natural em português que está chamando a atenção da comunidade científica internacional.</p><p>O projeto, desenvolvido em parceria entre universidades federais e empresas de tecnologia nacionais, criou um modelo capaz de entender nuances, gírias regionais e expressões idiomáticas do português brasileiro com precisão superior a 95%.</p><p>Segundo os pesquisadores, o modelo pode ser aplicado em diversas áreas, desde atendimento ao cliente até análise de documentos jurídicos, passando pela área de saúde e educação.</p><p>O Brasil se posiciona como um dos líderes em pesquisa de IA na América Latina, com investimentos crescentes tanto do setor público quanto do privado.</p>',
 '2026-04-26 09:15:00', 1, 289, 'Editor de Tecnologia'),

(4, 'Economia brasileira cresce 3,2% no primeiro trimestre e surpreende analistas',
 2, 3,
 '<p>A economia brasileira registrou crescimento de 3,2% no primeiro trimestre de 2026, superando as expectativas dos analistas de mercado, que projetavam alta de 2,5%. Os dados foram divulgados pelo IBGE nesta manhã.</p><p>O setor de serviços liderou o crescimento, com expansão de 4,1%, seguido pela indústria, que avançou 2,8%. A agropecuária também apresentou resultado positivo, com alta de 1,9%, impulsionada pela safra recorde de grãos.</p><p>O mercado de trabalho também apresentou melhora significativa, com a taxa de desemprego caindo para 7,2%, o menor patamar dos últimos anos. A criação de vagas formais superou 500 mil postos no trimestre.</p><p>Economistas destacam que a combinação de política fiscal responsável, juros em queda e investimentos em infraestrutura criou um ambiente favorável para o crescimento sustentável da economia.</p>',
 '2026-04-25 08:00:00', 1, 478, 'Redação Economia'),

(5, 'Festival de cinema brasileiro bate recorde de público e premia produções independentes',
 5, 10,
 '<p>O Festival de Cinema Brasileiro encerrou sua edição deste ano com recorde de público, atraindo mais de 150 mil espectadores ao longo de dez dias de programação. O evento, realizado no Rio de Janeiro, exibiu mais de 200 filmes entre longas, curtas e documentários.</p><p>O grande vencedor da noite foi o longa-metragem independente que retrata a vida nas comunidades ribeirinhas da Amazônia, emocionando público e crítica com sua narrativa poética e fotografia deslumbrante.</p><p>A produção nacional tem vivido um momento de efervescência, com filmes brasileiros sendo selecionados para festivais internacionais como Cannes, Berlim e Veneza. O governo anunciou novos editais de fomento ao cinema independente.</p><p>Diretores e produtores celebraram o reconhecimento e reforçaram a importância do investimento contínuo na cultura brasileira.</p>',
 '2026-04-24 16:45:00', 1, 203, 'Editor de Cultura'),

(6, 'SUS amplia programa de telemedicina para comunidades rurais em todo o país',
 6, 11,
 '<p>O Ministério da Saúde anunciou a expansão do programa de telemedicina do SUS, que agora atenderá comunidades rurais e ribeirinhas em todos os estados brasileiros. A iniciativa visa levar atendimento médico especializado a regiões onde o acesso a profissionais de saúde é limitado.</p><p>O programa utilizará tecnologia de conexão via satélite para garantir atendimento mesmo nas áreas mais remotas do país. Médicos especialistas poderão realizar consultas, prescrever medicamentos e acompanhar pacientes à distância.</p><p>Nos primeiros seis meses de operação piloto na região Norte, mais de 50 mil consultas foram realizadas, reduzindo em 60% a necessidade de deslocamento de pacientes para centros urbanos.</p><p>A iniciativa conta com parcerias com universidades federais, que disponibilizam seus profissionais e residentes para o atendimento remoto.</p>',
 '2026-04-23 11:20:00', 1, 167, 'Redação Saúde'),

(7, 'ENEM 2026: MEC divulga datas das provas e novidades para esta edição',
 7, 14,
 '<p>O Ministério da Educação divulgou o calendário do ENEM 2026 com importantes novidades para os candidatos. As provas serão aplicadas nos dias 8 e 15 de novembro, seguindo o formato de dois domingos consecutivos.</p><p>Entre as novidades, destaca-se a inclusão de questões sobre sustentabilidade e cidadania digital no caderno de Ciências Humanas. O MEC também anunciou que o exame terá versão digital disponível em 500 municípios.</p><p>As inscrições serão abertas em maio, e estudantes de escolas públicas terão isenção automática da taxa de inscrição. O governo também ampliou o número de locais de prova para reduzir o deslocamento dos candidatos.</p><p>Mais de 5 milhões de estudantes devem se inscrever para o exame, que é a principal porta de entrada para as universidades públicas e privadas do Brasil.</p>',
 '2026-04-22 13:00:00', 1, 534, 'Redação Educação'),

(8, 'Brasil lidera ranking mundial de geração de energia solar e eólica',
 8, 16,
 '<p>O Brasil alcançou a liderança no ranking mundial de expansão de energia solar e eólica, segundo relatório da Agência Internacional de Energia Renovável (IRENA). O país instalou mais de 15 GW de capacidade renovável no último ano.</p><p>A região Nordeste concentra os maiores parques eólicos do país, aproveitando os ventos constantes do litoral e do semiárido. Já a energia solar tem crescido em todas as regiões, com destaque para Minas Gerais, São Paulo e Bahia.</p><p>Com essa expansão, as fontes renováveis já representam mais de 90% da matriz elétrica brasileira, posicionando o país como referência global em energia limpa.</p><p>O setor tem gerado milhares de empregos e atraído investimentos estrangeiros, consolidando o Brasil como destino estratégico para empresas de tecnologia verde.</p>',
 '2026-04-21 07:30:00', 1, 421, 'Editor de Meio Ambiente'),

(9, 'Startup brasileira de fintech recebe aporte de R$ 500 milhões e planeja expansão',
 4, 8,
 '<p>Uma startup brasileira de tecnologia financeira (fintech) recebeu um aporte de R$ 500 milhões em sua rodada Série C, liderada por fundos de investimento internacionais. A empresa, fundada em São Paulo, oferece soluções de pagamento digital para pequenos e médios empreendedores.</p><p>Com o novo investimento, a fintech planeja expandir suas operações para outros países da América Latina, começando por México, Colômbia e Argentina. A empresa já atende mais de 2 milhões de estabelecimentos no Brasil.</p><p>O ecossistema de startups brasileiro continua aquecido, com o país sendo responsável por mais da metade dos investimentos de venture capital na América Latina. Segundo dados da Associação Brasileira de Startups, o país conta com mais de 15 mil startups ativas.</p><p>A empresa anunciou também a criação de 500 novas vagas de emprego nas áreas de tecnologia, produto e operações.</p>',
 '2026-04-20 15:00:00', 1, 198, 'Redação Tecnologia'),

(10, 'Desmatamento na Amazônia cai 45% e atinge menor índice em uma década',
 8, 15,
 '<p>Os dados do sistema DETER, do Instituto Nacional de Pesquisas Espaciais (INPE), mostram que o desmatamento na Amazônia Legal caiu 45% nos últimos 12 meses, atingindo o menor índice registrado na última década.</p><p>A queda é atribuída ao fortalecimento das ações de fiscalização, com operações integradas entre Ibama, Polícia Federal e Forças Armadas. O uso de tecnologia de monitoramento por satélite em tempo real também tem sido fundamental para identificar e combater desmatamentos ilegais.</p><p>Comunidades indígenas e populações tradicionais têm desempenhado papel crucial na preservação, com programas de pagamento por serviços ambientais que beneficiam mais de 200 mil famílias.</p><p>O Brasil reafirmou seu compromisso com a meta de desmatamento zero até 2030 durante a última Conferência do Clima das Nações Unidas.</p>',
 '2026-04-19 10:45:00', 1, 367, 'Editor de Meio Ambiente'),

(11, 'Congresso aprova reforma tributária e simplifica sistema de impostos no Brasil',
 1, 2,
 '<p>O Congresso Nacional aprovou a regulamentação da reforma tributária, que promete simplificar o complexo sistema de impostos brasileiro. A nova legislação unifica cinco tributos em um Imposto sobre Valor Agregado (IVA) dual.</p><p>A reforma, considerada a mais significativa mudança no sistema tributário em décadas, visa reduzir a burocracia e os custos de conformidade para empresas de todos os portes. A transição será gradual, com implementação completa prevista para 2033.</p><p>Setores como saúde, educação e alimentos da cesta básica terão alíquotas reduzidas ou zeradas, beneficiando principalmente a população de menor renda.</p><p>Economistas avaliam que a reforma pode impulsionar o PIB em até 2 pontos percentuais na próxima década, ao melhorar o ambiente de negócios e atrair investimentos.</p>',
 '2026-04-18 09:30:00', 1, 445, 'Redação Política'),

(12, 'Festival de música reúne 200 mil pessoas e celebra diversidade cultural brasileira',
 5, 9,
 '<p>O maior festival de música do Brasil reuniu mais de 200 mil pessoas durante quatro dias de programação intensa, celebrando a rica diversidade musical do país. O evento contou com palcos dedicados a diferentes gêneros, do samba ao sertanejo, do funk ao rock.</p><p>Artistas consagrados e novos talentos dividiram os palcos, proporcionando ao público uma experiência musical única. A curadoria priorizou a representatividade regional, trazendo artistas de todos os estados brasileiros.</p><p>O festival também se destacou pela sustentabilidade, com uso de energia solar, copos reutilizáveis e compensação de carbono. A organização plantou 10 mil árvores como parte de seu compromisso ambiental.</p><p>O impacto econômico do evento na cidade-sede foi estimado em R$ 300 milhões, gerando mais de 15 mil empregos temporários.</p>',
 '2026-04-17 20:00:00', 1, 278, 'Editor de Cultura');

-- =====================================================
-- Tabela de Páginas (Sobre Nós, Contato, etc.)
-- =====================================================
CREATE TABLE IF NOT EXISTS tblpages (
  id int(11) NOT NULL AUTO_INCREMENT,
  PageName varchar(200) NOT NULL,
  PageTitle varchar(300) NOT NULL,
  Description longtext NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO tblpages (PageName, PageTitle, Description) VALUES
('aboutus', 'Sobre o Brasil Notícias',
 '<p>O <strong>Brasil Notícias</strong> é um portal de informação comprometido com a verdade e a transparência. Fundado com o objetivo de levar notícias relevantes e confiáveis a todos os brasileiros, cobrimos os principais acontecimentos do país e do mundo.</p><p>Nossa equipe é formada por jornalistas experientes e dedicados, que trabalham diariamente para trazer reportagens aprofundadas, análises criteriosas e informações verificadas.</p><p><strong>Nossa Missão:</strong> Informar com responsabilidade, contribuindo para uma sociedade mais bem informada e consciente.</p><p><strong>Nossos Valores:</strong></p><ul><li>Verdade e precisão na apuração</li><li>Independência editorial</li><li>Compromisso com o interesse público</li><li>Respeito à diversidade</li><li>Transparência em nossas práticas</li></ul><p>Estamos presentes em todas as plataformas digitais para que você possa se manter informado onde e quando quiser.</p>'),
('contactus', 'Fale Conosco',
 '<p>Entre em contato com a equipe do <strong>Brasil Notícias</strong>. Estamos sempre abertos a sugestões, críticas e colaborações.</p><p><strong>Redação:</strong><br>E-mail: redacao@brasilnoticias.com.br<br>Telefone: (11) 3000-0000</p><p><strong>Comercial:</strong><br>E-mail: comercial@brasilnoticias.com.br<br>Telefone: (11) 3000-0001</p><p><strong>Endereço:</strong><br>Av. Paulista, 1000 - Bela Vista<br>São Paulo - SP, 01310-100</p><p><strong>Horário de Funcionamento:</strong><br>Segunda a Sexta: 8h às 20h<br>Sábados e Domingos: 9h às 17h</p><p>Siga-nos nas redes sociais para acompanhar todas as notícias em tempo real!</p>');

-- =====================================================
-- Tabela de Comentários
-- =====================================================
CREATE TABLE IF NOT EXISTS tblcomments (
  id int(11) NOT NULL AUTO_INCREMENT,
  postId int(11) NOT NULL,
  name varchar(200) NOT NULL,
  email varchar(200) NOT NULL,
  comment text NOT NULL,
  postingDate timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  status int(1) DEFAULT 0,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- Tabela de Admins
-- =====================================================
CREATE TABLE IF NOT EXISTS tbladmin (
  id int(11) NOT NULL AUTO_INCREMENT,
  AdminUserName varchar(200) NOT NULL,
  AdminPassword varchar(200) NOT NULL,
  AdminEmailId varchar(200) NOT NULL,
  Is_Active int(1) DEFAULT 1,
  CreationDate timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UpdationDate timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO tbladmin (AdminUserName, AdminPassword, AdminEmailId) VALUES
('admin', MD5('admin123'), 'admin@brasilnoticias.com.br');
