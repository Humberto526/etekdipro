<?php
include("conexion.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Historial de Citas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="stilo.css">
</head>
<body>

<!-- NAVBAR (igual al indexx.html) -->
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm py-3">
  <div class="container">
    <a class="navbar-brand" href="perfil_paciente.html">
      <img src="img/logoo.png" alt="Logo" width="130" height="40">
    </a>
    <div class="collapse navbar-collapse justify-content-end">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="btn-reservar ms-2" href="solicitar_cita.html"><b>Reservar Cita</b></a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<section class="py-5">
  <div class="container">
    <h2 class="text-center mb-4 text-primary"><b>Historial de Citas</b></h2>

    <!-- Formulario para ingresar el CI -->
    <form method="post" class="mb-4">
      <div class="row justify-content-center">
        <div class="col-md-4">
          <input type="text" name="ci_paciente" class="form-control" placeholder="Ingrese su C.I." required>
        </div>
        <div class="col-md-2">
          <button type="submit" class="btn btn-outline-success">Buscar</button>
        </div>
      </div>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $ci = $_POST['ci_paciente'];

      // JOIN entre citas y pacientes para traer el teléfono
      $sql = "SELECT c.fecha_cita, c.hora_cita, c.motivo, c.estado, p.telefono 
              FROM citas c 
              INNER JOIN pacientes p ON c.ci_paciente = p.ci 
              WHERE c.ci_paciente = ?";
      $stmt = $conn->prepare($sql);
      $stmt->bind_param("s", $ci);
      $stmt->execute();
      $result = $stmt->get_result();

      if ($result->num_rows > 0) {
        echo "<div class='table-responsive'>";
        echo "<table class='table table-bordered table-hover'>";
        echo "<thead class='table-light'>
                <tr>
                  <th>Fecha</th>
                  <th>Hora</th>
                  <th>Motivo</th>
                  <th>Estado</th>
                  <th>Recordatorio</th>
                </tr>
              </thead><tbody>";

        while ($row = $result->fetch_assoc()) {
          $telefono = "591" . preg_replace('/[^0-9]/', '', $row["telefono"]); // Limpia formato
          $mensaje = "Hola, recuerda tu cita en Sonrisa Feliz el " . $row["fecha_cita"] . " a las " . $row["hora_cita"] . ".";
          $enlace = "https://wa.me/$telefono?text=" . urlencode($mensaje);

          echo "<tr>";
          echo "<td>" . $row["fecha_cita"] . "</td>";
          echo "<td>" . $row["hora_cita"] . "</td>";
          echo "<td>" . $row["motivo"] . "</td>";
          echo "<td>" . $row["estado"] . "</td>";
          echo "<td><a href='$enlace' target='_blank' class='btn btn-success btn-sm'>WhatsApp</a></td>";
          echo "</tr>";
        }
        echo "</tbody></table></div>";
      } else {
        echo "<div class='alert alert-info text-center'>No se encontraron citas registradas para este C.I.</div>";
      }

      $stmt->close();
    }

    $conn->close();
    ?>
  </div>
</section>

<footer class="footer-custom">
  <p class="mb-0">&copy; Sonrisa Feliz 2025</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
