<?php
/**
 * Clase de conexion a la base de datos
 *
 * Esta clase se encarga de establecer la conexion
 * con la base de datos MySQL utilizando PDO.
 * Permite que los modelos del sistema puedan
 * realizar consultas de forma segura.
 *
 * @package Config
 */
class conectar {

    /**
     * Conexion activa a la base de datos
     *
     * Objeto PDO utilizado para ejecutar
     * consultas dentro del sistema.
     *
     * @var PDO
     */
    public $conexion;

    /**
     * Constructor de la clase conectar
     *
     * Inicializa la conexion a la base de datos
     * utilizando los parametros definidos en
     * el servidor local.
     *
     * @return void
     */
    public function __construct() {

        // Datos de conexion al servidor de base de datos
        $host = "localhost";        
        $bd = "bd_tutorias";        
        $usuario = "root";          
        $contraseña = "";           

        try {

            $this->conexion = new PDO(
                "mysql:host=$host;dbname=$bd;charset=utf8",
                $usuario,
                $contraseña
            );

            $this->conexion->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

        } catch (PDOException $e) {

            die("Error de conexion: " . $e->getMessage());
        }
    }
}