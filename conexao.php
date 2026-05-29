<?php
$host = 'localhost'; // ou 'localhost' dependendo do seu ambiente
$user = 'root';
$password = 'aluno'; // senha dos note da proz aluno
$database = 'api_clientes';

// Criando conexão
$conn = mysqli_connect($host, $user, $password, $database);
if (!$conn) {
    die("Erro na conexão: " . mysqli_connect_error());
}

?>