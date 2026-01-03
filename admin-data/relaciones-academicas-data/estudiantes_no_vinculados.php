<?php
require_once "../../conexion/conexion.php";
$conexion = conexion();

if (isset($_GET['grupo_id'])) {
    $grupoId = mysqli_real_escape_string($conexion, $_GET['grupo_id']);
    
    // Primero, obtenemos el materia_id correspondiente al grupo actual
    $queryMateria = "SELECT materia_id FROM grupos_materia WHERE id = '$grupoId'";
    $resultMateria = mysqli_query($conexion, $queryMateria);
    if(mysqli_num_rows($resultMateria) > 0) {
        $rowMateria = mysqli_fetch_assoc($resultMateria);
        $materiaId = $rowMateria['materia_id'];
    } else {
        echo json_encode(array("error" => "Grupo no encontrado."));
        exit();
    }
    
    // Obtenemos la lista de estudiantes que ya están vinculados en algún grupo de esa materia
    $queryVinculados = "SELECT em.estudiante_id
                        FROM estudiantes_materias em
                        JOIN grupos_materia gm ON em.grupo_id = gm.id
                        WHERE gm.materia_id = '$materiaId'";
    $resultVinculados = mysqli_query($conexion, $queryVinculados);
    $idsVinculados = array();
    while ($row = mysqli_fetch_assoc($resultVinculados)) {
        $idsVinculados[] = $row['estudiante_id'];
    }
    
    // Para debug (puedes descomentar la siguiente línea para ver el arreglo):
    //error_log("Estudiantes vinculados: " . print_r($idsVinculados, true));
    
    // Si no hay estudiantes vinculados, hacemos la consulta sin la cláusula NOT IN
    if(count($idsVinculados) == 0){
        $query = "SELECT e.id, e.nombre FROM estudiantes e";
    } else {
        $idsVinculadosStr = implode(",", $idsVinculados);
        $query = "SELECT e.id, e.nombre FROM estudiantes e WHERE e.id NOT IN ($idsVinculadosStr)";
    }
    
    $result = mysqli_query($conexion, $query);
    $html = "";
    if(mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)){
            $html .= "<option value='" . $row['id'] . "'>" . $row['nombre'] . "</option>";
        }
    } else {
        $html = "<option value=''>No hay estudiantes disponibles</option>";
    }
    echo json_encode(array("options" => $html));
} else {
    echo json_encode(array("error" => "No se proporcionó el ID del grupo."));
}
?>
