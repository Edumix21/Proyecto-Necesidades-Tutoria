<?php
require_once "../conexion/conexion.php";
$conexion = conexion();

// Se espera que se envíe por POST un parámetro 'accion' que determine la operación
$accion = isset($_POST['accion']) ? $_POST['accion'] : '';

switch($accion) {
    case 'agregar':
        // Recoger datos para agregar un estudiante
        $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
        $matricula = mysqli_real_escape_string($conexion, $_POST['matricula']);
        $email = mysqli_real_escape_string($conexion, $_POST['email']);

        // Campos sensibles u opcionales: si no se envían, asignar un valor predeterminado (por ejemplo, NULL o vacío)
        $edad = (isset($_POST['edad']) && !empty($_POST['edad'])) ? mysqli_real_escape_string($conexion, $_POST['edad']) : null;
        $trabaja = (isset($_POST['trabaja']) && !empty($_POST['trabaja'])) ? mysqli_real_escape_string($conexion, $_POST['trabaja']) : 0;
        $vive_con = (isset($_POST['vive_con']) && !empty($_POST['vive_con'])) ? mysqli_real_escape_string($conexion, $_POST['vive_con']) : "";
        $anio_escolar = (isset($_POST['anio_escolar']) && !empty($_POST['anio_escolar'])) ? mysqli_real_escape_string($conexion, $_POST['anio_escolar']) : null;
        $direccion = (isset($_POST['direccion']) && !empty($_POST['direccion'])) ? mysqli_real_escape_string($conexion, $_POST['direccion']) : "";
        $relacion_padres = (isset($_POST['relacion_padres']) && !empty($_POST['relacion_padres'])) ? mysqli_real_escape_string($conexion, $_POST['relacion_padres']) : "";
        $hermanos = (isset($_POST['hermanos']) && !empty($_POST['hermanos'])) ? mysqli_real_escape_string($conexion, $_POST['hermanos']) : null;
        $antecedentes_academicos = (isset($_POST['antecedentes_academicos']) && !empty($_POST['antecedentes_academicos'])) ? mysqli_real_escape_string($conexion, $_POST['antecedentes_academicos']) : "";
     
        $sql = "INSERT INTO estudiantes 
                    (nombre, matricula, email, edad, trabaja, vive_con, anio_escolar, direccion, relacion_padres, hermanos, antecedentes_academicos)
                VALUES 
                                        ('$nombre', '$matricula', '$email', " . ($edad !== null ? "'$edad'" : "NULL") . ", '$trabaja', '$vive_con',"
                                        . ($anio_escolar !== null ? "'$anio_escolar'" : "NULL") . ", '$direccion', '$relacion_padres', " .
                                        ($hermanos !== null ? "'$hermanos'" : "NULL") . ", '$antecedentes_academicos')";
        $result = mysqli_query($conexion, $sql);
        echo $result ? "1" : "0";
        break;
        
    case 'editar':
        // Recoger datos para editar un estudiante (se requiere el ID)
        $id = mysqli_real_escape_string($conexion, $_POST['id']);
        $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
        $matricula = mysqli_real_escape_string($conexion, $_POST['matricula']);
        $email = mysqli_real_escape_string($conexion, $_POST['email']);
        
        // Campos sensibles u opcionales: si no se envían, asignar un valor predeterminado (por ejemplo, NULL o vacío)
        $edad = (isset($_POST['edad']) && !empty($_POST['edad'])) ? mysqli_real_escape_string($conexion, $_POST['edad']) : null;
        $trabaja = (isset($_POST['trabaja']) && !empty($_POST['trabaja'])) ? mysqli_real_escape_string($conexion, $_POST['trabaja']) : 0;
        $vive_con = (isset($_POST['vive_con']) && !empty($_POST['vive_con'])) ? mysqli_real_escape_string($conexion, $_POST['vive_con']) : "";
        $anio_escolar = (isset($_POST['anio_escolar']) && !empty($_POST['anio_escolar'])) ? mysqli_real_escape_string($conexion, $_POST['anio_escolar']) : null;
        $direccion = (isset($_POST['direccion']) && !empty($_POST['direccion'])) ? mysqli_real_escape_string($conexion, $_POST['direccion']) : "";
        $relacion_padres = (isset($_POST['relacion_padres']) && !empty($_POST['relacion_padres'])) ? mysqli_real_escape_string($conexion, $_POST['relacion_padres']) : "";
        $hermanos = (isset($_POST['hermanos']) && !empty($_POST['hermanos'])) ? mysqli_real_escape_string($conexion, $_POST['hermanos']) : null;
        $antecedentes_academicos = (isset($_POST['antecedentes_academicos']) && !empty($_POST['antecedentes_academicos'])) ? mysqli_real_escape_string($conexion, $_POST['antecedentes_academicos']) : "";
     
        
        $sql = "UPDATE estudiantes SET 
            nombre = '$nombre',
            matricula = '$matricula',
            email = '$email',
            edad = " . ($edad !== null ? "'$edad'" : "NULL") . ",
            trabaja = '$trabaja',
            vive_con = '$vive_con',
            anio_escolar = " . ($anio_escolar !== null ? "'$anio_escolar'" : "NULL") . ",
            direccion = '$direccion',
            relacion_padres = '$relacion_padres',
            hermanos = " . ($hermanos !== null ? "'$hermanos'" : "NULL") . ",
            antecedentes_academicos = '$antecedentes_academicos'
        WHERE id = '$id'";

        $result = mysqli_query($conexion, $sql);
        echo $result ? "1" : "0";
        break;
        
    case 'eliminar':
        // Recoger el ID del estudiante a eliminar
        $id = mysqli_real_escape_string($conexion, $_POST['id']);
        $sql = "DELETE FROM estudiantes WHERE id = '$id'";
        $result = mysqli_query($conexion, $sql);
        echo $result ? "1" : "0";
        break;
        
    default:
        echo "Acción no reconocida";
        break;
}
?>
