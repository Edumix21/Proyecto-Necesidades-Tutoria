<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
require_once "../conexion/conexion.php";
$conexion = conexion();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Procesando login</title>
  <!-- Incluye las librerías necesarias -->
  <link rel="stylesheet" href="alertifyjs/css/alertify.css">
  <link rel="stylesheet" href="alertifyjs/css/themes/default.css">
  <script src="../librerias/alertify.js"></script>
  <script src="../librerias/alertify.min.js"></script>
  <script src="../librerias/jquery-3.7.1.js"></script>
</head>
<body>

<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);


if (isset($_POST['usuario']) && isset($_POST['contraseña'])) {
    // Sanear las entradas
    $usuario = mysqli_real_escape_string($conexion, $_POST['usuario']);
    $contraseña = mysqli_real_escape_string($conexion, $_POST['contraseña']);
    
    $sql = "SELECT * FROM usuarios WHERE usuario = '$usuario' AND contraseña = '$contraseña'";
    $result = mysqli_query($conexion, $sql);
    
    // Verificar si se encontró un usuario con las credenciales proporcionadas
    if (mysqli_num_rows($result) > 0) {
        // Login exitoso
        $row = mysqli_fetch_assoc($result);
        $_SESSION['usuario'] = $usuario;
        $_SESSION['tipo'] = $row['tipo'];
        
        // Redirigir según el tipo de usuario (asumiendo que admin.php y docente.php están en la misma carpeta)
        if ($row['tipo'] == 'admin') {
            header("Location: ../admin-views/admin.php");
        } elseif ($row['tipo'] == 'docente') {
            header("Location: ../docente-views/docente.php");
        } else {
            header("Location: ../admin-views/admin.php");
        }
        exit();
    } else {
        // Credenciales incorrectas: redirigir a index.php en la raíz usando la ruta correcta
        echo "<script>
            alertify.error('Usuario o contraseña incorrectos');
            setTimeout(function(){ window.location.href = '../index.php'; }, 2000);
        </script>";
    }
} else {
    // Si no se enviaron los datos, redirigir al formulario de login correctamente
    header("Location: ../index.php");
    exit();
}
?>
</body>
</html>