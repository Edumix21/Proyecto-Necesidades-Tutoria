<?php
session_start();
require_once "../conexion/conexion.php";
$conexion = conexion();

// Claves que vamos a manejar
$keys = [
  'escala_calificacion',
  'tipos_asistencia',
  'modo_oscuro',
  'idioma_predeterminado'
];
// Obtenemos valores actuales
$in = "'".implode("','", $keys)."'";
$qr = "SELECT clave, valor FROM configuracion WHERE clave IN ($in)";
$res = mysqli_query($conexion, $qr);
$config = [];
while($row = mysqli_fetch_assoc($res)) {
  $config[$row['clave']] = $row['valor'];
}
// Valores por defecto
$escala   = $config['escala_calificacion']   ?? '0-10';
$tipos    = json_decode($config['tipos_asistencia']   ?? '["presente","ausente"]', true);
$modo     = $config['modo_oscuro']           ?? '0';
$idioma   = $config['idioma_predeterminado'] ?? 'es';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Configuración del Sistema</title>
  <link rel="stylesheet" href="../bootstrap/css/bootstrap.css">
  <link rel="stylesheet" type ="text/css" href="../css/alertify.css">
  <link rel="stylesheet" type ="text/css" href="../css/themes/default.css">
  <script src="../librerias/jquery-3.7.1.js"></script>
  <script src="../librerias/alertify.js"></script>
  <script src="../librerias/alertify.min.js"></script>
  <style>body{background:#f8f9fa;} .card{margin-bottom:1rem;}</style>
  <!-- Inyectamos la variable para JS -->
  <script>const ESTUDIANTE_ID = null; const CONFIG_KEYS = <?= json_encode($keys) ?>;</script>
</head>
<body>
  
<!-- Offcanvas Sidebar -->
<?php include '../utilities/sidebar.php'; ?>

  <div class="container mt-4">
    <h3>Configuración del Sistema</h3>
    <div class="card p-3">
      <form id="formConfig">
        <!-- Escala de Calificación -->
        <div class="mb-3">
          <label class="form-label">Escala de Calificación</label>
          <select class="form-select" id="escala_calificacion" name="escala_calificacion">
            <option value="0-10" <?= $escala==='0-10'?'selected':'' ?>>0–10</option>
            <option value="0-100" <?= $escala==='0-100'?'selected':'' ?>>0–100</option>
            <option value="A-F" <?= $escala==='A-F'?'selected':'' ?>>A–F</option>
          </select>
        </div>
        <!-- Tipos de Asistencia -->
        <div class="mb-3">
          <label class="form-label">Tipos de Asistencia</label><br>
          <?php foreach(['presente','ausente','justificado'] as $t): ?>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="checkbox" id="asist_<?= $t ?>"
                name="tipos_asistencia[]" value="<?= $t ?>"
                <?= in_array($t,$tipos)?'checked':'' ?>>
              <label class="form-check-label" for="asist_<?= $t ?>"><?= ucfirst($t) ?></label>
            </div>
          <?php endforeach; ?>
        </div>
        <!-- Modo Oscuro -->
        <div class="mb-3 form-check form-switch">
          <input class="form-check-input" type="checkbox" id="modo_oscuro" name="modo_oscuro"
            <?= $modo==='1'?'checked':'' ?>>
          <label class="form-check-label" for="modo_oscuro">Modo Oscuro</label>
        </div>
        <!-- Idioma Predeterminado -->
        <div class="mb-3">
          <label class="form-label">Idioma Predeterminado</label>
          <select class="form-select" id="idioma_predeterminado" name="idioma_predeterminado">
            <option value="es" <?= $idioma==='es'?'selected':'' ?>>Español</option>
            <option value="en" <?= $idioma==='en'?'selected':'' ?>>Inglés</option>
            <option value="fr" <?= $idioma==='fr'?'selected':'' ?>>Francés</option>
          </select>
        </div>
        <button type="button" class="btn btn-primary" id="btnGuardarConfig">Guardar Cambios</button>
      </form>
    </div>
  </div>

    <!-- Bootstrap JS Bundle (incluye Popper) -->
    <script src="../bootstrap/js/bootstrap.bundle.js"></script>
  <script src="../js/configuracion.js"></script>
</body>
</html>