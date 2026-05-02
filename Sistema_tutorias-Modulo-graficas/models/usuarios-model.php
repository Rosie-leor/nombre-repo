<?php
/**
 * Se incluye el archivo de conexion a la base de datos
 */
include_once 'config/conexiondb.php'; 

/**
 * Class usuarios_model
 * -----------------------------------------------------
 * Modelo encargado de gestionar todas las operaciones
 * relacionadas con la tabla usuarios dentro del sistema.
 *
 * Incluye funciones para autenticacion, registro,
 * consulta, actualizacion, eliminacion de usuarios
 * y gestion de contraseñas.
 */
class usuarios_model {

    /**
     * Propiedad que almacena la conexion a la base de datos
     * @var PDO
     */
    private $db;          

    /**
     * Identificador del usuario
     * @var int
     */
    private $id;        

    /**
     * Nombre de usuario
     * @var string
     */
    private $usuario;    

    /**
     * Contrasena del usuario
     * @var string
     */
    private $password;  

    /**
     * Tipo de usuario dentro del sistema
     * @var string
     */
    private $tipo;        

    /**
     * Indica si es la primera vez que el usuario inicia sesion
     * @var int
     */
    private $primera_vez; 

    /**
     * Constructor
     * -----------------------------------------------------
     * Inicializa la conexion con la base de datos mediante
     * la clase de conexion definida en el sistema.
     */
    public function __construct() {
        $this->db = (new conectar())->conexion; 
    }

    /**
     * Getters y Setters
     */

    /**
     * Obtiene el id del usuario
     * @return int
     */
    public function get_Id() { return $this->id; }

    /**
     * Asigna el id del usuario
     * @param int $id
     */
    public function set_Id($id) { $this->id = $id; }

    /**
     * Obtiene el nombre de usuario
     * @return string
     */
    public function get_Usuario() { return $this->usuario; }

    /**
     * Asigna el nombre de usuario
     * @param string $usuario
     */
    public function set_Usuario($usuario) { $this->usuario = $usuario; }

    /**
     * Obtiene la contrasena del usuario
     * @return string
     */
    public function get_Password() { return $this->password; }

    /**
     * Asigna la contrasena del usuario
     * @param string $password
     */
    public function set_Password($password) { $this->password = $password; }

    /**
     * Obtiene el tipo de usuario
     * @return string
     */
    public function get_Tipo() { return $this->tipo; }

    /**
     * Asigna el tipo de usuario
     * @param string $tipo
     */
    public function set_Tipo($tipo) { $this->tipo = $tipo; }

    /**
     * Obtiene el valor que indica si es la primera vez
     * que el usuario inicia sesion
     * @return int
     */
    public function get_PrimeraVez() { return $this->primera_vez; }

    /**
     * Asigna el valor de primera vez
     * @param int $primera_vez
     */
    public function set_PrimeraVez($primera_vez) { $this->primera_vez = $primera_vez; }

   
    /**
     * Login
     * -----------------------------------------------------
     * Busca un usuario por su nombre de usuario para
     * validar el proceso de autenticacion en el sistema.
     *
     * @param object $obj Objeto que contiene los datos del usuario
     * @return array|null Datos del usuario si existe
     */
    public function login($obj) {
        $sql = "SELECT * FROM usuarios WHERE usuario = :usuario LIMIT 1"; 
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':usuario', $obj->get_Usuario()); 
        $stmt->execute(); 
        return $stmt->fetch(PDO::FETCH_ASSOC); 
    }

    /**
     * Crear o guardar usuario
     * -----------------------------------------------------
     * Inserta un nuevo usuario en la base de datos
     * encriptando previamente su contrasena.
     *
     * @param object $obj Objeto con los datos del usuario
     * @return bool Resultado de la ejecucion
     */
    public function save($obj) {
        $hash = password_hash($obj->get_Password(), PASSWORD_DEFAULT); 
        $sql = "INSERT INTO usuarios (usuario, password, tipo, primera_vez) 
                VALUES (:usuario, :password, :tipo, 1)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':usuario', $obj->get_Usuario());
        $stmt->bindValue(':password', $hash);
        $stmt->bindValue(':tipo', $obj->get_Tipo());
        return $stmt->execute(); 
    }

    /**
     * Leer usuarios
     * -----------------------------------------------------
     * Obtiene todos los usuarios registrados
     * dentro del sistema.
     *
     * @return array Lista de usuarios
     */
    public function getAll() {
        $sql = "SELECT * FROM usuarios";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC); 
    }

    /**
     * Obtener usuario por id
     * -----------------------------------------------------
     * Recupera la informacion de un usuario
     * utilizando su identificador.
     *
     * @param int $id Identificador del usuario
     * @return array|null Datos del usuario
     */
    public function getById($id) {
        $sql = "SELECT * FROM usuarios WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Actualizar usuario
     * -----------------------------------------------------
     * Permite modificar los datos de un usuario existente.
     * La contrasena solo se actualiza si se proporciona
     * una nueva durante la operacion.
     *
     * @param object $obj Objeto con los datos actualizados
     * @return bool Resultado de la ejecucion
     */
    public function update($obj) {
        $sql = "UPDATE usuarios SET usuario = :usuario, tipo = :tipo";
        if (!empty($obj->get_Password())) { 
            $sql .= ", password = :password";
        }
        $sql .= " WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':usuario', $obj->get_Usuario());
        $stmt->bindValue(':tipo', $obj->get_Tipo());
        $stmt->bindValue(':id', $obj->get_Id());

        if (!empty($obj->get_Password())) {
            $hash = password_hash($obj->get_Password(), PASSWORD_DEFAULT);
            $stmt->bindValue(':password', $hash);
        }

        return $stmt->execute(); 
    }

    /**
     * Eliminar usuario
     * -----------------------------------------------------
     * Elimina un usuario de la base de datos utilizando
     * su identificador.
     *
     * @param int $id Identificador del usuario
     * @return bool Resultado de la ejecucion
     */
    public function delete($id) {
        $sql = "DELETE FROM usuarios WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id);
        return $stmt->execute(); 
    }

    /**
     * Verificar contrasena actual
     * -----------------------------------------------------
     * Comprueba si la contrasena actual ingresada por el
     * usuario coincide con la almacenada en la base de datos.
     *
     * @param int $id_usuario Identificador del usuario
     * @param string $password_actual Contrasena ingresada
     * @return bool Resultado de la verificacion
     */
    public function verificarPasswordActual($id_usuario, $password_actual) {
        $sql = "SELECT password FROM usuarios WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_usuario]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) return false;

        return password_verify($password_actual, $user['password']); 
    }

    /**
     * Cambiar contrasena
     * -----------------------------------------------------
     * Actualiza la contrasena de un usuario en el sistema
     * aplicando encriptacion antes de almacenarla.
     *
     * @param int $id_usuario Identificador del usuario
     * @param string $password_nueva Nueva contrasena
     * @return bool Resultado de la ejecucion
     */
    public function cambiarPassword($id_usuario, $password_nueva) {
        $hash = password_hash($password_nueva, PASSWORD_DEFAULT);
        $sql = "UPDATE usuarios SET password = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$hash, $id_usuario]);
    }
}
?>