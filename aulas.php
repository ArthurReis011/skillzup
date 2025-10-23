<?php
session_start();
// Se o usuário não estiver logado, redireciona para a página de login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index_4.html");
    exit();
}
include 'db.php'; // Inclui a conexão
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SkillzUp - Aulas</title>
    <link rel="stylesheet" href="style_3.css" /> 
</head>
<body>
    <header class="navbar">
        <div class="logo">
            <img src="Logo.png" alt="Logo SkillzUp" />
        </div>
        <div class="nav-links">
            <a href="index.html">Início</a>
            <a href="index_2.html">Sobre</a>
            <a href="index_3.html">Assinatura</a>
            <a href="aulas.php" class="active-page">Aulas</a>
        </div>
        <div class="user-info">
            <span>Olá, <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?>!</span>
            <a href="logout.php" class="logout-btn">Sair</a>
        </div>
    </header>

    <main>
        <div class="search-container">
            <input type="text" id="searchInput" placeholder="🔍 Buscar curso..." />
        </div>

        <section class="videos-list" id="videoList">
            <?php
            // Busca todos os cursos ativos no banco de dados
            $sql = "SELECT c.id, c.titulo, c.descricao, u.nome AS professor_nome 
                    FROM cursos c 
                    JOIN usuarios u ON c.professor_id = u.id 
                    WHERE c.status = 'ativo'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                // Loop para exibir cada curso como um card
                while($curso = $result->fetch_assoc()) {
                    // Você pode adicionar uma imagem padrão ou ter um campo para imagem no banco
                    $thumbnail = strtolower(str_replace(' ', '', $curso['titulo'])) . '.png';
            ?>
                    <div class="video-card" onclick="location.href='curso.php?id=<?php echo $curso['id']; ?>'">
                        <img src="<?php echo htmlspecialchars($thumbnail); ?>" alt="Thumbnail para <?php echo htmlspecialchars($curso['titulo']); ?>">
                        <div class="video-info">
                            <h3><?php echo htmlspecialchars($curso['titulo']); ?></h3>
                            <p><?php echo htmlspecialchars($curso['descricao']); ?></p>
                            <small>Professor: <?php echo htmlspecialchars($curso['professor_nome']); ?></small>
                        </div>
                    </div>
            <?php
                }
            } else {
                echo "<p>Nenhum curso disponível no momento.</p>";
            }
            $conn->close();
            ?>
        </section>
    </main>
    
    </body>
</html>