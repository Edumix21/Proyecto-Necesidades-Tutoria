<?php
header('Content-Type: application/json');
require_once "../conexion/conexion.php";
$conexion = conexion();

if(isset($_GET['id'])) {
    $materiaId = mysqli_real_escape_string($conexion, $_GET['id']);
    $html = "";
    
    // Consulta para obtener los alumnos inscritos en la materia
    $query = "SELECT e.id AS estudiante_id, e.nombre, e.matricula, e.email
              FROM estudiantes_materias em
              JOIN estudiantes e ON em.estudiante_id = e.id
              WHERE em.materia_id = '$materiaId'";
    $result = mysqli_query($conexion, $query);
    
    if(mysqli_num_rows($result) > 0) {
        $html .= "<table class='table table-bordered'>";
        $html .= "<thead><tr><th>ID</th><th>Nombre</th><th>Matrícula</th><th>Email</th></tr></thead><tbody>";
        while($row = mysqli_fetch_assoc($result)) {
            $html .= "<tr>";
            $html .= "<td>" . $row['estudiante_id'] . "</td>";
            $html .= "<td>" . $row['nombre'] . "</td>";
            $html .= "<td>" . $row['matricula'] . "</td>";
            $html .= "<td>" . $row['email'] . "</td>";
            $html .= "</tr>";
        }
        $html .= "</tbody></table>";
    } else {
        $html = "<p>No hay alumnos inscritos en esta materia.</p>";
    }
    
    echo json_encode(array("inscripciones" => $html));
} else {
    echo json_encode(array("error" => "No se proporcionó el ID de la materia."));
}
?>
