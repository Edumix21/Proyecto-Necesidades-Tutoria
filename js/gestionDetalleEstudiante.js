$(document).ready(function(){
    // Función genérica para recargar cualquier tabla
    function cargarTabla(tabla, contenedor) {
      $.ajax({
        url: "../admin-data/crud_detalle_estudiante.php",
        type: "GET",
        data: { tabla: tabla, estudiante_id: ESTUDIANTE_ID },
        dataType: "json",
        success: function(res) {
          $(contenedor).html(res.html);
        },
        error: function(xhr, status, error) {
          $(contenedor).html("<p>Error al cargar " + tabla + ": " + error + "</p>");
        }
      });
    }
  
    // Constantes de contenedor
    const TABLA_CALIF = "#tablaCalificaciones";
    const TABLA_ASIS  = "#tablaAsistencias";
  
    // Reemplaza ESTUDIANTE_ID por tu variable PHP inyectada en el HTML,
    // por ejemplo con <script>const ESTUDIANTE_ID = <?= $estudiante_id ?>;</script>
    // justo antes de incluir este archivo JS.
  
    // 1) Inyección de ESTUDIANTE_ID
    // -- Asegúrate en tu HTML de tener algo como:
    // <script>const ESTUDIANTE_ID = <?php echo $estudiante_id; ?>;</script>
    // <script src="gestionDetalleEstudiante.js"></script>
  
    // --- CALIFICACIONES ---
  
    function cargarCalificaciones() {
      cargarTabla("calificaciones", TABLA_CALIF);
    }
  
    // Abrir modal Agregar Calificación
    $("#btnAgregarCalificacion").click(function(){
      $("#modalCalificacionLabel").text("Agregar Calificación");
      $("#calificacion_accion").val("agregar");
      $("#calificacion_id, #calificacion_materia_id, #calificacion_valor, #calificacion_fecha").val("");
      new bootstrap.Modal($("#modalCalificacion")[0]).show();
    });
  
    // Editar Calificación (delegado)
    $(document).on("click", ".btnEditarCalificacion", function(){
      let $tr     = $(this).closest("tr");
      let id      = $(this).data("id");
      let materia = $tr.find("td:eq(1)").text().trim();
      let valor   = $tr.find("td:eq(2)").text().trim();
      let fecha   = $tr.find("td:eq(3)").text().trim();
  
      $("#modalCalificacionLabel").text("Editar Calificación");
      $("#calificacion_accion").val("editar");
      $("#calificacion_id").val(id);
      $("#calificacion_materia_id").val(materia);
      $("#calificacion_valor").val(valor);
      $("#calificacion_fecha").val(fecha);
  
      new bootstrap.Modal($("#modalCalificacion")[0]).show();
    });
  
    // Guardar Calificación (agregar o editar)
    $("#btnGuardarCalificacion").click(function(){
      let dataForm = $("#formCalificacion").serialize();
      $.ajax({
        url: "../admin-data/crud_detalle_estudiante.php",
        type: "POST",
        data: dataForm,
        success: function(resp) {
          if (resp.trim() === "1") {
            alertify.success("Operación exitosa");
            cargarCalificaciones();
            bootstrap.Modal.getInstance($("#modalCalificacion")[0]).hide();
          } else {
            console.error("Error al guardar calificación:", resp);
            alertify.error("Error en la operación (ver consola)");
          }
        },
        error: function(xhr, status, error) {
          console.error("AJAX Error guardar calificación:", status, error, xhr.responseText);
          alertify.error("Error de comunicación (ver consola)");
        }
      });
    });
  
    // Eliminar Calificación
    $(document).on("click", ".btnEliminarCalificacion", function(){
      let id = $(this).data("id");
      $("#btnConfirmarEliminarCalificacion").data("id", id);
      new bootstrap.Modal($("#modalEliminarCalificacion")[0]).show();
    });
  
    $("#btnConfirmarEliminarCalificacion").click(function(){
      let id = $(this).data("id");
      $.post(
        "../admin-data/crud_detalle_estudiante.php",
        { tabla: "calificaciones", accion: "eliminar", id: id },
        function(resp) {
          if (resp.trim() === "1") {
            alertify.success("Calificación eliminada");
            cargarCalificaciones();
            bootstrap.Modal.getInstance($("#modalEliminarCalificacion")[0]).hide();
          } else {
            console.error("Error al eliminar calificación:", resp);
            alertify.error("Error al eliminar (ver consola)");
          }
        }
      );
    });
  
    // --- ASISTENCIAS ---
  
    function cargarAsistencias() {
      cargarTabla("asistencias", TABLA_ASIS);
    }
  
    // Abrir modal Agregar Asistencia
    $("#btnAgregarAsistencia").click(function(){
      // Asegúrate de que tu modalAsistencia tenga:
      // <input type="hidden" name="accion" id="asistencia_accion" value="agregar">
      // <input type="hidden" name="id"       id="asistencia_id"   value="">
      $("#modalAsistenciaLabel").text("Agregar Asistencia");
      $("#asistencia_accion").val("agregar");
      $("#asistencia_id, input[name='fecha'], select[name='estado']").val("");
      new bootstrap.Modal($("#modalAsistencia")[0]).show();
    });
  
    // Editar Asistencia (delegado)
    $(document).on("click", ".btnEditarAsistencia", function(){
      let $tr    = $(this).closest("tr");
      let id     = $(this).data("id");
      let fecha  = $tr.find("td:eq(1)").text().trim();
      let estado = $tr.find("td:eq(2)").text().trim();
  
      $("#modalAsistenciaLabel").text("Editar Asistencia");
      $("#asistencia_accion").val("editar");
      $("#asistencia_id").val(id);
      $("input[name='fecha']").val(fecha);
      $("select[name='estado']").val(estado);
  
      new bootstrap.Modal($("#modalAsistencia")[0]).show();
    });
  
    // Guardar Asistencia (agregar o editar)
    $("#btnGuardarAsistencia").click(function(){
      let dataForm = $("#formAsistencia").serialize();
      $.ajax({
        url: "../admin-data/crud_detalle_estudiante.php",
        type: "POST",
        data: dataForm,
        success: function(resp) {
          if (resp.trim() === "1") {
            alertify.success("Operación exitosa");
            cargarAsistencias();
            bootstrap.Modal.getInstance($("#modalAsistencia")[0]).hide();
          } else {
            console.error("Error al guardar asistencia:", resp);
            alertify.error("Error en la operación (ver consola)");
          }
        },
        error: function(xhr, status, error) {
          console.error("AJAX Error guardar asistencia:", status, error, xhr.responseText);
          alertify.error("Error de comunicación (ver consola)");
        }
      });
    });
  
    // Eliminar Asistencia
    $(document).on("click", ".btnEliminarAsistencia", function(){
      let id = $(this).data("id");
      $("#btnConfirmarEliminarAsistencia").data("id", id);
      new bootstrap.Modal($("#modalEliminarAsistencia")[0]).show();
    });
  
    $("#btnConfirmarEliminarAsistencia").click(function(){
      let id = $(this).data("id");
      $.post(
        "../admin-data/crud_detalle_estudiante.php",
        { tabla: "asistencias", accion: "eliminar", id: id },
        function(resp) {
          if (resp.trim() === "1") {
            alertify.success("Asistencia eliminada");
            cargarAsistencias();
            bootstrap.Modal.getInstance($("#modalEliminarAsistencia")[0]).hide();
          } else {
            console.error("Error al eliminar asistencia:", resp);
            alertify.error("Error al eliminar (ver consola)");
          }
        }
      );
    });

    // --- COMPORTAMIENTO ---

    function cargarComportamiento() {
        $.ajax({
        url: "../admin-data/crud_detalle_estudiante.php",
        type: "GET",
        data: { tabla: "comportamiento", estudiante_id: ESTUDIANTE_ID },
        dataType: "json",
        success: function(res) {
            $("#tablaComportamiento").html(res.html);
        },
        error: function(xhr, status, error) {
            $("#tablaComportamiento").html("<p>Error al cargar comportamiento: " + error + "</p>");
        }
        });
    }
    
    // 1) Abrir modal Agregar Comportamiento
    $("#btnAgregarComportamiento").click(function(){
        $("#modalComportamientoLabel").text("Agregar Comportamiento");
        $("#comportamiento_accion").val("agregar");
        $("#comportamiento_id, textarea[name='descripcion'], input[name='fecha']").val("");
        new bootstrap.Modal($("#modalComportamiento")[0]).show();
    });
    
    // 2) Editar Comportamiento (delegado)
    $(document).on("click", ".btnEditarComportamiento", function(){
        let $tr   = $(this).closest("tr");
        let id    = $(this).data("id");
        let desc  = $tr.find("td:eq(1)").text().trim();
        let fecha = $tr.find("td:eq(2)").text().trim();
    
        $("#modalComportamientoLabel").text("Editar Comportamiento");
        $("#comportamiento_accion").val("editar");
        $("#comportamiento_id").val(id);
        $("#formComportamiento textarea[name='descripcion']").val(desc);
        $("#formComportamiento input[name='fecha']").val(fecha);
    
        new bootstrap.Modal($("#modalComportamiento")[0]).show();
    });
    
    // 3) Guardar Comportamiento
    $("#btnGuardarComportamiento").click(function(){
        let dataForm = $("#formComportamiento").serialize();
        $.ajax({
        url: "../admin-data/crud_detalle_estudiante.php",
        type: "POST",
        data: dataForm,
        success: function(resp) {
            if (resp.trim() === "1") {
            alertify.success("Operación exitosa");
            cargarComportamiento();
            bootstrap.Modal.getInstance($("#modalComportamiento")[0]).hide();
            } else {
            console.error("Error al guardar comportamiento:", resp);
            alertify.error("Error en la operación (ver consola)");
            }
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error guardar comportamiento:", status, error, xhr.responseText);
            alertify.error("Error de comunicación (ver consola)");
        }
        });
    });
    
    // 4) Abrir modal Eliminar Comportamiento
    $(document).on("click", ".btnEliminarComportamiento", function(){
        let id = $(this).data("id");
        $("#btnConfirmarEliminarComportamiento").data("id", id);
        new bootstrap.Modal($("#modalEliminarComportamiento")[0]).show();
    });
    
    // 5) Confirmar eliminación
    $("#btnConfirmarEliminarComportamiento").click(function(){
        let id = $(this).data("id");
        $.post(
        "../admin-data/crud_detalle_estudiante.php",
        { tabla: "comportamiento", accion: "eliminar", id: id },
        function(resp) {
            if (resp.trim() === "1") {
            alertify.success("Comportamiento eliminado");
            cargarComportamiento();
            bootstrap.Modal.getInstance($("#modalEliminarComportamiento")[0]).hide();
            } else {
            console.error("Error al eliminar comportamiento:", resp);
            alertify.error("Error al eliminar (ver consola)");
            }
        }
        );
    });
  
    // Carga inicial de ambas pestañas
    cargarCalificaciones();
    cargarAsistencias();
    cargarComportamiento();
  });
  