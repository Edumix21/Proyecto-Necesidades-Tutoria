<?php
header('Content-Type: application/json');
require_once "../conexion/conexion.php";
$conexion = conexion();

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conexion, $_GET['id']);
    $respuesta = array();

    // -------------------- Calificaciones --------------------
    // Se selecciona m.id como materia_id para poder usarlo en el enlace
    $queryCalificaciones = "SELECT m.id AS materia_id, m.nombre AS asignatura, c.calificacion, c.fecha 
                             FROM calificaciones c 
                             JOIN materias m ON c.materia_id = m.id 
                             WHERE c.estudiante_id = '$id'";
    $resultCalificaciones = mysqli_query($conexion, $queryCalificaciones);
    $htmlCalificaciones = "";
    if (mysqli_num_rows($resultCalificaciones) > 0) {
        $htmlCalificaciones .= "<table class='table table-bordered'>";
        $htmlCalificaciones .= "<thead><tr><th>Asignatura</th><th>Calificación</th><th>Fecha</th></tr></thead><tbody>";
        while ($row = mysqli_fetch_assoc($resultCalificaciones)) {
            $materiaId = $row['materia_id'];
            $asignatura = $row['asignatura'];
            $htmlCalificaciones .= "<tr>";
            // Ahora el nombre de la asignatura es un hipervínculo
            $htmlCalificaciones .= "<td><a class='custom-link' href='gestion_materias.php?id=$materiaId'>$asignatura</a></td>";
            $htmlCalificaciones .= "<td>" . $row['calificacion'] . "</td>";
            $htmlCalificaciones .= "<td>" . $row['fecha'] . "</td>";
            $htmlCalificaciones .= "</tr>";
        }
        $htmlCalificaciones .= "</tbody></table>";
    } else {
        $htmlCalificaciones = "<p>No hay calificaciones registradas.</p>";
    }
    $respuesta["calificaciones"] = $htmlCalificaciones;

    // -------------------- Asistencias --------------------
    $queryAsistencias = "SELECT fecha, estado FROM asistencias WHERE estudiante_id = '$id'";
    $resultAsistencias = mysqli_query($conexion, $queryAsistencias);
    $htmlAsistencias = "";
    if (mysqli_num_rows($resultAsistencias) > 0) {
        $htmlAsistencias .= "<table class='table table-bordered'>";
        $htmlAsistencias .= "<thead><tr><th>Fecha</th><th>Estado</th></tr></thead><tbody>";
        while ($row = mysqli_fetch_assoc($resultAsistencias)) {
            $htmlAsistencias .= "<tr>";
            $htmlAsistencias .= "<td>" . $row['fecha'] . "</td>";
            $htmlAsistencias .= "<td>" . ucfirst($row['estado']) . "</td>";
            $htmlAsistencias .= "</tr>";
        }
        $htmlAsistencias .= "</tbody></table>";
    } else {
        $htmlAsistencias = "<p>No hay registros de asistencia.</p>";
    }
    $respuesta["asistencias"] = $htmlAsistencias;

    // -------------------- Comportamiento --------------------
    $queryComportamiento = "SELECT descripcion, fecha FROM comportamiento WHERE estudiante_id = '$id'";
    $resultComportamiento = mysqli_query($conexion, $queryComportamiento);
    $htmlComportamiento = "";
    if (mysqli_num_rows($resultComportamiento) > 0) {
        $htmlComportamiento .= "<table class='table table-bordered'>";
        $htmlComportamiento .= "<thead><tr><th>Descripción</th><th>Fecha</th></tr></thead><tbody>";
        while ($row = mysqli_fetch_assoc($resultComportamiento)) {
            $htmlComportamiento .= "<tr>";
            $htmlComportamiento .= "<td>" . $row['descripcion'] . "</td>";
            $htmlComportamiento .= "<td>" . $row['fecha'] . "</td>";
            $htmlComportamiento .= "</tr>";
        }
        $htmlComportamiento .= "</tbody></table>";
    } else {
        $htmlComportamiento = "<p>No hay registros de comportamiento.</p>";
    }
    $respuesta["comportamiento"] = $htmlComportamiento;

    echo json_encode($respuesta);
} else {
    echo json_encode(["error" => "No se proporcionó el ID del estudiante."]);
}
?>
