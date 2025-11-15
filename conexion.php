<?php
// conexion.php
$servername = "localhost";
$username = "root"; // ajusta si es necesario
$password = "";     // ajusta si tienes contraseña
$dbname = "escuela";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
