<?php
require_once "../../conexion/conexion.php";
$conexion = conexion();

if(isset($_GET['grupo_id'])){
    $grupoId = mysqli_real_escape_string($conexion, $_GET['grupo_id']);
    $query = "SELECT e.id, e.nombre 
              FROM estudiantes e 
              INNER JOIN estudiantes_materias em ON e.id = em.estudiante_id 
              WHERE em.grupo_id = '$grupoId'";
    $result = mysqli_query($conexion, $query);
    $html = "";
    if(mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)){
            $html .= "<option value='" . $row['id'] . "'>" . $row['nombre'] . "</option>";
        }
    } else {
        $html = "<option value=''>No hay estudiantes inscritos</option>";
    }
    echo json_encode(array("options" => $html));
} else {
    echo json_encode(array("error" => "No se proporcionó el ID del grupo."));
}
?>
