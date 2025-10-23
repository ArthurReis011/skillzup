<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SkillzUp - Aula</title> 
    
    <link rel="stylesheet" href="style_3.css" /> 
    
    <style>
        body {
            background-color: #2A2141; /* Fundo escuro */
            color: #FFFFFF;
        }
        .video-player-container {
            width: 90%;
            max-width: 1000px;
            margin: 30px auto; /* Espaçamento do topo e centralizado */
            background-color: #3E3355; /* Fundo do card */
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }
        
        video {
            width: 100%;
            border-radius: 8px;
            background-color: #000;
        }
        
        .video-details h1 {
            color: #8A42DB; /* Roxo principal */
            margin-top: 15px;
            margin-bottom: 10px;
        }
        
        .video-details p {
            font-size: 1.1em;
            color: #C4B4E0; /* Roxo claro */
            line-height: 1.6;
        }
    </style>
</head>
<body>

<?php 
    // 1. Inclui o menu/cabeçalho
    include 'header.php'; 
?>

    <main class="video-player-container">
        
        <video id="videoPlayer" controls autoplay>
            Seu navegador não suporta o player de vídeo.
        </video>
        
        <div class="video-details">
            <h1 id="videoTitle">Carregando...</h1>
            <p id="videoDesc">Carregando...</p>
        </div>
        
    </main>

    <script src="script.js"></script>

    <script>
        // Executa quando a página termina de carregar
        document.addEventListener('DOMContentLoaded', () => {
            // Pega os parâmetros da URL (ex: ?v=video.mp4&t=Titulo)
            const params = new URLSearchParams(window.location.search);
            
            const videoPath = params.get('v'); // Pega o 'v' (caminho do vídeo)
            const videoTitle = params.get('t'); // Pega o 't' (título)
            const videoDesc = params.get('d');  // Pega o 'd' (descrição)

            if (videoPath) {
                // Encontra os elementos na página
                const player = document.getElementById('videoPlayer');
                const titleEl = document.getElementById('videoTitle');
                const descEl = document.getElementById('videoDesc');

                // Atualiza o HTML com as informações da URL
                player.src = videoPath;
                titleEl.textContent = videoTitle;
                descEl.textContent = videoDesc;
                
                // Atualiza o título da aba do navegador
                document.title = videoTitle + " - SkillzUp";
                
            } else {
                // Se não encontrar parâmetros, exibe um erro
                document.getElementById('videoTitle').textContent = "Erro";
                document.getElementById('videoDesc').textContent = "Vídeo não encontrado. Por favor, volte à lista de aulas.";
            }
        });
    </script>
    
</body>
</html>