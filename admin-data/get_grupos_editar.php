<?php
header('Content-Type: application/json');
require_once "../conexion/conexion.php";
$conexion = conexion();

if(isset($_GET['id'])){
    $materiaId = mysqli_real_escape_string($conexion, $_GET['id']);
    $html = "";
    
    // Consulta para obtener los grupos de la materia
    $query = "SELECT * FROM grupos_materia WHERE materia_id = '$materiaId'";
    $result = mysqli_query($conexion, $query);
    
    if(mysqli_num_rows($result) > 0) {
        while($grupo = mysqli_fetch_assoc($result)){
            $html .= '<div class="row grupo-input mb-2 align-items-center">';
            $html .= '<input type="hidden" name="grupoIdEditar[]" value="' . $grupo['id'] . '">';
            $html .= '  <div class="col">';
            $html .= '    <input type="text" name="grupoEditar[]" class="form-control" placeholder="Código del grupo" value="' . htmlspecialchars($grupo['codigo']) . '" required>';
            $html .= '  </div>';
            $html .= '  <div class="col">';
            $html .= '    <input type="text" name="aulaEditar[]" class="form-control" placeholder="Aula" value="' . htmlspecialchars($grupo['aula']) . '">';
            $html .= '  </div>';
            $html .= '  <div class="col">';
            $html .= '    <input type="text" name="horarioEditar[]" class="form-control" placeholder="Horario" value="' . htmlspecialchars($grupo['horario']) . '">';
            $html .= '  </div>';
            $html .= '  <div class="col-auto">';
            $html .= '    <button type="button" class="btn btn-danger btn-sm eliminarGrupoEditar"><i class="bi bi-x-circle"></i> Eliminar</button>';
            $html .= '  </div>';
            $html .= '</div>';
        }
    } else {
        // Si no hay grupos, se puede dejar un bloque vacío o un mensaje.
        $html = "";
    }
    echo json_encode(["html" => $html]);
} else {
    echo json_encode(["error" => "No se proporcionó el ID de la materia."]);
}
?>
