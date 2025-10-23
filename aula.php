<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index_4.html");
    exit();
}
include 'db.php';

$aula_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($aula_id === 0) { die("Aula não encontrada."); }
$usuario_id = $_SESSION['usuario_id'];

// --- 1. Busca os detalhes da aula e do curso ---
// Esta query complexa verifica se o usuário tem permissão para ver a aula
$sql = "
    SELECT a.titulo, a.descricao, a.url_video, c.id AS curso_id
    FROM aulas a
    JOIN modulos m ON a.modulo_id = m.id
    JOIN cursos c ON m.curso_id = c.id
    JOIN inscricoes i ON c.id = i.curso_id
    WHERE a.id = ? AND i.usuario_id = ? AND i.status = 'ativa'
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $aula_id, $usuario_id);
$stmt->execute();
$result_aula = $stmt->get_result();

if ($result_aula->num_rows === 0) {
    die("Acesso negado. Você não está inscrito neste curso ou a aula não existe.");
}
$aula = $result_aula->fetch_assoc();

// Verifica se a aula já foi concluída
$stmt_progresso = $conn->prepare("SELECT concluido FROM progresso WHERE usuario_id = ? AND aula_id = ?");
$stmt_progresso->bind_param("ii", $usuario_id, $aula_id);
$stmt_progresso->execute();
$result_progresso = $stmt_progresso->get_result();
$is_concluido = ($result_progresso->num_rows > 0 && $result_progresso->fetch_assoc()['concluido']);

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($aula['titulo']); ?> - SkillzUp</title>
    <link rel="stylesheet" href="style_aula.css"> </head>
<body>
    <div class="main-container">
        <div class="video-content">
            <header>
                <h1><?php echo htmlspecialchars($aula['titulo']); ?></h1>
                <a href="curso.php?id=<?php echo $aula['curso_id']; ?>">Voltar para o curso</a>
            </header>
            
            <div class="video-player">
                <video controls width="100%">
                    <source src="<?php echo htmlspecialchars($aula['url_video']); ?>" type="video/mp4">
                    Seu navegador não suporta o player de vídeo.
                </video>
            </div>
            
            <div class="aula-info">
                <p><?php echo nl2br(htmlspecialchars($aula['descricao'])); ?></p>
                <button id="btnConcluir" <?php if($is_concluido) echo 'disabled'; ?>>
                    <?php echo $is_concluido ? 'Aula Concluída' : 'Marcar como Concluída'; ?>
                </button>
            </div>
        </div>

        <aside class="chat-container">
            <div class="chat-header">💬 Chat IA</div>
            <div class="chat-body" id="chatBody">
                </div>
            <div class="chat-input-area">
                <input type="text" id="userInput" placeholder="Tire sua dúvida..." />
                <button onclick="sendMessage()">Enviar</button>
            </div>
        </aside>
    </div>

    <script>
    // --- Lógica para Marcar como Concluído (AJAX) ---
    document.getElementById('btnConcluir').addEventListener('click', function() {
        const aulaId = <?php echo $aula_id; ?>;
        fetch('marcar_concluido.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'aula_id=' + aulaId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                this.textContent = 'Aula Concluída';
                this.disabled = true;
            } else {
                alert('Erro: ' + data.message);
            }
        });
    });

    // --- Lógica do Chat (AJAX) ---
    const chatBody = document.getElementById('chatBody');
    const userInput = document.getElementById('userInput');

    function sendMessage() {
        const message = userInput.value.trim();
        if (message === '') return;

        // Adiciona a mensagem do usuário ao chat
        chatBody.innerHTML += `<div class="chat-message user"><p>${message}</p></div>`;
        userInput.value = '';
        chatBody.scrollTop = chatBody.scrollHeight;

        // Envia a mensagem para o backend
        fetch('chat_handler.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `aula_id=<?php echo $aula_id; ?>&mensagem=${encodeURIComponent(message)}`
        })
        .then(response => response.json())
        .then(data => {
            // Adiciona a resposta da "IA"
            chatBody.innerHTML += `<div class="chat-message ia"><p>${data.resposta}</p></div>`;
            chatBody.scrollTop = chatBody.scrollHeight;
        });
    }
    </script>
</body>
</html>