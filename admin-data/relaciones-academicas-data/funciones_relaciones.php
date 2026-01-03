<?php

function obtenerDocentesPorMateria($conexion) {
    $query = "SELECT m.id AS materia_id, m.nombre AS materia, COUNT(dm.docente_id) AS total_docentes
              FROM materias m
              LEFT JOIN docentes_materias dm ON m.id = dm.materia_id
              GROUP BY m.id, m.nombre";
    return mysqli_query($conexion, $query);
}

function obtenerEstudiantesPorMateria($conexion) {
    $query = "SELECT m.id AS materia_id, m.nombre AS materia, COUNT(em.estudiante_id) AS total_estudiantes
              FROM materias m
              LEFT JOIN grupos_materia gm ON m.id = gm.materia_id
              LEFT JOIN estudiantes_materias em ON gm.id = em.grupo_id
              GROUP BY m.id, m.nombre";
    return mysqli_query($conexion, $query);
}

?>
