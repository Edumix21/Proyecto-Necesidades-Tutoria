<?php
require_once "../conexion/conexion.php";
$conexion = conexion();

$accion = isset($_POST['accion']) ? $_POST['accion'] : '';

switch ($accion) {
    case 'agregar':
        // Se espera que se envíen 'docente_id', 'materia_id' y 'grupo_id'
        $docente_id = mysqli_real_escape_string($conexion, $_POST['docente_id']);
        $materia_id = mysqli_real_escape_string($conexion, $_POST['materia_id']);
        $grupo_id = mysqli_real_escape_string($conexion, $_POST['grupo_id']);
        
        // Insertar la relación, incluyendo el grupo asignado
        $sql = "INSERT INTO docentes_materias (docente_id, materia_id, grupo_id) 
                VALUES ('$docente_id', '$materia_id', '$grupo_id')";
        $result = mysqli_query($conexion, $sql);
        echo $result ? "1" : "0";
        break;
        
    case 'eliminar':
        // Se espera que se envíen 'docente_id' y 'materia_id'
        $docente_id = mysqli_real_escape_string($conexion, $_POST['docente_id']);
        $materia_id = mysqli_real_escape_string($conexion, $_POST['materia_id']);
        // En la eliminación, podrías agregar el grupo_id para que se elimine la relación específica.
        $grupo_id = mysqli_real_escape_string($conexion, $_POST['grupo_id']);
        
        $sql = "DELETE FROM docentes_materias 
                WHERE docente_id = '$docente_id' 
                  AND materia_id = '$materia_id'
                  AND grupo_id = '$grupo_id'";
        $result = mysqli_query($conexion, $sql);
        echo $result ? "1" : "0";
        break;
        
    default:
        echo "Acción no reconocida";
        break;
}
?>
