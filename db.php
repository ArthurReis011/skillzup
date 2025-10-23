<?php
// Configurações do banco de dados
$servername = "localhost"; // Geralmente é 'localhost'
$username = "root";        // Usuário padrão do MySQL
$password = "";            // Senha padrão do MySQL (geralmente vazia no XAMPP)
$dbname = "plataforma_estudos";

// Cria a conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica a conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Define o charset para UTF-8 para evitar problemas com acentuação
$conn->set_charset("utf8");
?>