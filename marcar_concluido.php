<?php
session_start();
header('Content-Type: application/json'); // Define o tipo de resposta como JSON

if (!isset($_SESSION['usuario_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Acesso não autorizado.']);
    exit();
}

include 'db.php';

$usuario_id = $_SESSION['usuario_id'];
$aula_id = isset($_POST['aula_id']) ? intval($_POST['aula_id']) : 0;

if ($aula_id === 0) {
    echo json_encode(['success' => false, 'message' => 'ID da aula inválido.']);
    exit();
}

// Verifica se já existe um registro de progresso para esta aula
$stmt = $conn->prepare("SELECT id FROM progresso WHERE usuario_id = ? AND aula_id = ?");
$stmt->bind_param("ii", $usuario_id, $aula_id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    // Se existe, atualiza para concluído
    $stmt_update = $conn->prepare("UPDATE progresso SET concluido = TRUE WHERE usuario_id = ? AND aula_id = ?");
    $stmt_update->bind_param("ii", $usuario_id, $aula_id);
    $success = $stmt_update->execute();
    $stmt_update->close();
} else {
    // Se não existe, insere um novo registro como concluído
    $stmt_insert = $conn->prepare("INSERT INTO progresso (usuario_id, aula_id, concluido) VALUES (?, ?, TRUE)");
    $stmt_insert->bind_param("ii", $usuario_id, $aula_id);
    $success = $stmt_insert->execute();
    $stmt_insert->close();
}

if ($success) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Erro ao salvar o progresso.']);
}

$stmt->close();
$conn->close();
?>