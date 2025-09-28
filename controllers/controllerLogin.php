<?php
require_once(__DIR__ . "/../models/Cliente.php");


// Verificar si se ha enviado un formulario por método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verificar si los campos del formulario están presentes
    if (isset($_POST['correo'], $_POST['password'])) {
        // Obtener datos del formulario
        $correo = $_POST['correo'];
        $password = $_POST['password'];

        // Crear una instancia de la clase Usuario
        $usuario = new Cliente($correo, $password);

        // Iniciar sesión
        $usuario->iniciarSesion();
        
    } else {
        echo "Faltan campos en el formulario.";
    }
} else {
    echo "Acceso no permitido.";
}
