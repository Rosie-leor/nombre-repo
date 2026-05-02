<?php
/**
 * Class tutor_model
 * -----------------------------------------------------
 * Modelo encargado de gestionar las operaciones de base
 * de datos relacionadas con los tutores dentro del
 * sistema de tutorias.
 *
 * Incluye metodos para autenticacion, consulta de datos
 * del tutor, relacion con alumnos y gestion de
 * canalizaciones.
 */
class tutor_model {

    /**
     * Variable que almacena la conexion a la base de datos
     * @var mysqli
     */
    private $db;

    /**
     * Constructor de la clase
     * -----------------------------------------------------
     * Inicializa la conexion a la base de datos utilizando
     * MySQLi y valida que la conexion se haya realizado
     * correctamente.
     */
    public function __construct() {
        $this->db = new mysqli('localhost', 'root', '', 'bd_tutorias');
        if ($this->db->connect_error) {
            die("Error al conectar a la base de datos: " . $this->db->connect_error);
        }
    }

    /**
     * Obtener id de usuario a partir del id del alumno
     * -----------------------------------------------------
     * Permite obtener el identificador del usuario asociado
     * a un alumno especifico para relacionar su informacion
     * dentro del sistema.
     *
     * @param int $id_alumno Identificador del alumno
     * @return int|null Id del usuario asociado o null si no existe
     */
    public function getUsuarioIdPorAlumno($id_alumno) {
        $sql = "SELECT id_usuario FROM alumno WHERE id_alumno = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id_alumno);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result['id_usuario'] ?? null;
    }

    /**
     * Obtener usuario por nombre de usuario
     * -----------------------------------------------------
     * Metodo utilizado durante el proceso de autenticacion
     * del tutor. Recupera la informacion del usuario junto
     * con los datos asociados al tutor.
     *
     * @param string $username Nombre de usuario
     * @return array|null Datos del usuario o null si no existe
     */
   public function getUsuarioByUsername($username) {
    $sql = "SELECT 
                u.id AS id_usuario,
                u.usuario,
                u.password,
                u.tipo,
                u.nombre,
                u.apellidos,
                u.correo,
                u.primera_vez,
                t.id_tutor,
                t.id_coordinador
            FROM usuarios u
            INNER JOIN tutor t ON t.id_usuario = u.id
            WHERE u.usuario = ? AND u.tipo = 'tutor'
            LIMIT 1";

    $stmt = $this->db->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

    /**
     * Obtener informacion del tutor por id de usuario
     * -----------------------------------------------------
     * Recupera los datos del tutor utilizando el
     * identificador del usuario asociado en el sistema.
     *
     * @param int $id_usuario Identificador del usuario
     * @return array|null Datos del tutor o null si no existe
     */
    public function getTutorByIdUsuario($id_usuario) {
        $sql = "SELECT * FROM tutor WHERE id_usuario = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id_usuario);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    /**
     * Actualizar estatus de una canalizacion
     * -----------------------------------------------------
     * Permite modificar el estado de una canalizacion
     * registrada dentro del sistema de tutorias.
     *
     * @param int $idCan Identificador de la canalizacion
     * @param string $estatus Nuevo estatus de la canalizacion
     * @return bool Resultado de la ejecucion de la consulta
     */
    public function actualizarEstatusCanalizacion($idCan, $estatus) {
        $sql = "UPDATE canalizaciones SET estatus = ? WHERE id_canalizacion = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("si", $estatus, $idCan);
        return $stmt->execute();
    }

}
?>