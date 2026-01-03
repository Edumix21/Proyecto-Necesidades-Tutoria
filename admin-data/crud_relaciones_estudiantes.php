<?php
require_once "../conexion/conexion.php";
$conexion = conexion();

$accion = isset($_POST['accion']) ? $_POST['accion'] : '';

switch ($accion) {
    case 'agregar':
        // Se espera que se envíen 'estudiante_id' y 'grupo_id'
        $estudiante_id = mysqli_real_escape_string($conexion, $_POST['estudiante_id']);
        $grupo_id = mysqli_real_escape_string($conexion, $_POST['grupo_id']);
        
        // Insertar la relación usando grupo_id
        $sql = "INSERT INTO estudiantes_materias (estudiante_id, grupo_id) VALUES ('$estudiante_id', '$grupo_id')";
        $result = mysqli_query($conexion, $sql);
        echo $result ? "1" : "0";
        break;
        
    case 'eliminar':
        // Se espera que se envíen 'estudiante_id' y 'grupo_id'
        $estudiante_id = mysqli_real_escape_string($conexion, $_POST['estudiante_id']);
        $grupo_id = mysqli_real_escape_string($conexion, $_POST['grupo_id']);
        
        // Eliminar la relación
        $sql = "DELETE FROM estudiantes_materias WHERE estudiante_id = '$estudiante_id' AND grupo_id = '$grupo_id'";
        $result = mysqli_query($conexion, $sql);
        echo $result ? "1" : "0";
        break;
        
    default:
        echo "Acción no reconocida";
        break;
}
?>
