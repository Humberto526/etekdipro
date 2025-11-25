<?php
$host = "localhost";
$usuario = "root";
$contrasena = "";
$bd = "clinica_dental";

// Crear conexión
$conn = new mysqli($host, $usuario, $contrasena, $bd);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// No imprimir nada si la conexión es exitosa
?>
