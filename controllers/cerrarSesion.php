<?php
require_once('../models/Cliente.php');


try {
    $usuario = new Cliente();
    $usuario->cerrarSesion();
} catch (Exception $e) {

    echo "Error al obtener datos del usuario: " . $e->getMessage();
}
