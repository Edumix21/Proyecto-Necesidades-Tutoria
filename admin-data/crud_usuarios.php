<?php
require_once "../conexion/conexion.php";
$conexion = conexion();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Se espera que se envíe un parámetro 'accion' vía POST para determinar la operación.
$accion = isset($_POST['accion']) ? $_POST['accion'] : '';

switch ($accion) {
    case 'agregar':
        // Recoger datos para agregar un usuario.
        $usuario = mysqli_real_escape_string($conexion, $_POST['usuario']);
        $contraseña = mysqli_real_escape_string($conexion, $_POST['contraseña']);
        $tipo = mysqli_real_escape_string($conexion, $_POST['tipo']);
        $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
        $email = mysqli_real_escape_string($conexion, $_POST['email']);
        
        // Nota: En producción se recomienda hashear la contraseña.
        $sql = "INSERT INTO usuarios (usuario, contraseña, tipo, nombre, email) VALUES ('$usuario', '$contraseña', '$tipo', '$nombre', '$email')";
        $result = mysqli_query($conexion, $sql);
        echo $result ? "1" : "0";
        break;
        
    case 'editar':
        // Recoger datos para editar un usuario (se requiere el ID).
        $id = mysqli_real_escape_string($conexion, $_POST['id']);
        $usuario = mysqli_real_escape_string($conexion, $_POST['usuario']);
        $contraseña = mysqli_real_escape_string($conexion, $_POST['contraseña']);
        $tipo = mysqli_real_escape_string($conexion, $_POST['tipo']);
        $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
        $email = mysqli_real_escape_string($conexion, $_POST['email']);
        
        $sql = "UPDATE usuarios SET usuario = '$usuario', contraseña = '$contraseña', tipo = '$tipo', nombre = '$nombre', email = '$email' WHERE id = '$id'";
        $result = mysqli_query($conexion, $sql);
        echo $result ? "1" : "0";
        break;
        
    case 'eliminar':
        // Recoger el ID del usuario a eliminar.
        $id = mysqli_real_escape_string($conexion, $_POST['id']);
        $sql = "DELETE FROM usuarios WHERE id = '$id'";
        $result = mysqli_query($conexion, $sql);
        echo $result ? "1" : "0";
        break;
        
    default:
        echo "Acción no reconocida";
        break;
}
?>
