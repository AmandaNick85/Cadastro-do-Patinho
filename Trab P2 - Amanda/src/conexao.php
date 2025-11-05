<?php
$host = 'db'; // nome do serviço no docker-compose
$user = 'user';
$password = '1234';
$database = 'aula_php';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>
