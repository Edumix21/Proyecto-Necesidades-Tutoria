<?php
header('Content-Type: application/json');
require_once "../conexion/conexion.php";
$conexion = conexion();

if(isset($_GET['id'])){
    $id = mysqli_real_escape_string($conexion, $_GET['id']);
    // Ajusta la consulta según las columnas reales de tu tabla
    $query = "SELECT id, nombre, matricula, email, edad, trabaja, vive_con, anio_escolar, direccion, relacion_padres, hermanos, antecedentes_academicos FROM estudiantes WHERE id = '$id'";
    $result = mysqli_query($conexion, $query);
    if($result && mysqli_num_rows($result) > 0){
        $datos = mysqli_fetch_assoc($result);
        echo json_encode(["success" => true, "datos" => $datos]);
    } else {
        echo json_encode(["success" => false, "error" => "Estudiante no encontrado"]);
    }
} else {
    echo json_encode(["success" => false, "error" => "No se proporcionó el ID del estudiante."]);
}
?>
