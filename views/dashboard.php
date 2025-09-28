<?php
session_start();
if (!isset($_SESSION['S_IDUSUARIO'])) {
    header('Location: ../Login/login.php');
    exit();
}
require_once('../config/config.php');
?>

<!DOCTYPE html>
<html>
  <?php include 'includes/head.php'; ?>
  <body class="hold-transition skin-blue sidebar-mini">
    <div class="wrapper">
      <?php include 'includes/header.php'; ?>
      <?php include 'includes/sidebar.php'; ?>
      <?php include 'includes/content.php'; ?>
      <?php include 'includes/footer.php'; ?>
    </div>
    <?php include 'includes/scripts.php'; ?>
  </body>
</html>
