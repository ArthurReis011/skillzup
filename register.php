<?php
session_start();
include 'db.php'; // Inclui a conexão com o banco

// Verifica se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Pega os dados do formulário
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];

    // Validação simples (em um projeto real, adicione mais validações)
    if (empty($nome) || empty($email) || empty($senha)) {
        die("Por favor, preencha todos os campos.");
    }

    // Verifica se o e-mail já existe no banco
    $stmt_check = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt_check->bind_param("s", $email);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();
    if ($result_check->num_rows > 0) {
        die("Este e-mail já está cadastrado.");
    }
    $stmt_check->close();

    // Criptografa a senha
    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

    // Insere o novo usuário no banco de dados
    $stmt_insert = $conn->prepare("INSERT INTO usuarios (nome, email, senha, tipo) VALUES (?, ?, ?, 'aluno')");
    $stmt_insert->bind_param("sss", $nome, $email, $senha_hash);

    if ($stmt_insert->execute()) {
        // Se o cadastro for bem-sucedido, inicia a sessão (login automático)
        $_SESSION['usuario_id'] = $stmt_insert->insert_id;
        $_SESSION['usuario_nome'] = $nome;

        // --- ALTERAÇÃO PRINCIPAL ---
        // Redireciona para a página principal de aulas, e não para uma aula específica
        header("Location: aulas.php");
        exit(); // Finaliza o script para garantir o redirecionamento

    } else {
        // Se der erro, exibe uma mensagem
        echo "Erro ao registrar. Por favor, tente novamente.";
    }
    $stmt_insert->close();
}
$conn->close();
?>