<?php
session_start();
require_once "../conexion/conexion.php";
$conexion = conexion();
$estudiante_id = isset($_GET['estudiante_id']) ? intval($_GET['estudiante_id']) : 1;

// Consulta para traer las materias en que el estudiante está inscrito
$queryMat = "
  SELECT DISTINCT m.id, m.nombre
    FROM materias m
    JOIN grupos_materia gm
      ON m.id = gm.materia_id
    JOIN estudiantes_materias em
      ON gm.id = em.grupo_id
   WHERE em.estudiante_id = '$estudiante_id'
";
$resMat = mysqli_query($conexion, $queryMat);
$materiasInscritas = mysqli_fetch_all($resMat, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Gestión de Detalles del Estudiante</title>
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

<script>
  const ESTUDIANTE_ID = <?php echo $estudiante_id; ?>;
</script>
</head>
<body>

<div class="container d-flex justify-content-between">
  <!-- Offcanvas Sidebar -->
  <?php include '../utilities/sidebar.php'; ?>
  <a class="btn btn-primary m-3" href="../admin-views/datos_estudiantes.php">Regresar</a>
</div>

<div class="container mt-4">
  <h3>Detalles del Estudiante (ID: <?php echo $estudiante_id; ?>)</h3>
  <ul class="nav nav-tabs" id="detalleTab" role="tablist">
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
  <div class="tab-content mt-3" id="detalleTabContent">
    <!-- Calificaciones -->
    <div class="tab-pane fade show active" id="calificaciones" role="tabpanel">
      <div class="d-flex justify-content-between">
        <h5>Calificaciones</h5>
        <button class="btn btn-sm btn-primary" id="btnAgregarCalificacion" data-bs-target="#modalCalificacion">Agregar Calificación</button>
      </div>
      <div id="tablaCalificaciones"></div>
    </div>
    <!-- Asistencias -->
    <div class="tab-pane fade" id="asistencias" role="tabpanel">
      <div class="d-flex justify-content-between">
        <h5>Asistencias</h5>
        <button class="btn btn-sm btn-primary" id="btnAgregarAsistencia">Agregar Asistencia</button>
      </div>
      <div id="tablaAsistencias"></div>
    </div>
    <!-- Comportamiento -->
    <div class="tab-pane fade" id="comportamiento" role="tabpanel">
      <div class="d-flex justify-content-between">
        <h5>Comportamiento</h5>
        <button class="btn btn-sm btn-primary" id="btnAgregarComportamiento">Agregar Comportamiento</button>
      </div>
      <div id="tablaComportamiento"></div>
    </div>
  </div>
</div>

<!-- === MODAL Agregar / Editar Calificación === -->
<div class="modal fade" id="modalCalificacion" tabindex="-1" aria-labelledby="modalCalificacionLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formCalificacion">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalCalificacionLabel">Agregar Calificación</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <!-- Campos ocultos para el CRUD -->
          <input type="hidden" name="tabla" value="calificaciones">
          <input type="hidden" name="estudiante_id" value="<?php echo $estudiante_id; ?>">
          <input type="hidden" name="accion" id="calificacion_accion" value="agregar">
          <input type="hidden" name="id" id="calificacion_id" value="">

          <div class="mb-3">
            <label for="calificacion_materia_id" class="form-label">Materia</label>
            <select class="form-select" name="materia_id" id="calificacion_materia_id" required>
              <option value="">-- Selecciona una materia --</option>
              <?php foreach($materiasInscritas as $mat): ?>
                <option value="<?php echo $mat['id']; ?>">
                  <?php echo htmlspecialchars($mat['nombre']); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Calificación</label>
            <input type="text" class="form-control" name="calificacion" id="calificacion_valor" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Fecha</label>
            <input type="date" class="form-control" name="fecha" id="calificacion_fecha" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-primary" id="btnGuardarCalificacion">Guardar</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- === MODAL Confirmar Eliminación === -->
<div class="modal fade" id="modalEliminarCalificacion" tabindex="-1" aria-labelledby="modalEliminarCalificacionLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalEliminarCalificacionLabel">Eliminar Calificación</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        ¿Seguro que deseas eliminar esta calificación?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-danger" id="btnConfirmarEliminarCalificacion">Eliminar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal para Agregar/Editar Asistencia -->
<div class="modal fade" id="modalAsistencia" tabindex="-1" aria-labelledby="modalAsistenciaLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formAsistencia">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalAsistenciaLabel">Agregar Asistencia</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <!-- NUEVOS campos ocultos con id para controlar acción e id -->
          <input type="hidden" name="tabla"   value="asistencias">
          <input type="hidden" name="estudiante_id" value="<?php echo $estudiante_id; ?>">
          <input type="hidden" name="accion"  id="asistencia_accion" value="agregar">
          <input type="hidden" name="id"      id="asistencia_id"   value="">

          <div class="mb-3">
            <label class="form-label">Fecha</label>
            <input type="date" class="form-control" name="fecha" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Estado</label>
            <select class="form-select" name="estado" required>
              <option value="presente">Presente</option>
              <option value="ausente">Ausente</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-primary" id="btnGuardarAsistencia">Guardar</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Modal Confirmar Eliminación de Asistencia -->
<div class="modal fade" id="modalEliminarAsistencia" tabindex="-1" aria-labelledby="modalEliminarAsistenciaLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalEliminarAsistenciaLabel">Eliminar Asistencia</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        ¿Seguro que deseas eliminar esta asistencia?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-danger" id="btnConfirmarEliminarAsistencia">Eliminar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal para Agregar/Editar Comportamiento -->
<div class="modal fade" id="modalComportamiento" tabindex="-1" aria-labelledby="modalComportamientoLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formComportamiento">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalComportamientoLabel">Agregar Comportamiento</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <!-- Campos ocultos para el CRUD -->
          <input type="hidden" name="tabla" value="comportamiento">
          <input type="hidden" name="estudiante_id" value="<?php echo $estudiante_id; ?>">
          <input type="hidden" name="accion" id="comportamiento_accion" value="agregar">
          <input type="hidden" name="id" id="comportamiento_id" value="">

          <div class="mb-3">
            <label for="comportamiento_descripcion" class="form-label">Descripción</label>
            <textarea class="form-control" id="comportamiento_descripcion" name="descripcion" required></textarea>
          </div>
          <div class="mb-3">
            <label for="comportamiento_fecha" class="form-label">Fecha</label>
            <input type="date" class="form-control" id="comportamiento_fecha" name="fecha" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-primary" id="btnGuardarComportamiento">Guardar</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Modal Confirmar Eliminación de Comportamiento -->
<div class="modal fade" id="modalEliminarComportamiento" tabindex="-1" aria-labelledby="modalEliminarComportamientoLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalEliminarComportamientoLabel">Eliminar Comportamiento</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        ¿Estás seguro de que deseas eliminar este registro de comportamiento?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-danger" id="btnConfirmarEliminarComportamiento">Eliminar</button>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS Bundle (incluye Popper) -->
<script src="../bootstrap/js/bootstrap.bundle.js"></script>
<script src="../js/gestionDetalleEstudiante.js"></script>
</body>
</html>
