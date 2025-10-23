<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index_4.html");
    exit();
}
include 'db.php';

// Pega o ID do curso da URL (ex: curso.php?id=1)
$curso_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($curso_id === 0) {
    die("Curso não encontrado.");
}
$usuario_id = $_SESSION['usuario_id'];

// --- 1. Busca os detalhes do curso ---
$stmt = $conn->prepare("SELECT c.titulo, c.descricao, u.nome AS professor_nome 
                        FROM cursos c 
                        JOIN usuarios u ON c.professor_id = u.id 
                        WHERE c.id = ? AND c.status = 'ativo'");
$stmt->bind_param("i", $curso_id);
$stmt->execute();
$result_curso = $stmt->get_result();
if ($result_curso->num_rows === 0) {
    die("Curso não encontrado ou inativo.");
}
$curso = $result_curso->fetch_assoc();

// --- 2. Verifica se o usuário está inscrito ---
$stmt_inscricao = $conn->prepare("SELECT id FROM inscricoes WHERE usuario_id = ? AND curso_id = ? AND status = 'ativa'");
$stmt_inscricao->bind_param("ii", $usuario_id, $curso_id);
$stmt_inscricao->execute();
$result_inscricao = $stmt_inscricao->get_result();
$is_inscrito = $result_inscricao->num_rows > 0;

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($curso['titulo']); ?> - SkillzUp</title>
    <link rel="stylesheet" href="style.css"> 
    <style>
        .curso-container { padding: 2rem; max-width: 900px; margin: auto; }
        .modulo { background-color: #f4f4f4; border-radius: 8px; margin-bottom: 20px; padding: 20px; }
        .modulo h3 { margin-top: 0; }
        .lista-aulas { list-style: none; padding: 0; }
        .lista-aulas li { padding: 10px; border-bottom: 1px solid #ddd; }
        .lista-aulas li a { text-decoration: none; color: #333; font-weight: bold; }
        .lista-aulas li a:hover { color: #007bff; }
        .btn-inscrever { display: inline-block; background: #28a745; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; margin-top: 20px; }
    </style>
</head>
<body>
    <?php include 'navbar.php'; // Recomendo criar um navbar reutilizável ?>

    <div class="curso-container">
        <h1><?php echo htmlspecialchars($curso['titulo']); ?></h1>
        <p><strong>Professor:</strong> <?php echo htmlspecialchars($curso['professor_nome']); ?></p>
        <p><?php echo nl2br(htmlspecialchars($curso['descricao'])); ?></p>
        
        <hr>

        <?php if (!$is_inscrito): ?>
            <h2>Inscreva-se para ter acesso</h2>
            <p>Tenha acesso a todas as aulas e materiais deste curso.</p>
            <a href="inscrever.php?curso_id=<?php echo $curso_id; ?>" class="btn-inscrever">Inscrever-se Agora</a>
        <?php else: ?>
            <h2>Conteúdo do Curso</h2>
            <?php
            // --- 3. Busca os módulos e aulas do curso ---
            $stmt_modulos = $conn->prepare("SELECT id, titulo FROM modulos WHERE curso_id = ? ORDER BY ordem");
            $stmt_modulos->bind_param("i", $curso_id);
            $stmt_modulos->execute();
            $result_modulos = $stmt_modulos->get_result();

            if ($result_modulos->num_rows > 0) {
                while ($modulo = $result_modulos->fetch_assoc()) {
            ?>
                    <div class="modulo">
                        <h3><?php echo htmlspecialchars($modulo['titulo']); ?></h3>
                        <ul class="lista-aulas">
                            <?php
                            $stmt_aulas = $conn->prepare("SELECT id, titulo FROM aulas WHERE modulo_id = ? ORDER BY ordem");
                            $stmt_aulas->bind_param("i", $modulo['id']);
                            $stmt_aulas->execute();
                            $result_aulas = $stmt_aulas->get_result();
                            while ($aula = $result_aulas->fetch_assoc()) {
                            ?>
                                <li>
                                    <a href="aula.php?id=<?php echo $aula['id']; ?>">▶️ <?php echo htmlspecialchars($aula['titulo']); ?></a>
                                </li>
                            <?php } $stmt_aulas->close(); ?>
                        </ul>
                    </div>
            <?php
                }
            } else {
                echo "<p>Nenhum módulo encontrado para este curso.</p>";
            }
            $stmt_modulos->close();
            ?>
        <?php endif; ?>
    </div>
    <?php $conn->close(); ?>
</body>
</html>