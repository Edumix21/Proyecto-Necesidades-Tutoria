<?php
session_start();
require_once "../conexion/conexion.php";
require_once "../admin-data/relaciones-academicas-data/funciones_relaciones.php";
$conexion = conexion();
$resultDocentesMateria = obtenerDocentesPorMateria($conexion);
$resultEstudiantesMateria = obtenerEstudiantesPorMateria($conexion);

?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Relaciones Académicas</title>
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="../bootstrap/css/bootstrap.css">
  <link rel="stylesheet" type ="text/css" href="../css/alertify.css">
  <link rel="stylesheet" type ="text/css" href="../css/themes/default.css">
  <script src="../librerias/jquery-3.7.1.js"></script>
  <script src="../librerias/alertify.js"></script>
  <script src="../librerias/alertify.min.js"></script>
  <style>
    body { background-color: #f8f9fa; }
    .card { margin-bottom: 1rem; }
  </style>
</head>
<body>
  <!-- Incluir el offcanvas (puedes centralizarlo en sidebar.php) -->
  <?php include '../utilities/sidebar.php'; ?>

  <div class="container mt-4">
    <div class="card shadow">
      <div class="card-header bg-light">
        <h5 class="card-title">Relaciones Académicas</h5>
      </div>
      <div class="card-body">
        <!-- Pestañas de navegación -->
        <ul class="nav nav-tabs" id="relacionesTab" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="docentes-tab" data-bs-toggle="tab" data-bs-target="#docentes" type="button" role="tab" aria-controls="docentes" aria-selected="true">
              Docentes por Materia
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="estudiantes-tab" data-bs-toggle="tab" data-bs-target="#estudiantes" type="button" role="tab" aria-controls="estudiantes" aria-selected="false">
              Alumnos Inscritos
            </button>
          </li>
        </ul>
        <!-- Contenido de las pestañas -->
        <div class="tab-content mt-3" id="relacionesTabContent">
          <!-- Pestaña de Docentes por Materia -->
          <div class="tab-pane fade show active" id="docentes" role="tabpanel" aria-labelledby="docentes-tab">
            <h6>Docentes Asignados por Materia</h6>
            <div class="table-responsive">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th>ID Materia</th>
                    <th>Materia</th>
                    <th>Docentes Asignados</th>
                    <th>Acciones</th>
                  </tr>
                </thead>
                <tbody>
                  <?php while($row = mysqli_fetch_assoc($resultDocentesMateria)): ?>
                  <tr>
                    <td><?php echo $row['materia_id']; ?></td>
                    <td><?php echo $row['materia']; ?></td>
                    <td><?php echo $row['total_docentes']; ?></td>
                    <td>
                      <!-- Botón para editar asignación de docentes (se implementa la función a continuación) -->
                      <button class="btn btn-sm btn-warning" onclick="editarDocentesMateria(<?php echo $row['materia_id']; ?>)">Editar Asignación</button>
                    </td>
                  </tr>
                  <?php endwhile; ?>
                </tbody>
              </table>
            </div>
          </div>
          <!-- Pestaña de Alumnos Inscritos -->
          <div class="tab-pane fade" id="estudiantes" role="tabpanel" aria-labelledby="estudiantes-tab">
            <h6>Alumnos Inscritos por Materia</h6>
            <div class="table-responsive">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th>ID Materia</th>
                    <th>Materia</th>
                    <th>Alumnos Inscritos</th>
                    <th>Acciones</th>
                  </tr>
                </thead>
                <tbody>
                  <?php while($row = mysqli_fetch_assoc($resultEstudiantesMateria)): ?>
                  <tr>
                    <td><?php echo $row['materia_id']; ?></td>
                    <td><?php echo $row['materia']; ?></td>
                    <td><?php echo $row['total_estudiantes']; ?></td>
                    <td>
                      <!-- Botón para gestionar inscripción de alumnos -->
                      <button class="btn btn-sm btn-warning" onclick="cargarGruposInscripcion(<?php echo $row['materia_id']; ?>)">Gestionar Inscripción</button>
                    </td>
                  </tr>
                  <?php endwhile; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div> <!-- Fin de las pestañas -->
      </div>
    </div>
  </div>

  <!-- Modal para Detalle de Docentes Asignados -->
  <div class="modal fade" id="detalleDocentesModal" tabindex="-1" aria-labelledby="detalleDocentesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
           <h5 class="modal-title" id="detalleDocentesModalLabel">Detalle Docentes de la Materia</h5>
           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
         </div>
         <div class="modal-body" id="contenidoDocentesMateria">
           <!-- Aquí se cargará dinámicamente la tabla de docentes asignados -->
         </div>
         <div class="modal-footer bg-light d-flex align-items-right">
           <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalVincularDocente">Agregar Docente</button>
           <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalDesvincularDocente">Eliminar Docente</button>
         </div>
      </div>
    </div>
  </div>

  <!-- Modal para Detalle de Inscripción de Alumnos -->
  <div class="modal fade" id="detalleInscripcionModal" tabindex="-1" aria-labelledby="detalleInscripcionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="detalleInscripcionModalLabel">Detalle Inscripción de Alumnos</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body" id="contenidoInscripcionMateria">
          <!-- Aquí se cargarán dinámicamente las pestañas de grupos y sus contenidos -->
          <div id="gruposContainer">
            <!-- Se llenará mediante AJAX -->
          </div>
        </div>
        <div class="modal-footer bg-light d-flex align-items-right">
          <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalVincularEstudiante">Agregar Estudiante</button>
          <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalDesvincularEstudiante">Eliminar Estudiante</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal para Vincular Docente a Materia -->
  <div class="modal fade" id="modalVincularDocente" tabindex="-1" aria-labelledby="modalVincularDocenteLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalVincularDocenteLabel">Vincular Docente a Materia</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <form id="formVincularDocente">
            <!-- Campo oculto para guardar el ID de la materia -->
            <input type="hidden" id="materiaIdDocente" name="materiaIdDocente" value="">
            <div class="mb-3">
              <label for="docenteSelect" class="form-label">Seleccione Docente:</label>
              <select class="form-select" id="docenteSelect" name="docenteSelect">
                <!-- Opciones se cargarán dinámicamente -->
              </select>
            </div>
            <div class="mb-3">
              <label for="grupoSelectDocente" class="form-label">Seleccione Grupo:</label>
              <select class="form-select" id="grupoSelectDocente" name="grupoSelectDocente">
                <!-- Opciones de grupos disponibles para la materia se cargarán dinámicamente -->
              </select>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-primary" id="btnVincularDocente">Vincular</button>
        </div>
      </div>
    </div>
  </div>


  <!-- Modal para Desvincular Docente de Materia -->
  <div class="modal fade" id="modalDesvincularDocente" tabindex="-1" aria-labelledby="modalDesvincularDocenteLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalDesvincularDocenteLabel">Desvincular Docente de Materia</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <form id="formDesvincularDocente">
            <input type="hidden" id="materiaIdDesvDocente" name="materiaIdDesvDocente" value="">
            <input type="hidden" id="grupoIdDesvDocente" name="grupoIdDesvDocente" value="">
            <div class="mb-3">
              <label for="docenteDesvSelect" class="form-label">Seleccione Docente a Desvincular:</label>
              <select class="form-select" id="docenteDesvSelect" name="docenteDesvSelect">
                <!-- Opciones se cargarán dinámicamente-->
              </select>
            </div>
            <div class="mb-3">
            <label for="grupoSelectDocenteDesv" class="form-label">Seleccione Grupo:</label>
              <select class="form-select" id="grupoSelectDocenteDesv" name="grupoSelectDocenteDesv">
                <!-- Opciones se cargarán mediante AJAX al abrir el modal -->
              </select>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-danger" id="btnDesvincularDocente">Desvincular</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal para Vincular Estudiante a Materia -->
  <div class="modal fade" id="modalVincularEstudiante" tabindex="-1" aria-labelledby="modalVincularEstudianteLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalVincularEstudianteLabel">Vincular Estudiante a Materia</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <form id="formVincularEstudiante">
          <input type="hidden" id="grupoIdEstudiante" name="grupoIdEstudiante" value="">
            <div class="mb-3">
              <label for="estudianteSelect" class="form-label">Seleccione Estudiante:</label>
              <select class="form-select" id="estudianteSelect" name="estudianteSelect">
                
              </select>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-primary" id="btnVincularEstudiante">Vincular</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal para Desvincular Estudiante de Materia -->
  <div class="modal fade" id="modalDesvincularEstudiante" tabindex="-1" aria-labelledby="modalDesvincularEstudianteLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalDesvincularEstudianteLabel">Desvincular Estudiante de Materia</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <form id="formDesvincularEstudiante">
          <input type="hidden" id="grupoIdDesvEstudiante" name="grupoIdDesvEstudiante" value="">
            <div class="mb-3">
              <label for="estudianteDesvSelect" class="form-label">Seleccione Estudiante a Desvincular:</label>
              <select class="form-select" id="estudianteDesvSelect" name="estudianteDesvSelect">
                
              </select>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-danger" id="btnDesvincularEstudiante">Desvincular</button>
        </div>
      </div>
    </div>
  </div>


  <!-- Bootstrap JS Bundle (incluye Popper) -->
  <script src="../bootstrap/js/bootstrap.bundle.js"></script>
  <script src="../admin-data/relaciones-academicas-data/funcionesjs_relaciones.js"></script>
</body>
</html>