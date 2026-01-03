<?php
require_once "../../conexion/conexion.php";
$conexion = conexion();

if (isset($_GET['id'])) {
    $materiaId = mysqli_real_escape_string($conexion, $_GET['id']);
    $query = "SELECT u.id, u.nombre
              FROM usuarios u
              INNER JOIN docentes_materias dm ON u.id = dm.docente_id
              WHERE dm.materia_id = '$materiaId'";
    $result = mysqli_query($conexion, $query);
    $html = "";
    if(mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)){
            $html .= "<option value='" . $row['id'] . "'>" . $row['nombre'] . "</option>";
        }
    } else {
        $html = "<option value=''>No hay docentes vinculados</option>";
    }
    echo json_encode(array("options" => $html));
} else {
    echo json_encode(array("error" => "No se proporcionó el ID de la materia."));
}
?>