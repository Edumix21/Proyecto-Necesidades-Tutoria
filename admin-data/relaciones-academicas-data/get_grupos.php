<?php
header('Content-Type: application/json');
require_once "../../conexion/conexion.php";
$conexion = conexion();

if(isset($_GET['id'])) {
    $materiaId = mysqli_real_escape_string($conexion, $_GET['id']);
    $mode = isset($_GET['mode']) ? $_GET['mode'] : 'tabs'; // Por defecto se usa 'tabs'
    $html = "";

    // Consulta para obtener los grupos de la materia
    $queryGrupos = "SELECT * FROM grupos_materia WHERE materia_id = '$materiaId'";
    $resultGrupos = mysqli_query($conexion, $queryGrupos);

    if(mysqli_num_rows($resultGrupos) > 0) {
        if($mode == 'tabs'){
            // Genera la estructura de pestañas (como en tu código actual)
            $html .= "<ul class='nav nav-tabs' id='gruposTab' role='tablist'>";
            $tabContent = "<div class='tab-content mt-3' id='gruposTabContent'>";
            $i = 0;
            while($grupo = mysqli_fetch_assoc($resultGrupos)) {
                $activeClass = ($i == 0) ? "active" : "";
                $ariaSelected = ($i == 0) ? "true" : "false";
                $tabId = "grupo-" . $grupo['id'];

                // Pestaña para cada grupo
                $html .= "<li class='nav-item' role='presentation'>";
                $html .= "<button class='nav-link $activeClass' data-grupo='{$grupo['id']}' id='{$tabId}-tab' data-bs-toggle='tab' data-bs-target='#{$tabId}' type='button' role='tab' aria-controls='{$tabId}' aria-selected='{$ariaSelected}'>";
                $html .= $grupo['codigo']; // Se muestra el código del grupo
                $html .= "</button></li>";

                // Generar el contenido para cada grupo: consulta los alumnos inscritos en este grupo
                $queryAlumnos = "SELECT e.id, e.nombre, e.matricula, e.email
                                 FROM estudiantes_materias em 
                                 JOIN estudiantes e ON em.estudiante_id = e.id
                                 WHERE em.grupo_id = '".$grupo['id']."'";
                $resultAlumnos = mysqli_query($conexion, $queryAlumnos);
                $numAlumnos = mysqli_num_rows($resultAlumnos);
                $tabContent .= "<div class='tab-pane fade show $activeClass' id='{$tabId}' role='tabpanel' aria-labelledby='{$tabId}-tab'>";
                $tabContent .= "<h6>" . $grupo['codigo'] . " - Total: " . $numAlumnos . " alumnos</h6>";
                if($numAlumnos > 0) {
                    $tabContent .= "<table class='table table-bordered'><thead><tr><th>ID</th><th>Nombre</th><th>Matrícula</th><th>Email</th></tr></thead><tbody>";
                    while($alumno = mysqli_fetch_assoc($resultAlumnos)){
                        $tabContent .= "<tr>";
                        $tabContent .= "<td>" . $alumno['id'] . "</td>";
                        $tabContent .= "<td>" . $alumno['nombre'] . "</td>";
                        $tabContent .= "<td>" . $alumno['matricula'] . "</td>";
                        $tabContent .= "<td>" . $alumno['email'] . "</td>";
                        $tabContent .= "</tr>";
                    }
                    $tabContent .= "</tbody></table>";
                } else {
                    $tabContent .= "<p>No hay alumnos inscritos en este grupo.</p>";
                }
                $tabContent .= "</div>";
                $i++;
            }
            $html .= "</ul>" . $tabContent . "</div>";
            // Devuelve con clave "grupos"
            echo json_encode(["grupos" => $html]);
        } else if($mode == 'options'){
            // Reiniciar el puntero de resultados para recorrer de nuevo
            mysqli_data_seek($resultGrupos, 0);
            while($grupo = mysqli_fetch_assoc($resultGrupos)){
                $html .= "<option value='" . $grupo['id'] . "'>" . $grupo['codigo'] . "</option>";
            }
            echo json_encode(["options" => $html]);
        }
    } else {
        $defaultText = ($mode == 'tabs') 
                        ? "<p>No se encontraron grupos para esta materia.</p>" 
                        : "<option value=''>No hay grupos disponibles</option>";
        echo json_encode([$mode == 'tabs' ? "grupos" : "options" => $defaultText]);
    }
} else {
    echo json_encode(["error" => "No se proporcionó el ID de la materia."]);
}
?>
