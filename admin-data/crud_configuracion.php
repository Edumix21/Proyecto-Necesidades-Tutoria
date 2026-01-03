<?php
require_once "../conexion/conexion.php";
$conexion = conexion();

// Esperamos POST con 'accion' == 'update'
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Recibimos todos los campos del form
  $escala = mysqli_real_escape_string($conexion, $_POST['escala_calificacion']);
  $tipos  = json_encode($_POST['tipos_asistencia'] ?? []);
  $modo   = isset($_POST['modo_oscuro']) ? '1' : '0';
  $idioma = mysqli_real_escape_string($conexion, $_POST['idioma_predeterminado']);

  // REPLACE INTO para insertar o actualizar
  $sqls = [
    "REPLACE INTO configuracion (clave,valor) VALUES ('escala_calificacion','$escala')",
    "REPLACE INTO configuracion (clave,valor) VALUES ('tipos_asistencia','$tipos')",
    "REPLACE INTO configuracion (clave,valor) VALUES ('modo_oscuro','$modo')",
    "REPLACE INTO configuracion (clave,valor) VALUES ('idioma_predeterminado','$idioma')",
  ];
  $ok = true;
  foreach ($sqls as $sql) {
    if (!mysqli_query($conexion, $sql)) {
      $ok = false;
      break;
    }
  }
  header('Content-Type: application/json');
  echo json_encode(['success'=>$ok]);
  exit();
}
