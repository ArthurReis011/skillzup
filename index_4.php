<?php
    // Este arquivo é processado como PHP, como solicitado.
    // Toda a lógica de login/cadastro abaixo é feita com JavaScript (localStorage).
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login - SkillzUp</title>
    
    <style>
        /* Cores da SkillzUp */
        :root {
            --primary-color: #8A42DB;      /* Roxo vibrante principal */
            --secondary-color: #C4B4E0;    /* Roxo claro para textos secundários */
            --background-color: #2A2141;   /* Roxo escuro do fundo */
            --card-background: #3E3355;    /* Roxo um pouco mais claro para o card */
            --text-color: #FFFFFF;         /* Texto branco */
            --input-border-color: #5A4B78; /* Cor da borda para inputs */
            --shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        /* Estilos Globais */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--background-color);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: var(--text-color);
        }

        /* Seção Principal */
        .login-section {
            width: 100%;
            max-width: 380px;
            padding: 20px;
            box-sizing: border-box;
        }

        /* Container do Formulário */
        .login-container {
            background: var(--card-background);
            padding: 30px;
            border-radius: 8px;
            box-shadow: var(--shadow);
            text-align: center;
        }

        /* Avatar */
        .avatar-wrapper {
            margin-bottom: 20px;
        }
        .avatar-wrapper img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary-color);
        }
        
        /* ESTILO: Container de Status Logado */
        .logged-in-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
            padding: 20px 0;
            border-top: 1px solid var(--input-border-color);
        }
        .logged-in-text {
            font-size: 1.2em;
            color: var(--primary-color);
            font-weight: bold;
        }
        .btn-logout {
            background-color: #B53535; /* Vermelho para Deslogar */
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9em;
            transition: background-color 0.2s ease;
        }
        .btn-logout:hover {
            background-color: #8C2A2A;
        }

        /* Formulários */
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
            transition: opacity 0.3s ease-in-out, transform 0.3s ease-in-out;
        }

        /* Classes de Visibilidade */
        .hidden {
            opacity: 0;
            max-height: 0;
            overflow: hidden;
            position: absolute;
            pointer-events: none;
            padding: 0;
            margin: 0;
        }
        .visible {
            opacity: 1;
            max-height: 800px;
            position: relative;
            pointer-events: all;
        }
        .login-container > div.visible {
            position: relative; 
            padding: inherit;
            margin: inherit;
        }

        /* Títulos */
        h1 {
            margin-top: 0;
            margin-bottom: 20px;
            color: var(--primary-color);
            font-size: 1.8em;
            font-weight: bold;
        }

        /* Labels */
        label {
            text-align: left;
            font-weight: normal;
            margin-bottom: -5px;
            font-size: 0.9em;
            color: var(--secondary-color);
        }

        /* Inputs */
        input[type="email"],
        input[type="password"],
        input[type="text"] {
            padding: 10px;
            border: 1px solid var(--input-border-color);
            border-radius: 4px;
            font-size: 1em;
            box-sizing: border-box;
            width: 100%;
            transition: border-color 0.2s;
            background-color: transparent;
            color: var(--text-color);
        }
        input::placeholder {
            color: var(--secondary-color);
            opacity: 0.7;
        }
        input:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 0.2rem rgba(138, 66, 219, 0.25);
        }

        /* Botão */
        .btn-login {
            background-color: var(--primary-color);
            color: white;
            padding: 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1em;
            font-weight: bold;
            margin-top: 15px;
            transition: background-color 0.2s ease;
        }
        .btn-login:hover {
            background-color: #7035B5;
        }

        /* Texto de Cadastro/Login */
        .signup-text {
            margin-top: 15px;
            font-size: 0.85em;
            color: var(--secondary-color);
        }
        .signup-text a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: bold;
            transition: color 0.2s;
        }
        .signup-text a:hover {
            color: #A569F1;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <section class="login-section">
        <div class="login-container">
            <div class="avatar-wrapper">
                <img src="usuário.png" alt="Usuário">
            </div>

            <form id="loginForm" class="visible">
                <h1>Entrar</h1>
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" placeholder="aluno@skillzup.com" required>

                <label for="senha">Sua senha</label>
                <input type="password" id="senha" name="senha" placeholder="••••••••" required>
                
                <button type="submit" class="btn-login">ENTRAR</button>
                <p class="signup-text">
                    Ainda não tem uma conta? <a href="#" id="showSignup">cadastrar-se</a>
                </p>
            </form>

            <form id="signupForm" class="hidden">
                <h1>Cadastrar</h1>
                <label for="usuario">Nome de usuário</label>
                <input type="text" id="usuario" name="nome" placeholder="Seu nome de usuário" required>

                <label for="emailCadastro">Seu e-mail</label>
                <input type="email" id="emailCadastro" name="email" placeholder="exemplo@gmail.com" required>

                <label for="senhaCadastro">Senha</label>
                <input type="password" id="senhaCadastro" name="senha" placeholder="••••••••" required>

                <label for="confirmarSenha">Confirmar senha</label>
                <input type="password" id="confirmarSenha" name="confirmar_senha" placeholder="••••••••" required>

                <button type="submit" class="btn-login">CRIAR CONTA</button>

                <p class="signup-text">
                    Já tem uma conta? <a href="#" id="showLogin">fazer login</a>
                </p>
            </form>
        </div>
    </section>

    <script>
    // Seleção de todos os elementos necessários
    const loginForm = document.getElementById('loginForm');
    const signupForm = document.getElementById('signupForm');
    const showSignup = document.getElementById('showSignup');
    const showLogin = document.getElementById('showLogin');
    
    // CAMPOS DE CADASTRO
    const usuarioInput = document.getElementById('usuario');
    const senhaCadastroInput = document.getElementById('senhaCadastro');
    const confirmarSenhaInput = document.getElementById('confirmarSenha');
    
    // VARIÁVEL DA PÁGINA PRINCIPAL
    const HOME_PAGE = 'index.php'; // Sua página principal

    // Função para alternar entre os formulários
    const toggleForms = (formToShow, formToHide) => {
        if (formToHide) {
            formToHide.classList.remove('visible');
            formToHide.classList.add('hidden');
        }
        
        setTimeout(() => {
            formToShow.classList.remove('hidden');
            formToShow.classList.add('visible');
        }, 300); 
    };

    // Função para salvar o usuário e redirecionar
    function loginUser(userName) {
        // Validação simples para não salvar nome em branco
        if (!userName || userName.trim() === "") {
            alert('Nome de usuário inválido.');
            return;
        }

        try {
            // **AÇÃO MAIS IMPORTANTE: SALVAR O NOME**
            localStorage.setItem('userName', userName);
            
            // Avisa o usuário e redireciona
            alert(`✅ Sucesso! Bem-vindo(a), ${userName}! Redirecionando...`);
            window.location.href = HOME_PAGE;

        } catch (error) {
            alert('Ocorreu um erro ao salvar seu login. Tente novamente.');
            console.error("Erro ao salvar no localStorage:", error);
        }
    }

    // --- LÓGICA DE SUBMISSÃO PARA CADASTRO ---
    signupForm.addEventListener('submit', (e) => {
        e.preventDefault(); // Impede o envio do formulário
        
        const senha = senhaCadastroInput.value;
        const confirmacao = confirmarSenhaInput.value;

        // 1. Validação de Senhas
        if (senha !== confirmacao) {
            alert('🚨 Erro: As senhas digitadas não coincidem. Tente novamente!');
            confirmarSenhaInput.value = ''; 
            confirmarSenhaInput.focus();
            return;
        }

        // 2. Pega o nome do usuário
        const nomeUsuario = usuarioInput.value;

        // 3. Validação do nome
        if (!nomeUsuario || nomeUsuario.trim() === "") {
            alert('🚨 Erro: Por favor, preencha o campo "Nome de usuário".');
            usuarioInput.focus();
            return;
        }
        
        // 4. Salva e redireciona
        loginUser(nomeUsuario);
    });

    // --- LÓGICA DE SUBMISSÃO PARA LOGIN ---
    loginForm.addEventListener('submit', (e) => {
        e.preventDefault(); // Impede o envio do formulário
        
        const emailLogin = document.getElementById('email').value;
        let nomeSimulado = "Usuário"; // Nome padrão caso a lógica falhe

        // Tenta pegar o nome a partir do e-mail de forma segura
        if (emailLogin && emailLogin.includes('@')) {
            // Pega o texto antes do @
            nomeSimulado = emailLogin.substring(0, emailLogin.indexOf('@'));
        } else if (emailLogin && emailLogin.trim().length > 0) {
            // Se não tiver @, usa o que foi digitado
            nomeSimulado = emailLogin.trim();
        }
        
        // Capitaliza a primeira letra (deixa o nome mais bonito)
        if (nomeSimulado.length > 0) {
            nomeSimulado = nomeSimulado.charAt(0).toUpperCase() + nomeSimulado.slice(1);
        }
        
        // 2. Salva e redireciona
        loginUser(nomeSimulado);
    });

    // --- EVENTOS PARA ALTERNAR OS FORMS ---
    showSignup.addEventListener('click', (e) => {
        e.preventDefault();
        toggleForms(signupForm, loginForm);
    });

    showLogin.addEventListener('click', (e) => {
        e.preventDefault();
        toggleForms(loginForm, signupForm);
    });
    </script>
    
</body>
</html>