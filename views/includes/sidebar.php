<aside class="main-sidebar">
  <section class="sidebar">
    <div class="user-panel">
      <div class="pull-left image">
        <img src="<?= BASE_URL ?>components/dist/img/user2-160x160.jpg" class="img-circle" alt="User Image">
      </div>
      <div class="pull-left info">
        <p><?php echo $_SESSION['S_NOMBRE']; ?></p>
        <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
      </div>
    </div>

    <ul class="sidebar-menu" data-widget="tree">
      <li class="header">MENÚ PRINCIPAL</li>
      
        <!-- Usuarios -->
      <li>
        <a href="#" onclick="cargar_contenido('tarjetas_container', '<?= BASE_URL ?>views/includes/contentCliente.php'); return false;">
          <i class="fa fa-users"></i> <span>Clientes</span>
        </a>
      </li>

      <!-- Reportes -->
      <li>
        <a href="#" onclick="cargar_contenido('tarjetas_container','<?= BASE_URL ?>views/includes/contentReportes.php'); return false;">
          <i class="fa fa-area-chart"></i> <span>Reportes</span>
        </a>
      </li>

      <!-- Garantias -->
      <li>
        <a href="#" onclick="cargar_contenido('tarjetas_container','<?= BASE_URL ?>views/includes/contentReportes.php'); return false;">
          <i class="fa fa-file-pdf-o"></i> <span>Garantias</span>
        </a>
      </li>

      <!-- Incidencias -->
      <li>
        <a href="#" onclick="cargar_contenido('tarjetas_container','<?= BASE_URL ?>views/includes/contentReportes.php'); return false;">
          <i class="fa fa-bell"></i> <span>Incidencias</span>
        </a>
      </li>

      <!-- Ticket -->
      <li>
        <a href="#" onclick="cargar_contenido('tarjetas_container','<?= BASE_URL ?>views/includes/contentReportes.php'); return false;">
          <i class="fa fa-qrcode"></i> <span>Ticket</span>
        </a>
      </li>


      <!-- Rol -->
      <li>
        <a href="#" onclick="cargar_contenido('tarjetas_container','<?= BASE_URL ?>views/includes/contentReportes.php'); return false;">
          <i class="fa fa-sitemap"></i> <span>Roles</span>
        </a>
      </li>


      <!-- Materiales -->
      <li>
        <a href="#" onclick="cargar_contenido('tarjetas_container','<?= BASE_URL ?>views/includes/contentReportes.php'); return false;">
          <i class="fa fa-shopping-cart"></i> <span>Materiales</span>
        </a>
      </li>








    </ul>
  </section>
</aside>