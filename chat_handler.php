<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['resposta' => 'Acesso não autorizado.']);
    exit();
}

include 'db.php';

$usuario_id = $_SESSION['usuario_id'];
$aula_id = isset($_POST['aula_id']) ? intval($_POST['aula_id']) : 0;
$mensagem = trim($_POST['mensagem'] ?? '');

if ($aula_id === 0 || empty($mensagem)) {
    echo json_encode(['resposta' => 'Dados inválidos.']);
    exit();
}

// --- Simulação de resposta da IA ---
// Em um sistema real, aqui você chamaria uma API de IA (como a do Gemini)
$resposta_ia = "Olá! Sou a IA da SkillzUp. Recebi sua pergunta sobre: '{$mensagem}'. Ainda estou em desenvolvimento, mas em breve poderei te ajudar com dúvidas complexas sobre o conteúdo desta aula!";

// Salva a pergunta e a resposta no banco de dados
$stmt = $conn->prepare("INSERT INTO chat (usuario_id, aula_id, mensagem, resposta_ia) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iiss", $usuario_id, $aula_id, $mensagem, $resposta_ia);

if ($stmt->execute()) {
    echo json_encode(['resposta' => $resposta_ia]);
} else {
    echo json_encode(['resposta' => 'Desculpe, não consegui processar sua pergunta agora.']);
}

$stmt->close();
$conn->close();
?>