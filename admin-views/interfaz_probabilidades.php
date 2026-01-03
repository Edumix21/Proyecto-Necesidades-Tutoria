<?php
// interfaz_probabilidades.php
require_once "../conexion/conexion.php";
$conexion = conexion();
// Obtiene todos los estudiantes para el selector
$query = "SELECT id, nombre FROM estudiantes ORDER BY nombre";
$result = mysqli_query($conexion, $query);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Probabilidades por Estudiante</title>
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="../bootstrap/css/bootstrap.css">
  <style>
    body { background-color: #f8f9fa; }
  </style>
</head>
<body>
  <!-- Offcanvas Sidebar -->
  <?php include '../utilities/sidebar.php'; ?>

  <div class="container mt-4">
    <h2 class="mb-4">Probabilidades de Clasificación</h2>
    <div class="row">
      <div class="col-md-6">
        <label for="selectEstudiante" class="form-label">Seleccione un estudiante</label>
        <select id="selectEstudiante" class="form-select">
          <option value="">-- Elegir estudiante --</option>
          <?php while($row = mysqli_fetch_assoc($result)): ?>
            <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['nombre']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-md-8" id="probContainer">
        <!-- Aquí se mostrarán las probabilidades -->
      </div>
    </div>
  </div>

  <!-- jQuery -->
  <script src="../librerias/jquery-3.7.1.js"></script>
  <!-- Bootstrap Bundle -->
  <script src="../bootstrap/js/bootstrap.bundle.js"></script>
  <script>
    const classNames = {
        '0': 'Sin necesidad de tutoría',
        '1': 'Tutoría básica',
        '2': 'Tutoría avanzada',
        '3': 'Remediación intensiva',
    };

    $("#selectEstudiante").change(function() {
      var id = $(this).val();
      if (!id) {
        $("#probContainer").html('');
        return;
      }
      // Llamada AJAX al endpoint de probabilidades
      $.ajax({
        url: '../admin-data/probabilidades_api.php',
        type: 'GET',
        data: { estudiante_id: id },
        dataType: 'json',
        success: function(data) {
            const etiqueta = data.etiqueta;
            const probs    = data.probabilidades;

            let html = `<h5>Etiqueta predicha: <strong>${ classNames[etiqueta] || etiqueta }</strong></h5>`;
            html    += '<h5>Probabilidades</h5><div class="list-group">';

            $.each(probs, function(cl, prob) {
                const nombre = classNames[cl] || cl;
                const porcentaje = (prob * 100).toFixed(2) + '%';
                html += `
                <div class="mb-3">
                    <label>${ nombre }: ${ porcentaje }</label>
                    <div class="progress">
                    <div class="progress-bar" role="progressbar"
                        style="width:${ porcentaje }"
                        aria-valuenow="${ (prob*100) }" aria-valuemin="0" aria-valuemax="100">
                    </div>
                    </div>
                </div>`;
            });

            html += '</div>';
            $('#probContainer').html(html);
            },
        error: function() {
          $('#probContainer').html('<div class="alert alert-danger">Error al obtener las probabilidades.</div>');
        }
      });
    });
  </script>
</body>
</html>
