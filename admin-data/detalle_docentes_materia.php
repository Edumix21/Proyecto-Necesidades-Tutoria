<?php
header('Content-Type: application/json');
require_once "../conexion/conexion.php";
$conexion = conexion();

if(isset($_GET['id'])) {
    $materiaId = mysqli_real_escape_string($conexion, $_GET['id']);
    $html = "";
    
    // Consulta para obtener los docentes asignados a la materia,
    // uniendo la tabla de grupos para obtener el código del grupo asignado
    $query = "SELECT u.id AS docente_id, u.nombre, u.usuario, u.email, gm.codigo AS grupo_codigo
              FROM docentes_materias dm
              JOIN usuarios u ON dm.docente_id = u.id
              LEFT JOIN grupos_materia gm ON dm.grupo_id = gm.id
              WHERE dm.materia_id = '$materiaId'";
    $result = mysqli_query($conexion, $query);
    
    if(mysqli_num_rows($result) > 0) {
        $html .= "<table class='table table-bordered'>";
        $html .= "<thead><tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Usuario</th>
                    <th>Email</th>
                    <th>Grupo</th>
                  </tr></thead><tbody>";
        while($row = mysqli_fetch_assoc($result)) {
            $html .= "<tr>";
            $html .= "<td>" . $row['docente_id'] . "</td>";
            $html .= "<td>" . $row['nombre'] . "</td>";
            $html .= "<td>" . $row['usuario'] . "</td>";
            $html .= "<td>" . $row['email'] . "</td>";
            // Muestra el código del grupo o "Sin asignar" si no existe
            $html .= "<td>" . (!empty($row['grupo_codigo']) ? $row['grupo_codigo'] : "Sin asignar") . "</td>";
            $html .= "</tr>";
        }
        $html .= "</tbody></table>";
    } else {
        $html = "<p>No hay docentes asignados a esta materia.</p>";
    }
    
    echo json_encode(array("docentes" => $html));
} else {
    echo json_encode(array("error" => "No se proporcionó el ID de la materia."));
}
?>

