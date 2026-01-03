var currentGrupoId = null;

// Función para editar la asignación de docentes de una materia
function editarDocentesMateria(materiaId) {
    $.ajax({
      url: "../admin-data/detalle_docentes_materia.php",
      type: "GET",
      data: { id: materiaId },
      dataType: "json",
      success: function(data) {
        // Se espera que 'data.docentes' contenga el HTML con la tabla de docentes asignados
        $("#contenidoDocentesMateria").html(data.docentes);
        // Guardar el id de la materia en los campos ocultos de los modales
        $("#materiaIdDocente").val(materiaId);
        $("#materiaIdDesvDocente").val(materiaId);
        $("#grupoIdDesvDocente").val(data.grupo_codigo);
        var modal = new bootstrap.Modal(document.getElementById('detalleDocentesModal'));
        modal.show();
      },
      error: function() {
        alertify.error("Error al cargar el detalle de docentes.");
      }
    });
  }

  //Funcion para mostrar la inscripcion de los estudiantes
  function cargarGruposInscripcion(materiaId) {
    $.ajax({
        url: "../admin-data/relaciones-academicas-data/get_grupos.php", // Endpoint que debe devolver la estructura HTML en JSON.
        type: "GET",
        data: { id: materiaId },
        dataType: "json",
        success: function(data) {
            if(data.grupos) {
                $("#gruposContainer").html(data.grupos);
                var modal = new bootstrap.Modal(document.getElementById('detalleInscripcionModal'));
                modal.show();
            } else {
                $("#gruposContainer").html("<p>No se encontraron grupos para esta materia.</p>");
                alertify.error("No se encontraron grupos.");
            }
        },
        error: function() {
            alertify.error("Error al cargar los grupos.");
        }
    });
}

  // Vincular Docente a Materia
  $("#btnVincularDocente").click(function(){
        var materiaId = $("#materiaIdDocente").val();
        var docenteId = $("#docenteSelect").val();
        var grupoId = $("#grupoSelectDocente").val(); // Valor del grupo seleccionado
        console.log("Datos a enviar - Materia:", materiaId, "Docente:", docenteId, "Grupo:", grupoId);
        
        $.ajax({
            url: "../admin-data/crud_relaciones_docentes.php",
            type: "POST",
            data: {
                accion: "agregar",
                docente_id: docenteId,
                materia_id: materiaId,
                grupo_id: grupoId
            },
            success: function(response) {
                console.log("Respuesta del servidor:", response);
                if(response == "1"){
                    alertify.success("Docente vinculado correctamente");
                    setTimeout(function(){ location.reload(); }, 1500);
                } else {
                    alertify.error("Error al vincular docente. Respuesta: " + response);
                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX Error:", status, error);
                alertify.error("AJAX Error: " + error);
            }
        });
    });


  // Desvincular Docente de Materia
    $("#btnDesvincularDocente").click(function(){
        var materiaId = $("#materiaIdDesvDocente").val();
        var docenteId = $("#docenteDesvSelect").val();
        var grupoId = $("#grupoSelectDocenteDesv").val();
        
        console.log("Datos a enviar - Materia:", materiaId, "Docente:", docenteId, "Grupo:", grupoId);
        
        $.ajax({
            url: "../admin-data/crud_relaciones_docentes.php",
            type: "POST",
            data: {
                accion: "eliminar",
                docente_id: docenteId,
                materia_id: materiaId,
                grupo_id: grupoId
            },
            success: function(response) {
                console.log("Respuesta del servidor:", response);
                if(response == "1"){
                    alertify.success("Docente desvinculado correctamente");
                    setTimeout(function(){ location.reload(); }, 1500);
                } else {
                    alertify.error("Error al desvincular docente. Respuesta: " + response);
                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX Error:", status, error);
                alertify.error("AJAX Error: " + error);
            }
        });
    });

  // Cuando se muestre el modal de detalle de inscripción, actualizamos el hidden para "Agregar Estudiante"
    $('#detalleInscripcionModal').on('shown.bs.modal', function () {
        // Busca la pestaña activa en el contenedor de pestañas (asegúrate de que el contenedor tenga el id 'gruposTab')
        var activeTab = $('#gruposTab .nav-link.active');
        currentGrupoId = activeTab.data('grupo'); // Lee el atributo data-grupo
        console.log("Grupo id obtenido:", currentGrupoId);
        // Actualiza el input oculto en el modal de vinculación
        $("#grupoIdEstudiante").val(currentGrupoId);
        
        // Si también tienes un modal de desvinculación que use el mismo grupo, actualízalo de forma similar:
        $("#grupoIdDesvEstudiante").val(currentGrupoId);
    });

    // Usa event delegation para adjuntar el evento cuando se activen las pestañas
    $(document).on('shown.bs.tab', '#gruposTab .nav-link', function(e) {
        var grupoId = $(e.target).data('grupo'); 
        currentGrupoId = grupoId; // Actualiza la variable global
        console.log("Nuevo grupo activo:", currentGrupoId);
        // Actualiza también los inputs ocultos para vinculación y desvinculación,
        // si es necesario en tiempo real:
        $("#grupoIdEstudiante").val(currentGrupoId);
        $("#grupoIdDesvEstudiante").val(currentGrupoId);
    });

  // Vincular Estudiante a Materia
  $("#btnVincularEstudiante").click(function(){
    var grupoId = currentGrupoId;
    console.log("Valor a enviar (grupo_id):", grupoId);
    var estudianteId = $("#estudianteSelect").val();
    $.ajax({
        url: "../admin-data/crud_relaciones_estudiantes.php",
        type: "POST",
        data: {
            accion: "agregar",
            estudiante_id: estudianteId,
            grupo_id: grupoId
        },
        success: function(response) {
            console.log("Grupo: ", grupoId, "Respuesta del servidor:", response);
            if(response == "1"){
                alertify.success("Estudiante vinculado correctamente");
                setTimeout(function(){ location.reload(); }, 1500);
            } else {
                alertify.error("Error al vincular estudiante. Respuesta: " + response);
            }
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error:", status, error);
            alertify.error("AJAX Error: " + error);
        }
    });
});


  // Desvincular Estudiante de Materia
  $("#btnDesvincularEstudiante").click(function(){
    // Usamos el valor global que se actualizó al abrir el modal (o al cambiar pestaña)
    var grupoId = currentGrupoId;
    var estudianteId = $("#estudianteDesvSelect").val();
    $.ajax({
        url: "../admin-data/crud_relaciones_estudiantes.php",
        type: "POST",
        data: {
            accion: "eliminar",
            estudiante_id: estudianteId,
            grupo_id: grupoId
        },
        success: function(response) {
            console.log("Grupo:", grupoId, "Respuesta:", response);
            if(response == "1"){
                alertify.success("Estudiante desvinculado correctamente");
                setTimeout(function(){ location.reload(); }, 1500);
            } else {
                alertify.error("Error al desvincular estudiante. Respuesta: " + response);
            }
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error:", status, error);
            alertify.error("AJAX Error: " + error);
        }
    });
});



  // Cuando se abra el modal de vinculación de docentes, carga los docentes NO vinculados.
  $('#modalVincularDocente').on('show.bs.modal', function (event) {
      var materiaId = $('#materiaIdDocente').val();
      $.ajax({
          url: "../admin-data/relaciones-academicas-data/docentes_no_vinculados.php",
          data: { id: materiaId },
          type: "GET",
          dataType: "json",
          success: function(data) {
            console.log("Materia actual (nombre): ", materiaId);
              if(data.options) {
                  $("#docenteSelect").html(data.options);
              }
          },
          error: function() {
              alertify.error("Error al cargar los docentes disponibles");
          }
      });

      $.ajax({
            url: "../admin-data/relaciones-academicas-data/get_grupos.php",
            type: "GET",
            data: { id: materiaId, mode: "options" },
            dataType: "json",
            success: function(data) {
                console.log("Materia actual (select): ", materiaId);
                if(data.options) {
                    $("#grupoSelectDocente").html(data.options);
                } else {
                    $("#grupoSelectDocente").html("<option value=''>No hay grupos disponibles</option>");
                }
            },
            error: function(xhr, status, error) {
                alertify.error("Error al cargar los grupos: " + error);
            }
        });
  });

  // Cuando se abra el modal de desvinculación de docentes, carga los docentes vinculados.
  $('#modalDesvincularDocente').on('show.bs.modal', function (event) {
      var materiaId = $('#materiaIdDesvDocente').val();

      $.ajax({
          url: "../admin-data/relaciones-academicas-data/docentes_vinculados.php",
          data: { id: materiaId },
          type: "GET",
          dataType: "json",
          success: function(data) {
              if(data.options) {
                  $("#docenteDesvSelect").html(data.options);
              }
          },
          error: function() {
              alertify.error("Error al cargar los docentes vinculados");
          }
      });

      $.ajax({
        url: "../admin-data/relaciones-academicas-data/get_grupos.php",
        type: "GET",
        data: { id: materiaId, mode: "options" },
        dataType: "json",
        success: function(data) {
            console.log("Materia actual (select desvincular):", materiaId);
            if(data.options) {
                $("#grupoSelectDocenteDesv").html(data.options);
            } else {
                $("#grupoSelectDocenteDesv").html("<option value=''>No hay grupos disponibles</option>");
            }
        },
        error: function(xhr, status, error) {
            alertify.error("Error al cargar los grupos: " + error);
        }
    });
  });

  // Al abrir el modal de vinculación de estudiantes, carga los estudiantes que NO están inscritos
  $('#modalVincularEstudiante').on('show.bs.modal', function (event) {
    var grupoId = currentGrupoId;
    $("#grupoIdEstudiante").val(grupoId);
    
    $.ajax({
        url: "../admin-data/relaciones-academicas-data/estudiantes_no_vinculados.php",
        data: { grupo_id: grupoId },
        type: "GET",
        dataType: "json",
        success: function(data) {
            if(data.options) {
                $("#estudianteSelect").html(data.options);
            } else {
                $("#estudianteSelect").html("<option value=''>No hay estudiantes disponibles</option>");
            }
        },
        error: function(xhr, status, error) {
            alertify.error("Error al cargar los estudiantes disponibles: " + error);
        }
    });
});



  // Al abrir el modal de desvinculación de estudiantes, carga los estudiantes que SÍ están inscritos
  $('#modalDesvincularEstudiante').on('show.bs.modal', function (event) {
    var grupoId = currentGrupoId;
    $(this).find('#grupoIdDesvEstudiante').val(grupoId);

    $.ajax({
        url: "../admin-data/relaciones-academicas-data/estudiantes_vinculados.php",
        data: { grupo_id: grupoId },
        type: "GET",
        dataType: "json",
        success: function(data) {
            if(data.options) {
                $("#estudianteDesvSelect").html(data.options);
            }
        },
        error: function() {
            alertify.error("Error al cargar los estudiantes vinculados");
        }
    });
});
