<?php function conexion(){
    $servidor = "localhost";
    $usuario = "root";
    $password = "";
    $bd = "tutoria";
    $conexion = mysqli_connect($servidor, $usuario, $password, $bd);
    if ($conexion->connect_errno) {
        die("Error conexión MySQL: (". $conexion->connect_errno .") ". $conexion->connect_error);
      } else {
        return $conexion;
      }
}
?>