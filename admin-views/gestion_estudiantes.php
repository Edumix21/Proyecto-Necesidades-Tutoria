<?php
session_start();
require_once "../conexion/conexion.php";
$conexion = conexion();

// Consulta para obtener todos los estudiantes (puedes ajustar los campos que necesites)
$query = "SELECT id, nombre, email FROM estudiantes";  
$result = mysqli_query($conexion, $query);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Gestión de Datos Personales de Estudiantes</title>
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="../bootstrap/css/bootstrap.css">
  <link rel="stylesheet" type ="text/css" href="../css/alertify.css">
  <link rel="stylesheet" type ="text/css" href="../css/themes/default.css">
  <script src="../librerias/jquery-3.7.1.js"></script>
  <script src="../librerias/alertify.js"></script>
  <script src="../librerias/alertify.min.js"></script>
  <link rel="stylesheet" type="text/css" href="../css/styles.css">
</head>
<body>
  <?php include '../utilities/sidebar.php'; ?>

  <div class="container mt-4">
    <h3>Gestión de Datos Personales de Estudiantes</h3>
    <div class="table-responsive">
      <table class="table table-striped">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['nombre']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td>
              <button class="btn btn-sm btn-warning" 
                      onclick="editarDatosEstudiante(<?php echo $row['id']; ?>)">
                Editar Datos
              </button>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Modal para Editar Datos del Estudiante -->
<div class="modal fade" id="editarEstudianteModal" tabindex="-1" aria-labelledby="editarEstudianteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formEditarEstudiante">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editarEstudianteModalLabel">Editar Datos del Estudiante</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <!-- Campo oculto para el ID -->
          <input type="hidden" id="editarEstudianteId" name="id">
          <div class="mb-3">
            <label class="form-label">Nombre</label>
            <!-- Campo en solo lectura para nombre -->
            <input type="text" class="form-control" id="editarNombreEstudiante" name="nombre" readonly>
          </div>
          <div class="mb-3">
            <label for="editarMatriculaEstudiante" class="form-label">Matrícula</label>
            <input type="text" class="form-control" id="editarMatriculaEstudiante" name="matricula" required>
          </div>
          <div class="mb-3">
            <label for="editarEmailEstudiante" class="form-label">Email</label>
            <input type="email" class="form-control" id="editarEmailEstudiante" name="email" required>
          </div>
          <div class="mb-3">
            <label for="editarEdadEstudiante" class="form-label">Edad</label>
            <input type="number" class="form-control" id="editarEdadEstudiante" name="edad">
          </div>
          <div class="mb-3">
            <label for="editarTrabajaEstudiante" class="form-label">Trabaja (0 o 1)</label>
            <input type="number" class="form-control" id="editarTrabajaEstudiante" name="trabaja" min="0" max="1">
          </div>
          <div class="mb-3">
            <label for="editarViveConEstudiante" class="form-label">Vive con</label>
            <input type="text" class="form-control" id="editarViveConEstudiante" name="vive_con">
          </div>
          <div class="mb-3">
            <label for="editarAnioEscolarEstudiante" class="form-label">Año Escolar</label>
            <input type="number" class="form-control" id="editarAnioEscolarEstudiante" name="anio_escolar">
          </div>
          <div class="mb-3">
            <label for="editarDireccionEstudiante" class="form-label">Dirección</label>
            <input type="text" class="form-control" id="editarDireccionEstudiante" name="direccion">
          </div>
          <div class="mb-3">
            <label for="editarRelacionPadresEstudiante" class="form-label">Relación con Padres</label>
            <input type="text" class="form-control" id="editarRelacionPadresEstudiante" name="relacion_padres">
          </div>
          <div class="mb-3">
            <label for="editarHermanosEstudiante" class="form-label">Hermanos</label>
            <input type="number" class="form-control" id="editarHermanosEstudiante" name="hermanos">
          </div>
          <div class="mb-3">
            <label for="editarAntecedentesAcademicosEstudiante" class="form-label">Antecedentes Académicos</label>
            <textarea class="form-control" id="editarAntecedentesAcademicosEstudiante" name="antecedentes_academicos"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-primary" id="btnGuardarEdicionEstudiante">Guardar Cambios</button>
        </div>
      </div>
    </form>
  </div>
</div>

  <!-- Bootstrap JS Bundle (incluye Popper) -->
  <script src="../bootstrap/js/bootstrap.bundle.js"></script>

  <script>
    // Función para cargar datos de un estudiante y abrir el modal
    function editarDatosEstudiante(estudianteId) {
      $.ajax({
        url: "../admin-data/get_datos_estudiante.php",
        type: "GET",
        data: { id: estudianteId },
        dataType: "json",
        success: function(data) {
          if(data.success) {
            // Rellenar el formulario del modal con los datos recibidos
            $("#editarEstudianteId").val(data.datos.id);
            $("#editarNombreEstudiante").val(data.datos.nombre);  // Se muestra pero es readonly
            $("#editarMatriculaEstudiante").val(data.datos.matricula);
            $("#editarEmailEstudiante").val(data.datos.email);
            $("#editarEdadEstudiante").val(data.datos.edad);
            $("#editarTrabajaEstudiante").val(data.datos.trabaja);
            $("#editarViveConEstudiante").val(data.datos.vive_con);
            $("#editarAnioEscolarEstudiante").val(data.datos.anio_escolar);
            $("#editarDireccionEstudiante").val(data.datos.direccion);
            $("#editarRelacionPadresEstudiante").val(data.datos.relacion_padres);
            $("#editarHermanosEstudiante").val(data.datos.hermanos);
            $("#editarAntecedentesAcademicosEstudiante").val(data.datos.antecedentes_academicos);
            // Abre el modal de edición
            var modal = new bootstrap.Modal(document.getElementById('editarEstudianteModal'));
            modal.show();
          } else {
            alertify.error("No se pudo obtener la información del estudiante.");
          }
        },
        error: function(xhr, status, error) {
          console.error("Error al obtener datos:", status, error);
          alertify.error("Error al obtener datos del estudiante.");
        }
      });
    }

    // Función para actualizar los datos del estudiante
    $("#btnGuardarEdicionEstudiante").click(function(){
        // Agregamos el campo "accion" para que el endpoint sepa la operación
        var dataForm = $('#formEditarEstudiante').serialize() + "&accion=editar";
        console.log("Datos enviados:", dataForm);
        $.ajax({
            url: "../admin-data/crud_estudiantes.php",
            type: "POST",
            data: dataForm,
            success: function(response) {
                console.log("Respuesta del servidor:", response);
                if(response == "1"){
                    alertify.success("Datos actualizados correctamente");
                    setTimeout(function(){ location.reload(); }, 1500);
                } else {
                    alertify.error("Error al actualizar los datos");
                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX Error:", status, error);
                alertify.error("AJAX Error: " + error);
            }
        });
    });
  </script>
</body>
</html>
