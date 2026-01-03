<?php
session_start();
require_once "../conexion/conexion.php";
$conexion = conexion();

// Consulta para obtener todos los estudiantes
$queryEstudiantes = "SELECT * FROM estudiantes";
$resultEstudiantes = mysqli_query($conexion, $queryEstudiantes);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestión de Estudiantes</title>
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="../bootstrap/css/bootstrap.css">
  <link rel="stylesheet" type ="text/css" href="../css/alertify.css">
  <link rel="stylesheet" type ="text/css" href="../css/themes/default.css">
  <script src="../librerias/jquery-3.7.1.js"></script>
  <script src="../librerias/alertify.js"></script>
  <script src="../librerias/alertify.min.js"></script>
  <link rel="stylesheet" type="text/css" href="../css/styles.css">
  
  <style>
    body {
      background-color: #f8f9fa;
    }
    .card {
      margin-bottom: 1rem;
    }
  </style>
</head>
<body>
  <!-- Offcanvas Sidebar -->
  <?php include '../utilities/sidebar.php'; ?>

  <!-- Panel Principal para Gestión de Estudiantes -->
  <div class="container mt-4">
    <div class="card shadow">
      <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h5 class="card-title">Gestión de Estudiantes</h5>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#nuevoEstudianteModal">Agregar Nuevo Estudiante</button>
      </div>
      <div class="card-body">
         <!-- Tabla de Estudiantes -->
         <div class="table-responsive">
            <table class="table table-striped">
              <thead>
                <tr>
                   <th>ID</th>
                   <th>Nombre</th>
                   <th>Matrícula</th>
                   <th>Email</th>
                   <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                <?php while($row = mysqli_fetch_assoc($resultEstudiantes)) { ?>
                <tr>
                  <td><?php echo $row['id']; ?></td>
                  <td><?php echo $row['nombre']; ?></td>
                  <td><?php echo $row['matricula']; ?></td>
                  <td><?php echo $row['email']; ?></td>
                  <td>
                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detalleEstudianteModal" onclick="verDetalleEstudiante(<?php echo $row['id']; ?>)">Ver Detalles</button>
                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editarEstudianteModal"
                      onclick="setEditModalEstudiante(<?php echo $row['id']; ?>, '<?php echo $row['nombre']; ?>', '<?php echo $row['matricula']; ?>', '<?php echo $row['email']; ?>')">
                      Editar
                    </button>
                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#eliminarEstudianteModal"
                      onclick="setDeleteModalEstudiante(<?php echo $row['id']; ?>)">
                      Eliminar
                    </button>
                  </td>
                </tr>
                <?php } ?>
              </tbody>
            </table>
         </div>
      </div>
    </div>
  </div>

  <!-- Modal para Agregar Nuevo Estudiante -->
  <div class="modal fade" id="nuevoEstudianteModal" tabindex="-1" aria-labelledby="nuevoEstudianteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
       <div class="modal-content">
         <div class="modal-header">
           <h5 class="modal-title" id="nuevoEstudianteModalLabel">Agregar Nuevo Estudiante</h5>
           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
         </div>
         <div class="modal-body">
           <!-- Formulario para nuevo estudiante -->
           <form id="formNuevoEstudiante">
              <div class="mb-3">
                <label for="nuevoNombre" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="nuevoNombre" name="nuevoNombre" required>
              </div>
              <div class="mb-3">
                <label for="nuevaMatricula" class="form-label">Matrícula</label>
                <input type="text" class="form-control" id="nuevaMatricula" name="nuevaMatricula" required>
              </div>
              <div class="mb-3">
                <label for="nuevoEmail" class="form-label">Email</label>
                <input type="email" class="form-control" id="nuevoEmail" name="nuevoEmail" required>
              </div>
           </form>
         </div>
         <div class="modal-footer">
           <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
           <button type="button" class="btn btn-primary" id="btnGuardarNuevoEstudiante">Guardar</button>
         </div>
       </div>
    </div>
  </div>

  <!-- Modal para Editar Estudiante -->
  <div class="modal fade" id="editarEstudianteModal" tabindex="-1" aria-labelledby="editarEstudianteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
       <div class="modal-content">
         <div class="modal-header">
           <h5 class="modal-title" id="editarEstudianteModalLabel">Editar Estudiante</h5>
           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
         </div>
         <div class="modal-body">
           <!-- Formulario para editar estudiante -->
           <form id="formEditarEstudiante">
              <input type="hidden" id="editarIdEstudiante" name="editarIdEstudiante">
              <div class="mb-3">
                <label for="editarNombre" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="editarNombre" name="editarNombre" required>
              </div>
              <div class="mb-3">
                <label for="editarMatricula" class="form-label">Matrícula</label>
                <input type="text" class="form-control" id="editarMatricula" name="editarMatricula" required>
              </div>
              <div class="mb-3">
                <label for="editarEmail" class="form-label">Email</label>
                <input type="email" class="form-control" id="editarEmail" name="editarEmail" required>
              </div>
           </form>
         </div>
         <div class="modal-footer">
           <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
           <button type="button" class="btn btn-primary" id="btnGuardarEdicionEstudiante">Guardar Cambios</button>
         </div>
       </div>
    </div>
  </div>

  <!-- Modal para Eliminar Estudiante -->
  <div class="modal fade" id="eliminarEstudianteModal" tabindex="-1" aria-labelledby="eliminarEstudianteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
       <div class="modal-content">
         <div class="modal-header">
           <h5 class="modal-title" id="eliminarEstudianteModalLabel">Eliminar Estudiante</h5>
           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
         </div>
         <div class="modal-body">
           <form id="formEliminarEstudiante">
              <input type="hidden" id="eliminarIdEstudiante" name="eliminarIdEstudiante">
              <p>¿Está seguro que desea eliminar este estudiante?</p>
           </form>
         </div>
         <div class="modal-footer">
           <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
           <button type="button" class="btn btn-danger" id="btnConfirmarEliminacionEstudiante">Eliminar</button>
         </div>
       </div>
    </div>
  </div>

  <!-- Modal para Detalles del Estudiante -->
  <div class="modal fade" id="detalleEstudianteModal" tabindex="-1" aria-labelledby="detalleEstudianteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
           <h5 class="modal-title" id="detalleEstudianteModalLabel">Detalles del Estudiante</h5>
           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
         </div>
         <div class="modal-body">
           <!-- Pestañas para mostrar información dinámica -->
           <ul class="nav nav-tabs" id="detalleEstudianteTab" role="tablist">
             <li class="nav-item" role="presentation">
               <button class="nav-link active" id="calificaciones-tab" data-bs-toggle="tab" data-bs-target="#calificaciones" type="button" role="tab">Calificaciones</button>
             </li>
             <li class="nav-item" role="presentation">
               <button class="nav-link" id="asistencias-tab" data-bs-toggle="tab" data-bs-target="#asistencias" type="button" role="tab">Asistencias</button>
             </li>
             <li class="nav-item" role="presentation">
               <button class="nav-link" id="comportamiento-tab" data-bs-toggle="tab" data-bs-target="#comportamiento" type="button" role="tab">Comportamiento</button>
             </li>
           </ul>
           <div class="tab-content mt-3" id="detalleEstudianteTabContent">
             <div class="tab-pane fade show active" id="calificaciones" role="tabpanel">
               <!-- Se cargarán dinámicamente las calificaciones -->
               <div id="contenidoCalificaciones"></div>
             </div>
             <div class="tab-pane fade" id="asistencias" role="tabpanel">
               <!-- Se cargarán dinámicamente las asistencias -->
               <div id="contenidoAsistencias"></div>
             </div>
             <div class="tab-pane fade" id="comportamiento" role="tabpanel">
               <!-- Se cargarán dinámicamente el comportamiento -->
               <div id="contenidoComportamiento"></div>
             </div>
           </div>
         </div>
         <div class="modal-footer">
           <a href="#" id="btnGoGestionDetalle" class="btn btn-primary">Ir a Gestión Detalle</a>
         </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS Bundle (incluye Popper) -->
  <script src="../bootstrap/js/bootstrap.bundle.js"></script>
  
  <script>
    
    $("#btnGuardarNuevoEstudiante").click(function(){
      var nombre = $("#nuevoNombre").val();
      var matricula = $("#nuevaMatricula").val();
      var email = $("#nuevoEmail").val();
      $.ajax({
        url: "../admin-data/crud_estudiantes.php",
        type: "POST",
        data: {
          accion: "agregar",
          nombre: nombre,
          matricula: matricula,
          email: email
        },
        success: function(respuesta) {
          if(respuesta == "1"){
            alertify.success("Estudiante agregado correctamente");
            // Espera 2 segundos antes de recargar la página
            setTimeout(function(){ 
              location.reload(); 
            }, 1500);
          } else {
            alertify.error("Error al agregar estudiante");
          }
        }
      });
    });

    function setEditModalEstudiante(id, nombre, matricula, email) {
      $("#editarIdEstudiante").val(id);
      $("#editarNombre").val(nombre);
      $("#editarMatricula").val(matricula);
      $("#editarEmail").val(email);
    }

    $("#btnGuardarEdicionEstudiante").click(function(){
      var id = $("#editarIdEstudiante").val();
      var nombre = $("#editarNombre").val();
      var matricula = $("#editarMatricula").val();
      var email = $("#editarEmail").val();
      $.ajax({
        url: "../admin-data/crud_estudiantes.php",
        type: "POST",
        data: {
          accion: "editar",
          id: id,
          nombre: nombre,
          matricula: matricula,
          email: email
        },
        success: function(respuesta) {
          if(respuesta == "1"){
            alertify.success("Estudiante actualizado correctamente");
            // Espera 2 segundos antes de recargar la página
            setTimeout(function(){ 
              location.reload(); 
            }, 1500);
          } else {
            alertify.error("Error al actualizar estudiante");
          }
        }
      });
    });

    function setDeleteModalEstudiante(id) {
      $("#eliminarIdEstudiante").val(id);
    }

    $("#btnConfirmarEliminacionEstudiante").click(function(){
      var id = $("#eliminarIdEstudiante").val();
      $.ajax({
        url: "../admin-data/crud_estudiantes.php",
        type: "POST",
        data: {
          accion: "eliminar",
          id: id
        },
        success: function(respuesta) {
          if(respuesta == "1"){
            alertify.success("Estudiante eliminado");
            // Espera 2 segundos antes de recargar la página
            setTimeout(function(){ 
              location.reload(); 
            }, 1500);
          } else {
            alertify.error("Error al eliminar estudiante");
          }
        }
      });
    });

    function verDetalleEstudiante(id) {
      // Actualizar el href del botón para redirigir al archivo gestion_detalle_estudiante.php con el id del estudiante
      $("#btnGoGestionDetalle").attr("href", "gestion_detalle_estudiante.php?estudiante_id=" + id);

      // Se realiza una petición AJAX para cargar dinámicamente los detalles del estudiante
      $.ajax({
        url: "../admin-data/detalle_estudiante.php",
        type: "GET",
        data: { id: id },
        dataType: "json",
        success: function(data) {
          // Se asume que 'data' contiene: calificaciones, asistencias, comportamiento
          $("#contenidoCalificaciones").html(data.calificaciones);
          $("#contenidoAsistencias").html(data.asistencias);
          $("#contenidoComportamiento").html(data.comportamiento);
        },
        error: function(xhr, status, error) {
          console.log("Error" + error);
          alertify.error("Error al cargar los detalles del estudiante");
        }
      });
    }
  </script>
</body>
</html>
