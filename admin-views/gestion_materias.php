<?php
session_start();
require_once "../conexion/conexion.php";
$conexion = conexion();

// Si se pasó el parámetro 'id' por GET, lo usamos para resaltar la materia correspondiente
$highlightId = isset($_GET['id']) ? intval($_GET['id']) : null;

// Consulta para obtener todas las materias
$queryMaterias = "SELECT * FROM materias";
$resultMaterias = mysqli_query($conexion, $queryMaterias);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestión de Materias</title>
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="../bootstrap/css/bootstrap.css">
  <link rel="stylesheet" type ="text/css" href="../css/alertify.css">
  <link rel="stylesheet" type ="text/css" href="../css/themes/default.css">
  <script src="../librerias/jquery-3.7.1.js"></script>
  <script src="../librerias/alertify.js"></script>
  <script src="../librerias/alertify.min.js"></script>
  <!-- Icono para eliminar -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .card {
      margin-bottom: 1rem;
    }
  </style>
</head>
<body>
  <!-- Offcanvas Sidebar -->
  <?php include '../utilities/sidebar.php'; ?>

  <!-- Panel Principal para Gestión de Materias -->
  <div class="container mt-4">
    <div class="card shadow">
      <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h5 class="card-title">Gestión de Materias</h5>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#nuevaMateriaModal">Agregar Nueva Materia</button>
      </div>
      <div class="card-body">
         <!-- Tabla de Materias -->
         <div class="table-responsive">
            <table class="table table-striped">
              <thead>
                <tr>
                   <th>ID</th>
                   <th>Nombre</th>
                   <th>Descripción</th>
                   <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                <?php while($row = mysqli_fetch_assoc($resultMaterias)) { 
                    // Si se pasó un id para resaltar y coincide con el id de la materia, se aplica la clase table-primary
                    $clase = ($highlightId !== null && $row['id'] == $highlightId) ? 'table-primary' : '';
                ?>
                <tr class="<?php echo $clase; ?>">
                  <td><?php echo $row['id']; ?></td>
                  <td><?php echo $row['nombre']; ?></td>
                  <td><?php echo $row['descripcion']; ?></td>
                  <td>
                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editarMateriaModal"
                      onclick="setEditModalMateria(<?php echo $row['id']; ?>, '<?php echo $row['nombre']; ?>', '<?php echo $row['descripcion']; ?>')">
                      Editar
                    </button>
                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#eliminarMateriaModal"
                      onclick="setDeleteModalMateria(<?php echo $row['id']; ?>)">
                      Eliminar
                    </button>
                  </td>
                </tr>
                <?php } ?>
              </tbody>
            </table>
         </div>
      </div>
    </div>
  </div>

  <!-- Modal para Agregar Nueva Materia -->
  <div class="modal fade" id="nuevaMateriaModal" tabindex="-1" aria-labelledby="nuevaMateriaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"><!-- Usamos modal-lg para que sea más ancho -->
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="nuevaMateriaModalLabel">Agregar Nueva Materia</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <form id="formNuevaMateria">
            <div class="mb-3">
              <label for="nombreMateria" class="form-label">Nombre</label>
              <input type="text" class="form-control" id="nombreMateria" name="nombreMateria" required>
            </div>
            <div class="mb-3">
              <label for="descripcionMateria" class="form-label">Descripción</label>
              <textarea class="form-control" id="descripcionMateria" name="descripcionMateria" required></textarea>
            </div>
            <!-- Área para Grupos -->
            <h6>Grupos</h6>
            <div id="gruposContainer">
              <!-- Aquí se inserta el primer bloque de campos para un grupo -->
              <div class="row grupo-input mb-2 align-items-center">
                <div class="col">
                  <input type="text" name="grupo[]" class="form-control" placeholder="Código del grupo" required>
                </div>
                <div class="col">
                  <input type="text" name="aula[]" class="form-control" placeholder="Aula">
                </div>
                <div class="col">
                  <input type="text" name="horario[]" class="form-control" placeholder="Horario">
                </div>
                <div class="col-auto">
                  <button type="button" class="btn btn-danger btn-sm eliminarGrupo"><i class="bi bi-x-circle"></i> Eliminar</button>
                </div>
              </div>
            </div>
            <!-- Botón para agregar más grupos -->
            <button type="button" id="agregarGrupo" class="btn btn-sm btn-secondary">Agregar grupo</button>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-primary" id="btnGuardarNuevaMateria">Guardar Materia y Grupos</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal para Editar Materia -->
  <div class="modal fade" id="editarMateriaModal" tabindex="-1" aria-labelledby="editarMateriaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editarMateriaModalLabel">Editar Materia</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
        <form id="formEditarMateria">
          <input type="hidden" id="editarIdMateria" name="editarIdMateria">
          
          <div class="mb-3">
            <label for="editarNombreMateria" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="editarNombreMateria" name="editarNombreMateria" required>
          </div>
          
          <div class="mb-3">
            <label for="editarDescripcionMateria" class="form-label">Descripción</label>
            <textarea class="form-control" id="editarDescripcionMateria" name="editarDescripcionMateria" required></textarea>
          </div>
          
          <h6>Grupos</h6>
          <div id="gruposContainerEditar">
            <!-- Cada bloque de grupo debe estar dentro de este div -->
            <div class="row grupo-input mb-2 align-items-center">
              <input type="hidden" name="grupoIdEditar[]" value=""> 
              <div class="col">
                <input type="text" name="grupoEditar[]" class="form-control" placeholder="Código del grupo" value="1551" required>
              </div>
              <div class="col">
                <input type="text" name="aulaEditar[]" class="form-control" placeholder="Aula" value="A11-1103">
              </div>
              <div class="col">
                <input type="text" name="horarioEditar[]" class="form-control" placeholder="Horario" value="Mar: 7:00-9:00, Jue: 7:00-9:00">
              </div>
              <div class="col-auto">
                <button type="button" class="btn btn-danger btn-sm eliminarGrupoEditar"><i class="bi bi-x-circle"></i> Eliminar</button>
              </div>
            </div>
          </div>
          
          <button type="button" id="agregarGrupoEditar" class="btn btn-sm btn-secondary">Agregar grupo</button>
          
        </form>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-primary" id="btnGuardarEdicionMateria">Guardar Cambios</button>
        </div>
      </div>
    </div>
  </div>


  <!-- Modal para Eliminar Materia -->
  <div class="modal fade" id="eliminarMateriaModal" tabindex="-1" aria-labelledby="eliminarMateriaModalLabel" aria-hidden="true">
    <div class="modal-dialog">
       <div class="modal-content">
         <div class="modal-header">
           <h5 class="modal-title" id="eliminarMateriaModalLabel">Eliminar Materia</h5>
           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
         </div>
         <div class="modal-body">
           <form id="formEliminarMateria">
              <input type="hidden" id="eliminarIdMateria" name="eliminarIdMateria">
              <p>¿Está seguro que desea eliminar esta materia?</p>
           </form>
         </div>
         <div class="modal-footer">
           <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
           <button type="button" class="btn btn-danger" id="btnConfirmarEliminacionMateria">Eliminar</button>
         </div>
       </div>
    </div>
  </div>


  <!-- Bootstrap JS Bundle (incluye Popper) -->
  <script src="../bootstrap/js/bootstrap.bundle.js"></script>
  <script>
    // ------------------------------ NUEVA MATERIA ------------------------------
    $("#btnGuardarNuevaMateria").click(function(){
      // Recoger los datos de la materia
      var nombre = $("#nombreMateria").val();
      var descripcion = $("#descripcionMateria").val();
      
      // Recoger los datos de los grupos en arreglos (usando el nombre de los inputs definidos como grupo[], aula[], horario[])
      var grupos = $("input[name='grupo[]']").map(function() {
          return $(this).val();
      }).get();
      
      var aulas = $("input[name='aula[]']").map(function() {
          return $(this).val();
      }).get();
      
      var horarios = $("input[name='horario[]']").map(function() {
          return $(this).val();
      }).get();
      
      console.log("Datos materia:", nombre, descripcion);
      console.log("Grupos:", grupos, "Aulas:", aulas, "Horarios:", horarios);
      
      $.ajax({
          url: "../admin-data/crud_asignaturas.php",
          type: "POST",
          data: {
              accion: "agregar",
              nombre: nombre,
              descripcion: descripcion,
              grupos: grupos,
              aulas: aulas,
              horarios: horarios
          },
          success: function(respuesta) {
              console.log("Respuesta del servidor:", respuesta);
              if (respuesta == "1") {
                  alertify.success("Materia y grupos agregados correctamente");
                  setTimeout(function(){ location.reload(); }, 1500);
              } else {
                  alertify.error("Error al agregar materia y grupos. Respuesta: " + respuesta);
              }
          },
          error: function(xhr, status, error) {
              console.error("AJAX Error:", status, error);
              alertify.error("AJAX Error: " + error);
          }
      });
  });

    
    // ------------------------------ EDITAR MATERIA ------------------------------
    function setEditModalMateria(id, nombre, descripcion) {
      $("#editarIdMateria").val(id);
      $("#editarNombreMateria").val(nombre);
      $("#editarDescripcionMateria").val(descripcion);
    }
    
    $("#btnGuardarEdicionMateria").click(function(){
      var dataForm = $('#formEditarMateria').serialize();
      console.log("Datos enviados:", dataForm);
      dataForm += "&accion=editar";
      $.ajax({
        url: "../admin-data/crud_asignaturas.php",
        type: "POST",
        data: dataForm,
        success: function(respuesta) {
          console.log("Respuesta del servidor:", respuesta);
          if (respuesta == "1") {
            alertify.success("Materia actualizada correctamente");
            setTimeout(function(){ location.reload(); }, 1500);
          } else {
            alertify.error("Error al actualizar materia. Respuesta: " + respuesta);
          }
        },
        error: function(xhr, status, error) {
          console.error("AJAX Error:", status, error);
          alertify.error("AJAX Error: " + error);
        }
      });
    });

    
    // ------------------------------ ELIMINAR MATERIA ------------------------------
    function setDeleteModalMateria(id) {
      $("#eliminarIdMateria").val(id);
    }
    
    $("#btnConfirmarEliminacionMateria").click(function(){
      var id = $("#eliminarIdMateria").val();
      $.ajax({
        url: "../admin-data/crud_asignaturas.php",
        type: "POST",
        data: {
          accion: "eliminar",
          id: id
        },
        success: function(respuesta) {
          if (respuesta == "1") {
            alertify.success("Materia eliminada correctamente");
            setTimeout(function(){ location.reload(); }, 1500);
          } else {
            alertify.error("Error al eliminar materia");
          }
        }
      });
    });

    // Función para agregar más grupos dinámicamente
    $("#agregarGrupo").click(function(){
        var grupoHTML =
            '<div class="row grupo-input mb-2 align-items-center">' +
              '<div class="col">' +
                '<input type="text" name="grupo[]" class="form-control" placeholder="Código del grupo" required>' +
              '</div>' +
              '<div class="col">' +
                '<input type="text" name="aula[]" class="form-control" placeholder="Aula">' +
              '</div>' +
              '<div class="col">' +
                '<input type="text" name="horario[]" class="form-control" placeholder="Horario">' +
              '</div>' +
              '<div class="col-auto">' +
                '<button type="button" class="btn btn-danger btn-sm eliminarGrupo"><i class="bi bi-x-circle"></i> Eliminar</button>' +
              '</div>' +
            '</div>';
        $("#gruposContainer").append(grupoHTML);
    });

    // Evento para eliminar una fila de grupo
    $(document).on('click', '.eliminarGrupo', function(){
        $(this).closest('.grupo-input').remove();
    });

    $(document).ready(function(){
      // Para agregar un nuevo bloque en el modal de edición
      $("#agregarGrupoEditar").click(function(){
          var grupoHTML = 
            '<div class="row grupo-input mb-2 align-items-center">' +
            ' <input type="hidden" name="grupoIdEditar[]" value="">' +
              '<div class="col">' +
                '<input type="text" name="grupoEditar[]" class="form-control" placeholder="Código del grupo" required>' +
              '</div>' +
              '<div class="col">' +
                '<input type="text" name="aulaEditar[]" class="form-control" placeholder="Aula">' +
              '</div>' +
              '<div class="col">' +
                '<input type="text" name="horarioEditar[]" class="form-control" placeholder="Horario">' +
              '</div>' +
              '<div class="col-auto">' +
                '<button type="button" class="btn btn-danger btn-sm eliminarGrupoEditar"><i class="bi bi-x-circle"></i> Eliminar</button>' +
              '</div>' +
            '</div>';
          $("#gruposContainerEditar").append(grupoHTML);
      });

      // Eliminar un bloque de grupo en el modal de edición
      $(document).on('click', '.eliminarGrupoEditar', function(){
          $(this).closest('.grupo-input').remove();
      });
  });

  $('#editarMateriaModal').on('shown.bs.modal', function (event) {
      var materiaId = $("#editarIdMateria").val();
      $.ajax({
          url: "../admin-data/get_grupos_editar.php",
          type: "GET",
          data: { id: materiaId },
          dataType: "json",
          success: function(data) {
              if(data.html !== undefined) {
                  $("#gruposContainerEditar").html(data.html);
              } else {
                  $("#gruposContainerEditar").html("<p>No se encontraron grupos para esta materia.</p>");
              }
          },
          error: function(xhr, status, error) {
              alertify.error("Error al cargar los grupos: " + error);
          }
      });
  });


  </script>
</body>
</html>
