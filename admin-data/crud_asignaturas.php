<?php
require_once "../conexion/conexion.php";
$conexion = conexion();

// Se espera que se envíe por POST un parámetro 'accion' que determine la operación
$accion = isset($_POST['accion']) ? $_POST['accion'] : '';

switch($accion) {
    case 'agregar':
        // Recoger datos básicos de la materia
        $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
        $descripcion = mysqli_real_escape_string($conexion, $_POST['descripcion']);
        
        $sql = "INSERT INTO materias (nombre, descripcion) VALUES ('$nombre', '$descripcion')";
        $result = mysqli_query($conexion, $sql);
        if($result){
            // Obtener el ID de la materia recién insertada
            $materia_id = mysqli_insert_id($conexion);
            // Verificar si se han enviado arrays de grupos
            if(isset($_POST['grupos']) && is_array($_POST['grupos'])) {
                $grupos = $_POST['grupos'];
                $aulas = isset($_POST['aulas']) ? $_POST['aulas'] : array();
                $horarios = isset($_POST['horarios']) ? $_POST['horarios'] : array();
                
                // Iterar sobre cada grupo a insertar
                foreach ($grupos as $i => $grupoCodigo) {
                    // Saltea el registro si el código del grupo está vacío
                    if(trim($grupoCodigo) == "") {
                        continue;
                    }

                    $grupoCodigo = mysqli_real_escape_string($conexion, $grupoCodigo);
                    $aula = isset($aulas[$i]) ? mysqli_real_escape_string($conexion, $aulas[$i]) : "";
                    $horario = isset($horarios[$i]) ? mysqli_real_escape_string($conexion, $horarios[$i]) : "";
                    
                    $sqlGrupo = "INSERT INTO grupos_materia (codigo, materia_id, aula, horario)
                                 VALUES ('$grupoCodigo', '$materia_id', '$aula', '$horario')";
                    mysqli_query($conexion, $sqlGrupo);
                    // Opcional: Puedes comprobar si cada inserción fue exitosa y acumular errores
                }
            }
            echo "1";
        } else {
            echo "0";
        }
        break;
        
    case 'editar':
        // Recoger datos básicos de la materia (usando los nombres que envías desde el formulario)
        $id = mysqli_real_escape_string($conexion, $_POST['editarIdMateria']);
        $nombre = mysqli_real_escape_string($conexion, $_POST['editarNombreMateria']);
        $descripcion = mysqli_real_escape_string($conexion, $_POST['editarDescripcionMateria']);
        
        // Actualizar la materia
        $sql = "UPDATE materias SET nombre = '$nombre', descripcion = '$descripcion' WHERE id = '$id'";
        $result = mysqli_query($conexion, $sql);
        
        if($result) {
            // Inicializar arrays con los datos enviados para grupos
            $submittedGroupIds = isset($_POST['grupoIdEditar']) ? $_POST['grupoIdEditar'] : array();  // IDs de grupos existentes (pueden estar vacíos para nuevos)
            $submittedGrupos = isset($_POST['grupoEditar']) ? $_POST['grupoEditar'] : array();
            $submittedAulas = isset($_POST['aulaEditar']) ? $_POST['aulaEditar'] : array();
            $submittedHorarios = isset($_POST['horarioEditar']) ? $_POST['horarioEditar'] : array();
            
            // Array para almacenar los IDs de grupos que se procesaron (actualizados o insertados)
            $processedGroupIds = array();
            
            // Procesar cada grupo enviado (por índice)
            foreach ($submittedGrupos as $i => $grupoCodigo) {
                // Si el código del grupo está vacío, saltamos (puede ser que se haya eliminado esa fila en el form)
                if(trim($grupoCodigo) == "") {
                    continue;
                }
                
                $grupoCodigoEsc = mysqli_real_escape_string($conexion, $grupoCodigo);
                $aula = isset($submittedAulas[$i]) ? mysqli_real_escape_string($conexion, $submittedAulas[$i]) : "";
                $horario = isset($submittedHorarios[$i]) ? mysqli_real_escape_string($conexion, $submittedHorarios[$i]) : "";
                
                // Verificar si se envió un ID válido para este grupo
                if(isset($submittedGroupIds[$i]) && trim($submittedGroupIds[$i]) !== "") {
                    // Se asume que es un grupo existente y se realiza la actualización
                    $grupoId = mysqli_real_escape_string($conexion, $submittedGroupIds[$i]);
                    $sqlGrupo = "UPDATE grupos_materia 
                                SET codigo = '$grupoCodigoEsc', aula = '$aula', horario = '$horario'
                                WHERE id = '$grupoId' AND materia_id = '$id'";
                    mysqli_query($conexion, $sqlGrupo);
                    $processedGroupIds[] = $grupoId;
                } else {
                    // Si no se envió un ID (o está vacío), se inserta un nuevo grupo
                    $sqlGrupo = "INSERT INTO grupos_materia (codigo, materia_id, aula, horario)
                                VALUES ('$grupoCodigoEsc', '$id', '$aula', '$horario')";
                    mysqli_query($conexion, $sqlGrupo);
                    // Obtener el ID recién insertado
                    $newGroupId = mysqli_insert_id($conexion);
                    $processedGroupIds[] = $newGroupId;
                }
            }
            
            // Ahora, para reflejar eliminaciones: se deben borrar de la BD los grupos que pertenecían a la materia pero que no se enviaron en el formulario.
            // Primero, obtener todos los IDs existentes actualmente para la materia.
            $queryExisting = "SELECT id FROM grupos_materia WHERE materia_id = '$id'";
            $resultExisting = mysqli_query($conexion, $queryExisting);
            $existingGroupIds = array();
            while($row = mysqli_fetch_assoc($resultExisting)) {
                $existingGroupIds[] = $row['id'];
            }
            
            // Los grupos a borrar son aquellos que están en $existingGroupIds pero no en $processedGroupIds.
            foreach ($existingGroupIds as $existingId) {
                if(!in_array($existingId, $processedGroupIds)) {
                    $sqlDelete = "DELETE FROM grupos_materia WHERE id = '$existingId' AND materia_id = '$id'";
                    mysqli_query($conexion, $sqlDelete);
                }
            }
            
            echo "1";
        } else {
            echo "0";
        }
        break;



    case 'eliminar':
        // Recoger el ID de la asignatura a eliminar
        $id = mysqli_real_escape_string($conexion, $_POST['id']);
        $sql = "DELETE FROM materias WHERE id = '$id'";
        $result = mysqli_query($conexion, $sql);
        echo $result ? "1" : "0";
        break;
        
    default:
        echo "Acción no reconocida";
        break;
}
?>
