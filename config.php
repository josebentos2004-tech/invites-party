<?php
// Configurações do Banco de Dados
$host   = "localhost";
$user   = "root";       // Usuário padrão do XAMPP/WAMP
$pass   = "";           // Senha padrão do XAMPP
$dbname = "eventos_db"; // Nome atualizado da base de dados

// Criar a conexão com MySQLi
$conn = new mysqli($host, $user, $pass, $dbname);

// Checar se ocorreu erro na conexão
if ($conn->connect_error) {
    die("Erro na conexão com o banco de dados: " . $conn->connect_error);
}

// Configurar charset para aceitar acentos e ç corretamente
$conn->set_charset("utf8mb4");
?>