<?php
session_start();
require_once "../conexion/conexion.php";
$conexion = conexion();

// Total de estudiantes
$queryTotal = "SELECT COUNT(*) as total FROM estudiantes";
$resultTotal = mysqli_query($conexion, $queryTotal);
$rowTotal = mysqli_fetch_assoc($resultTotal);
$totalEstudiantes = $rowTotal['total'];

// Promedio general de calificaciones
$queryPromedio = "SELECT AVG(promedio) as promedio_general FROM (
    SELECT AVG(calificacion) as promedio
    FROM calificaciones
    GROUP BY estudiante_id
) as sub";
$resultPromedio = mysqli_query($conexion, $queryPromedio);
$rowPromedio = mysqli_fetch_assoc($resultPromedio);
$promedioGeneral = $rowPromedio['promedio_general'] ?? 0;
$promedioGeneral = number_format($promedioGeneral, 2);

// Contadores de estado de estudiantes según su promedio
$queryEstados = "
  SELECT
    COALESCE(SUM(CASE WHEN sub.promedio <  6.0 THEN 1 ELSE 0 END), 0) AS en_riesgo,
    COALESCE(SUM(CASE WHEN sub.promedio >= 6.0 
                    AND sub.promedio <  8.0 THEN 1 ELSE 0 END), 0) AS en_atencion
  FROM (
    SELECT estudiante_id, AVG(calificacion) as promedio
    FROM calificaciones
    GROUP BY estudiante_id
  ) as sub
";
$resultEstados = mysqli_query($conexion, $queryEstados);
$rowEstados    = mysqli_fetch_assoc($resultEstados);
$estudiantesEnRiesgo   = $rowEstados['en_riesgo'];
$estudiantesAtencion   = $rowEstados['en_atencion'];

// Listado de estudiantes con su promedio (usado para la tabla)
$queryEstudiantes = "
  SELECT e.id, e.nombre, e.matricula, AVG(c.calificacion) as promedio
    FROM estudiantes e
    LEFT JOIN calificaciones c ON e.id = c.estudiante_id
   GROUP BY e.id, e.nombre, e.matricula
";
$resultEstudiantes = mysqli_query($conexion, $queryEstudiantes);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pestaña de Administrador</title>
  <link rel="stylesheet" href="../bootstrap/css/bootstrap.css">
  <style>
    body { background-color: #f8f9fa; }
    .card { margin-bottom: 1rem; }
  </style>
</head>
<body>
  <?php include '../utilities/sidebar.php'; ?>

  <div class="container mt-4">
    <div class="row">
      <!-- Estadísticas Resumidas -->
      <div class="col-md-6">
        <div class="card shadow">
          <div class="card-header bg-light">
            <h5 class="card-title">Estadísticas Resumidas</h5>
          </div>
          <div class="card-body">
            <p class="card-text">
              Total de estudiantes: <strong><?= $totalEstudiantes ?></strong>
            </p>
            <p class="card-text">
              Estudiantes en riesgo: <strong><?= $estudiantesEnRiesgo ?></strong>
            </p>
            <p class="card-text">
              Estudiantes que requieren atención: <strong><?= $estudiantesAtencion ?></strong>
            </p>
            <p class="card-text">
              Promedio general: <strong><?= $promedioGeneral ?></strong>
            </p>
          </div>
        </div>
      </div>

      <!-- Tabla de Estudiantes -->
      <div class="col-md-6">
        <div class="card shadow">
          <div class="card-header bg-light">
            <h5 class="card-title">Tabla de Estudiantes</h5>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>Nombre</th>
                    <th>Matrícula</th>
                    <th>Promedio</th>
                    <th>Estado</th>
                  </tr>
                </thead>
                <tbody>
                  <?php while($row = mysqli_fetch_assoc($resultEstudiantes)): 
                    $prom = $row['promedio'] ?? 0;
                    $prom = number_format($prom, 2);
                    if($prom <  6.0) {
                      $estado = '<span class="badge bg-danger">En Riesgo</span>';
                    } elseif($prom <  8.0) {
                      $estado = '<span class="badge bg-warning">Atención</span>';
                    } else {
                      $estado = '<span class="badge bg-success">Bueno</span>';
                    }
                  ?>
                    <tr>
                      <td><?= htmlspecialchars($row['nombre']) ?></td>
                      <td><?= htmlspecialchars($row['matricula']) ?></td>
                      <td><?= $prom ?></td>
                      <td><?= $estado ?></td>
                    </tr>
                  <?php endwhile; ?>
                </tbody>
              </table>
            </div>
            <div class="alert alert-info mt-3" role="alert">
              Notificaciones importantes se mostrarán aquí.
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="../bootstrap/js/bootstrap.bundle.js"></script>
</body>
</html>
