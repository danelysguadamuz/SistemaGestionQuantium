<?php

class DB
{
    private $conexion;

    public function __construct()
    {
        $this->conectarDB();
    }

    private function conectarDB()
    {
        // Cargar configuración desde variables de entorno
        $servidor = getenv("DB_HOST") ?: "localhost";
        $usuario = getenv("DB_USER") ?: "root";
        $password = getenv("DB_PASS") ?: "";
        $nombre_base_datos = getenv("DB_NAME") ?: "quantiumDB";

        try {
            $this->conexion = new PDO(
                "mysql:host=$servidor;dbname=$nombre_base_datos;charset=utf8mb4",
                $usuario,
                $password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,   // Lanzar excepciones
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Fetch seguro por defecto
                    PDO::ATTR_EMULATE_PREPARES => false            // Usar consultas preparadas reales
                ]
            );
        } catch (PDOException $e) {
            // Mejor: registrar el error en un log en lugar de mostrarlo
            error_log("Error de conexión: " . $e->getMessage());
            die("Error al conectar con la base de datos. Contacte al administrador.");
        }
    }

    public function getConexion()
    {
        return $this->conexion;
    }
}
