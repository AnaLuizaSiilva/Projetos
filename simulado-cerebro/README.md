# Simulado Educacional - Aqui Dentro: Guia para descobrir o cérebro

Sistema web interativo de simulado educacional baseado no livro **"Aqui dentro: Guia para descobrir o cérebro"**. O sistema apresenta perguntas de múltipla escolha sobre neurociência com correção automática, feedback imediato e painel administrativo completo.

## Tecnologias Utilizadas

- **HTML5** - Estrutura das páginas
- **CSS3** - Estilização personalizada com tema cerebral
- **Bootstrap 5** - Framework CSS responsivo
- **JavaScript** - Lógica do simulado e interatividade
- **PHP 8** - Backend e APIs REST
- **MySQL 8** - Banco de dados relacional

## Funcionalidades

### Simulado (Público)
- 15 perguntas de múltipla escolha sobre o cérebro
- Validação automática de respostas
- Feedback imediato com explicações ao errar
- Navegação entre perguntas (avançar/voltar)
- Cronômetro de tempo
- Cálculo de pontuação final com gráfico circular
- Opção de refazer o simulado
- Interface moderna com tema neural (roxo/azul/rosa)
- Design responsivo (mobile e desktop)

### Painel Administrativo
- Login seguro com email e senha (hash bcrypt)
- Dashboard com estatísticas gerais
- CRUD completo de perguntas e alternativas
- Visualização do histórico de resultados
- Interface administrativa moderna

## Estrutura do Projeto

```
simulado-cerebro/
├── index.html              # Página principal do simulado
├── setup.php               # Script de configuração do banco
├── README.md               # Documentação
├── css/
│   └── style.css           # Estilos do simulado
├── js/
│   └── app.js              # JavaScript do simulado
├── php/
│   ├── config.php          # Configuração do banco
│   ├── perguntas.php       # API - listar perguntas
│   ├── verificar.php       # API - verificar respostas
│   └── salvar_resultado.php # API - salvar resultados
├── sql/
│   ├── schema.sql          # Estrutura do banco de dados
│   └── seed.sql            # Dados iniciais (perguntas e admin)
└── admin/
    ├── login.php           # Página de login admin
    ├── logout.php          # Logout
    ├── index.php           # Dashboard admin
    ├── perguntas.php       # Gerenciar perguntas
    ├── resultados.php      # Ver resultados
    ├── css/
    │   └── admin.css       # Estilos do admin
    └── php/
        ├── auth.php        # Autenticação
        ├── api_perguntas.php  # API CRUD perguntas
        └── api_resultados.php # API resultados
```

## Instalação e Configuração

### Pré-requisitos
- PHP 8.0+
- MySQL 8.0+
- Extensões PHP: `pdo_mysql`, `json`, `mbstring`

### Passo a passo

1. **Clone o repositório:**
   ```bash
   git clone https://github.com/AnaLuizaSiilva/Projetos.git
   cd Projetos/simulado-cerebro
   ```

2. **Inicie o MySQL:**
   ```bash
   sudo service mysql start
   ```

3. **Execute o script de configuração:**
   ```bash
   php setup.php
   ```

4. **Inicie o servidor PHP:**
   ```bash
   php -S localhost:8000
   ```

5. **Acesse no navegador:**
   - Simulado: `http://localhost:8000/`
   - Admin: `http://localhost:8000/admin/login.php`

### Credenciais padrão do admin
- **Email:** admin@simulado.com
- **Senha:** admin123

> **Importante:** Altere a senha padrão após o primeiro acesso.

## Banco de Dados

### Tabelas
- **perguntas** - Perguntas do simulado com explicações
- **alternativas** - Alternativas de cada pergunta (com marcação da correta)
- **resultados** - Histórico de simulados realizados
- **admin_users** - Usuários administradores

## Screenshots

O sistema utiliza uma interface moderna com gradientes em tons de roxo, azul e rosa, remetendo ao tema neural/cerebral. O design é totalmente responsivo e adaptável a dispositivos móveis.
