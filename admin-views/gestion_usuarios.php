<?php
session_start();
require_once "../conexion/conexion.php";
$conexion = conexion();

// Consulta para obtener todos los usuarios
$queryUsuarios = "SELECT * FROM usuarios";
$resultUsuarios = mysqli_query($conexion, $queryUsuarios);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestión de Usuarios</title>
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="../bootstrap/css/bootstrap.css">
  <link rel="stylesheet" type ="text/css" href="../css/alertify.css">
  <link rel="stylesheet" type ="text/css" href="../css/themes/default.css">
  <script src="../librerias/jquery-3.7.1.js"></script>
  <script src="../librerias/alertify.js"></script>
  <script src="../librerias/alertify.min.js"></script>
  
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

  <!-- Panel Principal para Gestión de Usuarios -->
  <div class="container mt-4">
    <div class="card shadow">
      <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h5 class="card-title">Gestión de Usuarios</h5>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#nuevoUsuarioModal">Agregar Nuevo Usuario</button>
      </div>
      <div class="card-body">
         <!-- Tabla de Usuarios -->
         <div class="table-responsive">
            <table class="table table-striped">
              <thead>
                <tr>
                   <th>ID</th>
                   <th>Usuario</th>
                   <th>Tipo</th>
                   <th>Nombre</th>
                   <th>Email</th>
                   <th>Fecha de Creación</th>
                   <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                <?php while($row = mysqli_fetch_assoc($resultUsuarios)) { ?>
                <tr>
                  <td><?php echo $row['id']; ?></td>
                  <td><?php echo $row['usuario']; ?></td>
                  <td><?php echo ucfirst($row['tipo']); ?></td>
                  <td><?php echo $row['nombre']; ?></td>
                  <td><?php echo $row['email']; ?></td>
                  <td><?php echo $row['created_at']; ?></td>
                  <td>
                    <!-- Pasamos los datos a la función que setea el modal de edición -->
                    <button 
                      class="btn btn-sm btn-warning" 
                      data-bs-toggle="modal" 
                      data-bs-target="#editarUsuarioModal"
                      onclick="setEditModal(
                        <?php echo $row['id']; ?>, 
                        '<?php echo $row['usuario']; ?>', 
                        '<?php echo $row['tipo']; ?>',
                        '<?php echo $row['nombre']; ?>', 
                        '<?php echo $row['email']; ?>'
                      )"
                    >Editar</button>

                    <!-- Pasamos el ID a la función que setea el modal de eliminación -->
                    <button 
                      class="btn btn-sm btn-danger" 
                      data-bs-toggle="modal" 
                      data-bs-target="#eliminarUsuarioModal"
                      onclick="setDeleteModal(<?php echo $row['id']; ?>)"
                    >Eliminar</button>
                  </td>
                </tr>
                <?php } ?>
              </tbody>
            </table>
         </div>
      </div>
    </div>
  </div>

  <!-- Modal para Agregar Nuevo Usuario -->
  <div class="modal fade" id="nuevoUsuarioModal" tabindex="-1" aria-labelledby="nuevoUsuarioModalLabel" aria-hidden="true">
    <div class="modal-dialog">
       <div class="modal-content">
         <div class="modal-header">
           <h5 class="modal-title" id="nuevoUsuarioModalLabel">Agregar Nuevo Usuario</h5>
           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
         </div>
         <div class="modal-body">
           <!-- Formulario para nuevo usuario -->
           <form id="formNuevoUsuario">
              <div class="mb-3">
                <label for="nuevoUsuario" class="form-label">Usuario</label>
                <input type="text" class="form-control" id="nuevoUsuario" name="nuevoUsuario" required>
              </div>
              <div class="mb-3">
                <label for="nuevoPassword" class="form-label">Contraseña</label>
                <input type="password" class="form-control" id="nuevoPassword" name="nuevoPassword" required>
              </div>
              <div class="mb-3">
                <label for="tipoUsuario" class="form-label">Tipo</label>
                <select class="form-select" id="tipoUsuario" name="tipoUsuario" required>
                  <option value="admin">Administrador</option>
                  <option value="docente">Docente</option>
                </select>
              </div>
              <div class="mb-3">
                <label for="nuevoNombre" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="nuevoNombre" name="nuevoNombre" required>
              </div>
              <div class="mb-3">
                <label for="nuevoEmail" class="form-label">Email</label>
                <input type="email" class="form-control" id="nuevoEmail" name="nuevoEmail" required>
              </div>
           </form>
         </div>
         <div class="modal-footer">
           <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
           <button type="button" class="btn btn-primary" id="btnGuardarNuevo">Guardar</button>
         </div>
       </div>
    </div>
  </div>

  <!-- Modal para Editar Usuario -->
  <div class="modal fade" id="editarUsuarioModal" tabindex="-1" aria-labelledby="editarUsuarioModalLabel" aria-hidden="true">
    <div class="modal-dialog">
       <div class="modal-content">
         <div class="modal-header">
           <h5 class="modal-title" id="editarUsuarioModalLabel">Editar Usuario</h5>
           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
         </div>
         <div class="modal-body">
           <!-- Formulario para editar usuario -->
           <form id="formEditarUsuario">
              <!-- input hidden para guardar el id que vamos a editar -->
              <input type="hidden" id="editarId" name="editarId">
              <div class="mb-3">
                <label for="editarUsuario" class="form-label">Usuario</label>
                <input type="text" class="form-control" id="editarUsuario" name="editarUsuario" required>
              </div>
              <div class="mb-3">
                <label for="editarPassword" class="form-label">Contraseña</label>
                <input type="password" class="form-control" id="editarPassword" name="editarPassword" required>
              </div>
              <div class="mb-3">
                <label for="editarTipo" class="form-label">Tipo</label>
                <select class="form-select" id="editarTipo" name="editarTipo" required>
                  <option value="admin">Administrador</option>
                  <option value="docente">Docente</option>
                </select>
              </div>
              <div class="mb-3">
                <label for="editarNombre" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="editarNombre" name="editarNombre" required>
              </div>
              <div class="mb-3">
                <label for="editarEmail" class="form-label">Email</label>
                <input type="email" class="form-control" id="editarEmail" name="editarEmail" required>
              </div>
           </form>
         </div>
         <div class="modal-footer">
           <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
           <button type="button" class="btn btn-primary" id="btnGuardarEdicion">Guardar Cambios</button>
         </div>
       </div>
    </div>
  </div>

  <!-- Modal para Eliminar Usuario -->
  <div class="modal fade" id="eliminarUsuarioModal" tabindex="-1" aria-labelledby="eliminarUsuarioModalLabel" aria-hidden="true">
    <div class="modal-dialog">
       <div class="modal-content">
         <div class="modal-header">
           <h5 class="modal-title" id="eliminarUsuarioModalLabel">Eliminar Usuario</h5>
           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
         </div>
         <div class="modal-body">
           <!-- Formulario para eliminar usuario -->
           <form id="formEliminarUsuario">
              <!-- input hidden para saber qué ID vamos a eliminar -->
              <input type="hidden" id="eliminarId" name="eliminarId">
              <p>¿Está seguro que desea eliminar este usuario?</p>
           </form>
         </div>
         <div class="modal-footer">
           <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
           <button type="button" class="btn btn-danger" id="btnConfirmarEliminacion">Eliminar</button>
         </div>
       </div>
    </div>
  </div>

  <!-- Bootstrap JS Bundle (incluye Popper) -->
  <script src="../bootstrap/js/bootstrap.bundle.js"></script>

  <script>
    // ------------------------------ NUEVO USUARIO ------------------------------
    // Al hacer click en 'Guardar' del modal "Agregar Nuevo Usuario"
    $("#btnGuardarNuevo").click(function(){
      var usuario    = $("#nuevoUsuario").val();
      var contraseña = $("#nuevoPassword").val();
      var tipo       = $("#tipoUsuario").val();
      var nombre       = $("#nuevoNombre").val();
      var email       = $("#nuevoEmail").val();

      $.ajax({
        url: "../admin-data/crud_usuarios.php",
        type: "POST",
        data: {
          accion: "agregar",
          usuario: usuario,
          contraseña: contraseña,
          tipo: tipo,
          nombre: nombre,
          email: email
        },
        success: function(respuesta) {
          if(respuesta == "1"){
            alertify.success("Usuario agregado correctamente");
            // Espera 2 segundos antes de recargar la página
            setTimeout(function(){ 
              location.reload(); 
            }, 1500);
          } else {
            alertify.error("Error al agregar usuario");
          }
        }
      });
    });


    // ------------------------------ EDITAR USUARIO ------------------------------
    // Función que prepara el modal de edición con los datos del usuario
    function setEditModal(id, usuario, tipo, nombre, email) {
      // Asigna los valores a los campos en el modal
      $("#editarId").val(id);
      $("#editarUsuario").val(usuario);
      // Dependiendo si quieres setear un password existente (normalmente no se muestra)
      $("#editarPassword").val('');  // Deja en blanco para obligar a nuevo password
      $("#editarTipo").val(tipo);
      $("#editarNombre").val(nombre);
      $("#editarEmail").val(email);
    }

    // Al hacer click en 'Guardar' del modal "Editar Usuario"
    $("#btnGuardarEdicion").click(function(){
      var id         = $("#editarId").val();
      var usuario    = $("#editarUsuario").val();
      var contraseña = $("#editarPassword").val();
      var tipo       = $("#editarTipo").val();
      var nombre    = $("#editarNombre").val();
      var email    = $("#editarEmail").val();

      $.ajax({
        url: "../admin-data/crud_usuarios.php",
        type: "POST",
        data: {
          accion: "editar",
          id: id,
          usuario: usuario,
          contraseña: contraseña,
          tipo: tipo,
          nombre: nombre,
          email: email
        },
        success: function(respuesta) {
          if(respuesta == "1"){
            alertify.success("Usuario actualizado correctamente");
            // Espera 2 segundos antes de recargar la página
            setTimeout(function(){ 
              location.reload(); 
            }, 1500);
          } else {
            alertify.error("Error al actualizar usuario");
          }
        }
      });
    });


    // ------------------------------ ELIMINAR USUARIO ------------------------------
    // Función que prepara el modal de eliminación con el ID del usuario
    function setDeleteModal(id) {
      $("#eliminarId").val(id);
    }

    // Al hacer click en 'Eliminar' del modal "Eliminar Usuario"
    $("#btnConfirmarEliminacion").click(function(){
      var id = $("#eliminarId").val();

      $.ajax({
        url: "../admin-data/crud_usuarios.php",
        type: "POST",
        data: {
          accion: "eliminar",
          id: id
        },
        success: function(respuesta) {
          if(respuesta == "1"){
            alertify.success("Usuario eliminado");
            // Espera 2 segundos antes de recargar la página
            setTimeout(function(){ 
              location.reload(); 
            }, 1500);
          } else {
            alertify.error("Error al eliminar usuario");
          }
        }
      });
    });
  </script>
</body>
</html>
