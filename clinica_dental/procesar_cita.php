<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ci_paciente = $_POST['ci'];
    $fecha_cita = $_POST['fecha'];
    $hora_cita = $_POST['hora'];
    $motivo = $_POST['tratamiento'];
    $estado = "Pendiente";

    // Verificar si el paciente existe
    $verificar = $conn->prepare("SELECT nombre, telefono FROM pacientes WHERE ci = ?");
    $verificar->bind_param("s", $ci_paciente);
    $verificar->execute();
    $verificar->store_result();
    $verificar->bind_result($nombre_paciente, $telefono);
    $verificar->fetch();

    if ($verificar->num_rows > 0) {
        // Insertar la cita
        $stmt = $conn->prepare("INSERT INTO citas (ci_paciente, fecha_cita, hora_cita, motivo, estado) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $ci_paciente, $fecha_cita, $hora_cita, $motivo, $estado);

        if ($stmt->execute()) {
            // ✅ MOSTRAR PANTALLA DE CONFIRMACIÓN
            $mensaje = "Hola $nombre_paciente, recuerda tu cita en Sonrisa Feliz el $fecha_cita a las $hora_cita.";
            $enlace = "https://wa.me/591$telefono?text=" . urlencode($mensaje);

            echo "
            <!DOCTYPE html>
            <html lang='es'>
            <head>
                <meta charset='UTF-8'>
                <title>Cita Agendada</title>
                <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'>
                <link rel='stylesheet' href='stilo.css'>
            </head>
            <body class='bg-light'>

            <div class='container mt-5'>
                <div class='alert alert-success text-center'>
                    <h4 class='alert-heading'>¡Cita agendada correctamente!</h4>
                    <p><b>Paciente:</b> $nombre_paciente</p>
                    <p><b>Fecha:</b> $fecha_cita</p>
                    <p><b>Hora:</b> $hora_cita</p>
                    <p><b>Motivo:</b> $motivo</p>
                    <hr>
                    <a href='$enlace' target='_blank' class='btn btn-success'>Enviar recordatorio por WhatsApp</a>
                    <a href='panel_paciente.html' class='btn btn-outline-primary ms-2'>Volver al perfil</a>
                    <a href='ver_historial.php' class='btn btn-outline-secondary ms-2'>Ver historial</a>
                </div>
            </div>

            </body>
            </html>";
            exit();
        } else {
            echo "Error al agendar cita: " . $conn->error;
        }

        $stmt->close();
    } else {
        echo "<div class='alert alert-danger text-center mt-5'>Paciente no registrado con ese C.I.</div>";
    }

    $verificar->close();
    $conn->close();
} else {
    echo "Acceso no permitido.";
}
?>
