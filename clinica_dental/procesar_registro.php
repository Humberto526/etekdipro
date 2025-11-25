<?php
include("conexion.php");

// Validar que se hayan enviado los datos por POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $ci = $_POST['ci'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $genero = $_POST['genero'];

    // Preparar la consulta
    $sql = "INSERT INTO pacientes (nombre, apellido, ci, telefono, correo, fecha_nacimiento, genero)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    // Preparar el statement
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $nombre, $apellido, $ci, $telefono, $correo, $fecha_nacimiento, $genero);

    if ($stmt->execute()) {
        // Registro exitoso: redirige al perfil
        header("Location: panel_paciente.html");
        exit();
    } else {
        echo "Error al registrar paciente: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Acceso no permitido.";
}
?>

