<?php
require_once __DIR__ . "/../../config/config.php"; // ajusta la ruta según tu estructura
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quantium</title>

    <!-- CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/inicio.css">

    <!-- JS propio -->
    <script src="<?= BASE_URL ?>public/js/password.js"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
    <div class="container">
        <div class="screen">
            <div class="screen__content">
                <div class="logo">
                    <img src="<?= BASE_URL ?>public/img/logoquantium.png" alt="Logo Quantium">
                </div>

                <!-- Acción del formulario -->
                <form class="login" action="../../controllers/controllerLogin.php" method="post">
                    <div class="login__field">
                        <ion-icon class="login__icon" name="person-circle-outline"></ion-icon>
                        <input type="email" class="login__input" name="correo" placeholder="Usuario">
                    </div>
                    <div class="login__field">
                        <ion-icon class="login__icon" name="lock-closed"></ion-icon>
                        <input type="password" class="login__input" id="pass" name="password" placeholder="Contraseña">
                        <ion-icon class="icon" name="eye-off" id="eye"></ion-icon>
                    </div>

                    <div class="checkbox">
                        <label><input type="checkbox"> Recordar usuario</label>
                    </div>
                    <button class="button login__submit">
                        <span class="button__text">Acceder</span>
                        <ion-icon class="button__icon" name="chevron-forward"></ion-icon>
                    </button>
                    <p class="forgot"><a href="<?= BASE_URL ?>views/Login/recuperarPassword.php">Recuperar contraseña?</a></p>
                </form>
            </div>
            <div class="screen__background">
                <span class="screen__background__shape screen__background__shape4"></span>
                <span class="screen__background__shape screen__background__shape3"></span>
                <span class="screen__background__shape screen__background__shape2"></span>
                <span class="screen__background__shape screen__background__shape1"></span>
            </div>
        </div>
    </div>

    <!-- Ionicons -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>

</html>