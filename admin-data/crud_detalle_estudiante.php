<?php
require_once "../conexion/conexion.php";
$conexion = conexion();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // GET: devolver tabla de calificaciones o asistencias
    $estudiante_id = isset($_GET['estudiante_id'])
        ? mysqli_real_escape_string($conexion, $_GET['estudiante_id'])
        : 0;
    $tabla = isset($_GET['tabla'])
        ? mysqli_real_escape_string($conexion, $_GET['tabla'])
        : '';

    $html = "";

    if ($tabla === "calificaciones") {
        $query = "
          SELECT 
            c.id,
            m.nombre   AS materia,
            c.calificacion,
            c.fecha
          FROM calificaciones c
          JOIN materias m 
            ON c.materia_id = m.id
          WHERE c.estudiante_id = '$estudiante_id'
          ORDER BY c.fecha DESC
        ";
        $result = mysqli_query($conexion, $query);

        $html  = "<table class='table table-bordered'>
                    <thead>
                      <tr>
                        <th>ID</th>
                        <th>Materia</th>
                        <th>Calificación</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                      </tr>
                    </thead>
                    <tbody>";
        while ($row = mysqli_fetch_assoc($result)) {
            $id            = $row['id'];
            $materia       = htmlspecialchars($row['materia']);
            $calificacion  = $row['calificacion'];
            $fecha         = $row['fecha'];
            $html .= "<tr>
                        <td>{$id}</td>
                        <td>{$materia}</td>
                        <td>{$calificacion}</td>
                        <td>{$fecha}</td>
                        <td>
                          <button class='btn btn-sm btn-warning btnEditarCalificacion' data-id='{$id}'>
                            Editar
                          </button>
                          <button class='btn btn-sm btn-danger btnEliminarCalificacion' data-id='{$id}'>
                            Eliminar
                          </button>
                        </td>
                      </tr>";
        }
        $html .= "</tbody></table>";
        echo json_encode([ "success" => true, "html" => $html ]);
        exit();
    }
    elseif ($tabla === "asistencias") {
        $query = "
          SELECT 
            a.id,
            a.fecha,
            a.estado
          FROM asistencias a
          WHERE a.estudiante_id = '$estudiante_id'
          ORDER BY a.fecha DESC
        ";
        $result = mysqli_query($conexion, $query);

        $html  = "<table class='table table-bordered'>
                    <thead>
                      <tr>
                        <th>ID</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                      </tr>
                    </thead>
                    <tbody>";
        while ($row = mysqli_fetch_assoc($result)) {
            $id     = $row['id'];
            $fecha  = $row['fecha'];
            $estado = htmlspecialchars($row['estado']);
            $html .= "<tr>
                        <td>{$id}</td>
                        <td>{$fecha}</td>
                        <td>{$estado}</td>
                        <td>
                          <button class='btn btn-sm btn-warning btnEditarAsistencia' data-id='{$id}'>
                            Editar
                          </button>
                          <button class='btn btn-sm btn-danger btnEliminarAsistencia' data-id='{$id}'>
                            Eliminar
                          </button>
                        </td>
                      </tr>";
        }
        $html .= "</tbody></table>";
        echo json_encode([ "success" => true, "html" => $html ]);
        exit();
    }
    elseif ($tabla === "comportamiento") {
        // **Nueva sección Comportamiento (GET)**
        $query = "
          SELECT 
            co.id,
            co.descripcion,
            co.fecha
          FROM comportamiento co
          WHERE co.estudiante_id = '$estudiante_id'
          ORDER BY co.fecha DESC
        ";
        $result = mysqli_query($conexion, $query);

        $html  = "<table class='table table-bordered'>
                    <thead>
                      <tr>
                        <th>ID</th>
                        <th>Descripción</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                      </tr>
                    </thead>
                    <tbody>";
        while ($row = mysqli_fetch_assoc($result)) {
            $id    = $row['id'];
            $desc  = htmlspecialchars($row['descripcion']);
            $fecha = $row['fecha'];
            $html .= "<tr>
                        <td>{$id}</td>
                        <td>{$desc}</td>
                        <td>{$fecha}</td>
                        <td>
                          <button class='btn btn-sm btn-warning btnEditarComportamiento' data-id='{$id}'>
                            Editar
                          </button>
                          <button class='btn btn-sm btn-danger btnEliminarComportamiento' data-id='{$id}'>
                            Eliminar
                          </button>
                        </td>
                      </tr>";
        }
        $html .= "</tbody></table>";
        echo json_encode([ "success" => true, "html" => $html ]);
        exit();
    }
    else {
        echo json_encode([ "success" => false, "html" => "<p>Tabla no reconocida</p>" ]);
        exit();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // POST: CRUD para calificaciones y asistencias
    $tabla  = isset($_POST['tabla'])
        ? mysqli_real_escape_string($conexion, $_POST['tabla'])
        : '';
    $accion = isset($_POST['accion'])
        ? $_POST['accion']
        : '';

    if ($tabla === "calificaciones") {
        if ($accion === "agregar") {
            $estudiante_id = mysqli_real_escape_string($conexion, $_POST['estudiante_id']);
            $materia_id    = mysqli_real_escape_string($conexion, $_POST['materia_id']);
            $calificacion  = mysqli_real_escape_string($conexion, $_POST['calificacion']);
            $fecha         = mysqli_real_escape_string($conexion, $_POST['fecha']);
            $sql = "
              INSERT INTO calificaciones
                (estudiante_id, materia_id, calificacion, fecha)
              VALUES
                ('$estudiante_id','$materia_id','$calificacion','$fecha')
            ";
            echo mysqli_query($conexion, $sql) ? "1" : "0";

        } elseif ($accion === "editar") {
            $id            = mysqli_real_escape_string($conexion, $_POST['id']);
            $materia_id    = mysqli_real_escape_string($conexion, $_POST['materia_id']);
            $calificacion  = mysqli_real_escape_string($conexion, $_POST['calificacion']);
            $fecha         = mysqli_real_escape_string($conexion, $_POST['fecha']);
            $sql = "
              UPDATE calificaciones
                 SET materia_id   = '$materia_id',
                     calificacion = '$calificacion',
                     fecha        = '$fecha'
               WHERE id = '$id'
            ";
            echo mysqli_query($conexion, $sql) ? "1" : "0";

        } elseif ($accion === "eliminar") {
            $id  = mysqli_real_escape_string($conexion, $_POST['id']);
            $sql = "DELETE FROM calificaciones WHERE id = '$id'";
            echo mysqli_query($conexion, $sql) ? "1" : "0";

        } else {
            echo "Acción no reconocida";
        }
    }
    elseif ($tabla === "asistencias") {
        if ($accion === "agregar") {
            $estudiante_id = mysqli_real_escape_string($conexion, $_POST['estudiante_id']);
            $fecha         = mysqli_real_escape_string($conexion, $_POST['fecha']);
            $estado        = mysqli_real_escape_string($conexion, $_POST['estado']);
            $sql = "
              INSERT INTO asistencias
                (estudiante_id, fecha, estado)
              VALUES
                ('$estudiante_id','$fecha','$estado')
            ";
            echo mysqli_query($conexion, $sql) ? "1" : "0";

        } elseif ($accion === "editar") {
            $id     = mysqli_real_escape_string($conexion, $_POST['id']);
            $fecha  = mysqli_real_escape_string($conexion, $_POST['fecha']);
            $estado = mysqli_real_escape_string($conexion, $_POST['estado']);
            $sql = "
              UPDATE asistencias
                 SET fecha = '$fecha',
                     estado = '$estado'
               WHERE id = '$id'
            ";
            echo mysqli_query($conexion, $sql) ? "1" : "0";

        } elseif ($accion === "eliminar") {
            $id  = mysqli_real_escape_string($conexion, $_POST['id']);
            $sql = "DELETE FROM asistencias WHERE id = '$id'";
            echo mysqli_query($conexion, $sql) ? "1" : "0";

        } else {
            echo "Acción no reconocida";
        }
    }
    elseif ($tabla === "comportamiento") {
        // **CRUD Comportamiento (POST)**
        if ($accion === "agregar") {
            $estudiante_id = mysqli_real_escape_string($conexion, $_POST['estudiante_id']);
            $descripcion   = mysqli_real_escape_string($conexion, $_POST['descripcion']);
            $fecha         = mysqli_real_escape_string($conexion, $_POST['fecha']);
            $sql = "
              INSERT INTO comportamiento
                (estudiante_id, descripcion, fecha)
              VALUES
                ('$estudiante_id','$descripcion','$fecha')
            ";
            echo mysqli_query($conexion, $sql) ? "1" : "0";

        } elseif ($accion === "editar") {
            $id           = mysqli_real_escape_string($conexion, $_POST['id']);
            $descripcion  = mysqli_real_escape_string($conexion, $_POST['descripcion']);
            $fecha        = mysqli_real_escape_string($conexion, $_POST['fecha']);
            $sql = "
              UPDATE comportamiento
                SET descripcion = '$descripcion',
                    fecha       = '$fecha'
              WHERE id = '$id'
            ";
            echo mysqli_query($conexion, $sql) ? "1" : "0";

        } elseif ($accion === "eliminar") {
            $id  = mysqli_real_escape_string($conexion, $_POST['id']);
            $sql = "DELETE FROM comportamiento WHERE id = '$id'";
            echo mysqli_query($conexion, $sql) ? "1" : "0";

        } else {
            echo "Acción no reconocida";
        }
        exit();
    }
    else {
        echo "Tabla no soportada";
    }
    exit();
}
?>