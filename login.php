<?php
// Inicia a sessão
session_start();

// Conexão com o banco de dados (você já deve ter isso no seu arquivo db.php)
include 'db.php'; 

// Pega os dados do formulário
$email = $_POST['email'];
$senha = $_POST['senha'];

// --- Validação no Banco de Dados ---
// Prepara a consulta para buscar o usuário pelo e-mail
$stmt = $pdo->prepare("SELECT id, nome, senha FROM usuarios WHERE email = ?");
$stmt->execute([$email]);
$usuario = $stmt->fetch();

// Verifica se o usuário existe E se a senha está correta
// Estou usando password_verify(), que é a forma segura.
// Você precisa salvar as senhas com password_hash() no seu register.php
if ($usuario && password_verify($senha, $usuario['senha'])) {
    
    // Deu certo! A senha bate.
    // Guarda o nome do usuário na sessão.
    $_SESSION['usuario_id'] = $usuario['id']; // Guarda o ID também, é útil
    $_SESSION['nome_usuario'] = $usuario['nome'];

    // Redireciona para a página de aulas (ou para a inicial)
    header("Location: aulas.php");
    exit();
} else {
    // Login falhou
    header("Location: index_4.html?erro=1");
    exit();
}
?>