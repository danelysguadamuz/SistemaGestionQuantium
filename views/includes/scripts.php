<!-- jQuery -->
<script src="<?= BASE_URL ?>components/bower_components/jquery/dist/jquery.min.js"></script>
<script src="<?= BASE_URL ?>components/bower_components/jquery-ui/jquery-ui.min.js"></script>

<script>
  var idioma_espanol = {
    "sProcessing": "Procesando...",
    "sLengthMenu": "Mostrar _MENU_ registros",
    "sZeroRecords": "No se encontraron resultados",
    "sEmptyTable": "Ningún dato disponible",
    "sInfo": "Mostrando _START_ a _END_ de _TOTAL_ registros",
    "sInfoEmpty": "Mostrando 0 a 0 de 0 registros",
    "sInfoFiltered": "(filtrado de _MAX_ registros)",
    "sSearch": "Buscar:",
    "oPaginate": {
      "sFirst": "Primero",
      "sLast": "Último",
      "sNext": "Siguiente",
      "sPrevious": "Anterior"
    }
  };

  $(document).ready(function() {
    $(document).ready(function() {
      function cargar_contenido(id_div, archivo) {
        $('#' + id_div).load(archivo, function(response, status, xhr) {
          if (status == "error") {
            console.log("Error al cargar: " + xhr.status + " " + xhr.statusText);
          } else {
            console.log("Contenido cargado correctamente.");
          }
        });
      }

      // Carga inicial solo en el div de tarjetas
      cargar_contenido('tarjetas_container', '<?= BASE_URL ?>views/includes/contentTarjetas.php');
    });

  });
</script>

<!-- Bootstrap -->
<script src="<?= BASE_URL ?>components/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="<?= BASE_URL ?>components/dist/js/adminlte.min.js"></script>
<script src="<?= BASE_URL ?>components/plugins/DataTables/datatables.min.js"></script>
<script src="<?= BASE_URL ?>components/plugins/select2/select2.min.js"></script>
<script src="<?= BASE_URL ?>components/plugins/sweetalert2/sweetalert2.js"></script>