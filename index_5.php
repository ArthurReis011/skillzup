<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SkillzUp - Aulas</title>
    <link rel="stylesheet" href="style_3.css" /> 
</head>
<body>
<?php 
        // include 'header.php'; 
    ?>
    <header class="navbar">
        <div class="logo">
            <img src="Logo.png" alt="Logo SkillzUp" />
        </div>
        <div class="nav-links">
      <div class="nav-links">
        <a href="index.php" data-page="index.php">Início</a>
  <a href="index_2.php" data-page="index_2.php">Sobre</a>
  <a href="index_3.php" data-page="index_3.php">Assinatura</a>
  <a href="index_5.php" data-page="index_5.php">Aulas</a>
</div>

    </div>
<button class="login-btn" onclick="location.href='index_4.php'">
            Entrar/Cadastrar
        </button>
    </header>

    <main>
        <div class="search-container">
            <input type="text" id="searchInput" placeholder="🔍 Buscar vídeo..." />
        </div>

        <section class="videos-list" id="videoList">
            <div class="video-card" onclick="abrirVideo('EQUAÇÃO DO 1º GRAU (1).mp4', 'Equações do 1º Grau', 'Aprenda a resolver equações simples passo a passo.')">
                <img src="Equações1grau.png" alt="Thumbnail para Equações do 1º Grau">
                <div class="video-info">
                    <h3>Equações do 1º Grau</h3>
                    <p>Aprenda a resolver equações simples passo a passo.</p>
                </div>
            </div>

            <div class="video-card" onclick="abrirVideo('videoplayback.mp4', 'Revolução Francesa', 'Um resumo sobre os principais eventos da Revolução Francesa.')">
                <img src="RevoluçãoFrancesa.png" alt="Thumbnail para Revolução Francesa">
                <div class="video-info">
                    <h3>Revolução Francesa</h3>
                    <p>Um resumo sobre os principais eventos da Revolução Francesa.</p>
                </div>
            </div>
        </section>
    </main>

    <aside id="chatContainer" class="chat-container">
        <div class="chat-header" onclick="toggleChat()">
            💬 Chat IA
            <button id="minimizeBtn">–</button> 
        </div>
        <div class="chat-body" id="chatBody"></div>
        <div class="chat-input-area">
            <input type="text" id="userInput" placeholder="Digite sua pergunta..." />
            <button onclick="sendMessage()">Enviar</button>
        </div>
    </aside>

    <script src="script.js"></script> 
</body>
</html>
