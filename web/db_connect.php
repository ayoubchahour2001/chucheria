<?php
$servername = getenv('DB_HOST') ?: "db";
$username   = getenv('DB_USER') ?: "root";
$password   = getenv('DB_PASS') ?: "secret";
$dbname     = getenv('DB_NAME') ?: "zoo_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
// echo "¡Conectado a la base de datos correctamente!";
?>