<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index_4.html");
    exit();
}
include 'db.php';

$usuario_id = $_SESSION['usuario_id'];
$curso_id = isset($_GET['curso_id']) ? intval($_GET['curso_id']) : 0;

if ($curso_id === 0) {
    die("ID de curso inválido.");
}

// Verifica se já não existe uma inscrição (mesmo que pendente)
$stmt = $conn->prepare("SELECT id FROM inscricoes WHERE usuario_id = ? AND curso_id = ?");
$stmt->bind_param("ii", $usuario_id, $curso_id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    // Se já existe, apenas redireciona de volta para a página do curso
    header("Location: curso.php?id=" . $curso_id);
    exit();
}

// Insere a nova inscrição com status 'ativa' (simulando um curso gratuito)
$stmt = $conn->prepare("INSERT INTO inscricoes (usuario_id, curso_id, status) VALUES (?, ?, 'ativa')");
$stmt->bind_param("ii", $usuario_id, $curso_id);

if ($stmt->execute()) {
    // Sucesso! Redireciona para a página do curso, onde agora o conteúdo estará visível
    header("Location: curso.php?id=" . $curso_id . "&status=inscrito");
    exit();
} else {
    echo "Erro ao realizar inscrição: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>