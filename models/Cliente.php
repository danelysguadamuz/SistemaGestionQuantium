<?php

require_once("../config/config.php");
require_once("../database/DB.php");


class Cliente
{
    private $correo;
    private $password;
    private $conexion;

    public function __construct($correo = null, $password = null)
    {
        $this->correo = $correo;
        $this->password = $password;

        $database = new DB();
        $this->conexion = $database->getConexion();
    }

    /**
     * Inicia sesión de usuario con validación segura
     */
    public function iniciarSesion()
    {
        try {
            if (empty($this->correo) || empty($this->password)) {
                echo "Debe ingresar usuario y contraseña.";
                return;
            }

            $query = "SELECT * FROM usuario WHERE correo = :correo LIMIT 1";
            $stmt = $this->conexion->prepare($query);
            $stmt->bindValue(':correo', $this->correo, PDO::PARAM_STR);
            $stmt->execute();

            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            // Verificar si el usuario existe y validar contraseña
            // if ($usuario && password_verify($this->password, $usuario['password'])) {
            if ($usuario && $this->password === $usuario['password']) {
                session_start();
                $_SESSION['S_IDUSUARIO'] = $usuario['cedula'];
                $_SESSION['S_NOMBRE'] = $usuario['nombre'];
                $_SESSION['S_ROL'] = $usuario['id_rol'];
                $_SESSION['S_datosUsuario'] = $usuario;

                $this->redirigirSegunRol($_SESSION['S_ROL']);
            } else {
                echo "Credenciales incorrectas.";
            }
        } catch (Exception $e) {
            error_log("Error en iniciarSesion: " . $e->getMessage());
            echo "Ocurrió un error al iniciar sesión.";
        }
    }

    /**
     * Redirige según el rol
     */
    private function redirigirSegunRol($rol)
    {
        switch ($rol) {
            case 1: // Administrador
                header("Location: " . BASE_URL . "views/dashboard.php");
                break;
            case 2: // Supervisor
                header("Location: " . BASE_URL . "supervisor/index.php");
                break;
            case 3: // Agente
                header("Location: " . BASE_URL . "agente/index.php");
                break;
            case 4: // Cliente
                header("Location: " . BASE_URL . "view/Escritorio/homecliente.php");
                break;
            default:
                echo "Rol no válido.";
                break;
        }
        exit();
    }



    /**
     * Inserta un nuevo usuario con password encriptado
     */
    public function insertarUsuario($nuevosDatos, $archivoFoto = null)
    {
        try {
            if ($this->cedulaExistente($nuevosDatos['cedula'])) {
                echo "El usuario ya está registrado.";
                return;
            }

            // Definir la foto
            $nombreFoto = 'default.png'; // valor por defecto
            if ($archivoFoto && $archivoFoto['error'] === UPLOAD_ERR_OK) {
                $rutaDestino = 'uploads/'; // carpeta donde guardar las imágenes
                $nombreFoto = time() . '_' . basename($archivoFoto['name']); // nombre único
                move_uploaded_file($archivoFoto['tmp_name'], $rutaDestino . $nombreFoto);
            }

            $query = "INSERT INTO usuario 
            (cedula, nombre, apellido, edad, telefono, correo, password, foto, direccion, numero_contrato,  id_rol) 
            VALUES (:cedula, :nombre, :apellido, :edad, :telefono, :correo, :password, :foto, :direccion, :numero_contrato, :id_rol)";

            $stmt = $this->conexion->prepare($query);

            $stmt->bindValue(':cedula', $nuevosDatos['cedula'], PDO::PARAM_STR);
            $stmt->bindValue(':nombre', $nuevosDatos['nombre'], PDO::PARAM_STR);
            $stmt->bindValue(':apellido', $nuevosDatos['apellido'], PDO::PARAM_STR);
            $stmt->bindValue(':edad', $nuevosDatos['edad'], PDO::PARAM_INT);
            $stmt->bindValue(':telefono', $nuevosDatos['telefono'], PDO::PARAM_STR);
            $stmt->bindValue(':correo', $nuevosDatos['correo'], PDO::PARAM_STR);
            $stmt->bindValue(':password', password_hash($nuevosDatos['password'], PASSWORD_BCRYPT));
            $stmt->bindValue(':foto', $nombreFoto, PDO::PARAM_STR);
            $stmt->bindValue(':direccion', $nuevosDatos, PDO::PARAM_STR);
            $stmt->bindValue(':numero_contrato', $nuevosDatos, PDO::PARAM_STR);
            $stmt->bindValue(':id_rol', $nuevosDatos['id_rol'], PDO::PARAM_INT);

            $stmt->execute();
            echo "Usuario registrado exitosamente.";
        } catch (Exception $e) {
            error_log("Error en insertarUsuario: " . $e->getMessage());
            echo "Ocurrió un error al registrar el usuario.";
        }
    }


    /**
     * Obtiene todos los usuarios con sus roles
     */
    public function obtenerUsuarios()
    {
        try {
            $query = "SELECT u.*, r.rol_tipo 
                      FROM usuario u
                      INNER JOIN rol r ON u.id_rol = r.rol_id";
            $stmt = $this->conexion->query($query);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error en obtenerUsuarios: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Elimina un usuario por ID
     */
    public function eliminarUsuario($usuarioId)
    {
        try {
            $query = "DELETE FROM usuario WHERE id = :id";
            $stmt = $this->conexion->prepare($query);
            $stmt->bindValue(':id', $usuarioId, PDO::PARAM_INT);
            $stmt->execute();

            echo $stmt->rowCount() > 0
                ? "Usuario eliminado exitosamente."
                : "No se encontró el usuario.";
        } catch (Exception $e) {
            error_log("Error en eliminarUsuario: " . $e->getMessage());
            echo "Ocurrió un error al eliminar usuario.";
        }
    }

    /**
     * Verifica si la cédula ya existe
     */
    private function cedulaExistente($usuario_cedula)
    {
        try {
            $query = "SELECT COUNT(*) as count FROM usuario WHERE cedula = :cedula";
            $stmt = $this->conexion->prepare($query);
            $stmt->bindValue(':cedula', $usuario_cedula, PDO::PARAM_STR);
            $stmt->execute();

            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            return ($resultado['count'] > 0);
        } catch (Exception $e) {
            error_log("Error en cedulaExistente: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtiene un usuario por su ID
     */
    public function obtenerUsuarioPorId($usuarioId)
    {
        try {
            $query = "SELECT u.*, r.rol_tipo 
                      FROM usuario u
                      INNER JOIN rol r ON u.id_rol = r.rol_id 
                      WHERE id = :id";

            $stmt = $this->conexion->prepare($query);
            $stmt->bindValue(':id', $usuarioId, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error en obtenerUsuarioPorId: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Actualiza datos de usuario
     */
    public function actualizarUsuario($usuarioId, $nuevosDatos, $archivoFoto = null)
    {
        try {
            // Obtener usuario actual para mantener la contraseña y la foto si no se actualizan
            $usuarioActual = $this->obtenerUsuarioPorId($usuarioId);

            // Manejo de la foto
            $nombreFoto = $usuarioActual['foto']; // foto actual por defecto
            if ($archivoFoto && $archivoFoto['error'] === UPLOAD_ERR_OK) {
                $rutaDestino = 'uploads/'; // carpeta donde guardar las imágenes
                $nombreFoto = time() . '_' . basename($archivoFoto['name']); // nombre único
                move_uploaded_file($archivoFoto['tmp_name'], $rutaDestino . $nombreFoto);
            }

            // Manejo de la contraseña
            $password = !empty($nuevosDatos['password'])
                ? password_hash($nuevosDatos['password'], PASSWORD_BCRYPT)
                : $usuarioActual['password'];

            $query = "UPDATE usuario 
                  SET cedula = :cedula, 
                      nombre = :nombre, 
                      apellido = :apellido,
                      edad = :edad,
                      telefono = :telefono,
                      correo = :correo,
                      password = :password,
                      foto = :foto,
                      direccion = direccion,
                      id_rol = :id_rol
                  WHERE id = :id";

            $stmt = $this->conexion->prepare($query);

            $stmt->bindValue(':id', $usuarioId, PDO::PARAM_INT);
            $stmt->bindValue(':cedula', $nuevosDatos['cedula'], PDO::PARAM_STR);
            $stmt->bindValue(':nombre', $nuevosDatos['nombre'], PDO::PARAM_STR);
            $stmt->bindValue(':apellido', $nuevosDatos['apellido'], PDO::PARAM_STR);
            $stmt->bindValue(':edad', $nuevosDatos['edad'], PDO::PARAM_INT);
            $stmt->bindValue(':telefono', $nuevosDatos['telefono'], PDO::PARAM_STR);
            $stmt->bindValue(':correo', $nuevosDatos['correo'], PDO::PARAM_STR);
            $stmt->bindValue(':password', $password, PDO::PARAM_STR);
            $stmt->bindValue(':foto', $nombreFoto, PDO::PARAM_STR);
            $stmt->bindValue(':direccion', $nuevosDatos['direccion'], PDO::PARAM_STR);
            $stmt->bindValue(':id_rol', $nuevosDatos['id_rol'], PDO::PARAM_INT);

            $stmt->execute();

            echo "Usuario actualizado exitosamente.";
        } catch (Exception $e) {
            error_log("Error en actualizarUsuario: " . $e->getMessage());
            echo "Ocurrió un error al actualizar usuario.";
        }
    }

    /**
     * Cierra sesión
     */
    public function cerrarSesion()
    {
        session_start();
        session_destroy();
        header("Location: " . BASE_URL . "views/Login/login.php");
        exit();
    }
}
