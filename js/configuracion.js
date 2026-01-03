// configuracion.js
$(function(){
    $("#btnGuardarConfig").click(function(){
      const data = $("#formConfig").serialize();
      $.post("../admin-data/crud_configuracion.php", data, function(resp){
        if (resp.success) {
          alertify.success("Configuración guardada");
        } else {
          alertify.error("Error al guardar (revisa servidor)");
        }
      }, 'json').fail(function(xhr, status, err){
        console.error("AJAX Error:", status, err, xhr.responseText);
        alertify.error("Error de comunicación");
      });
    });
  });
  