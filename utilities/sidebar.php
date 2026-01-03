<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!-- Offcanvas Sidebar -->
<button class="btn btn-primary m-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarOffcanvas" aria-controls="sidebarOffcanvas">
    Menú
  </button>
<div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarOffcanvas" aria-labelledby="sidebarOffcanvasLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="sidebarOffcanvasLabel">
      <?php
      if(isset($_SESSION['tipo'])) {
          switch($_SESSION['tipo']) {
              case 'admin':
                  echo "Administrador";
                  break;
              case 'docente':
                  echo "Docente";
                  break;
              case 'estudiante':
                  echo "Estudiante";
                  break;
              default:
                  echo "Usuario";
                  break;
          }
      } else {
          echo "Usuario";
      }
      ?>
    </h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
  </div>
  <div class="offcanvas-body">
    <div class="d-grid gap-2">
      <?php if(isset($_SESSION['tipo']) && $_SESSION['tipo'] == 'admin'): ?>
        <a class="btn btn-outline-primary" href="../admin-views/admin.php">Inicio</a>
        <a class="btn btn-outline-primary" href="../admin-views/gestion_usuarios.php">Gestión de Usuarios</a>
        <a class="btn btn-outline-primary" href="../admin-views/datos_estudiantes.php">Datos de Estudiantes</a>
        <a class="btn btn-outline-primary" href="../admin-views/gestion_materias.php">Gestión de Materias</a>
        <a class="btn btn-outline-primary" href="../admin-views/relaciones_academicas.php">Relaciones Academicas</a>
        <a class="btn btn-outline-primary" href="../admin-views/gestion_estudiantes.php">Información Estudiantes</a>
        <a class="btn btn-outline-primary" href="../admin-views/interfaz_probabilidades.php">Interfaz Probabilidades</a>
        <a class="btn btn-outline-primary" href="../admin-views/configuracion_sistema.php">Configuración del Sistema</a>
      <?php elseif(isset($_SESSION['tipo']) && $_SESSION['tipo'] == 'docente'): ?>
        <a class="btn btn-outline-primary" href="docente.php">Inicio</a>
        <a class="btn btn-outline-primary" href="mis_materias.php">Mis Materias</a>
        <a class="btn btn-outline-primary" href="recomendaciones.php">Recomendaciones</a>
      <?php elseif(isset($_SESSION['tipo']) && $_SESSION['tipo'] == 'estudiante'): ?>
        <a class="btn btn-outline-primary" href="alumno.php">Inicio</a>
        <a class="btn btn-outline-primary" href="mis_materias.php">Mis Materias</a>
        <a class="btn btn-outline-primary" href="datos_personales.php">Datos Personales</a>
        <a class="btn btn-outline-primary" href="recomendaciones.php">Recomendaciones</a>
      <?php endif; ?>
      <a class="btn btn-outline-danger" href="logout.php">Cerrar Sesión</a>
    </div>
  </div>
</div>
