<?php
include_once 'config/conexiondb.php';

/**
 * Modelo Coordinador
 *
 * Gestiona todas las operaciones relacionadas con el coordinador,
 * incluyendo usuarios, expedientes de alumnos y canalizaciones.
 */
class coordinador_model {
    
    /**
     * Conexion a la base de datos
     * @var PDO
     */
    private $db;

    /**
     * Constructor
     *
     * Inicializa la conexion a la base de datos mediante la clase conectar
     */
    public function __construct() {
        $this->db = (new conectar())->conexion;
    }

    // USUARIO

    /**
     * Obtener datos de un usuario coordinador por su nombre de usuario
     *
     * @param string $username Nombre de usuario
     * @return array|false Datos del usuario o false si no existe
     */
    public function getUsuarioByUsername($username) {
        $stmt = $this->db->prepare("
            SELECT 
                u.id,
                u.usuario,
                u.password,
                u.tipo,
                u.nombre,
                u.apellidos,
                c.id_coordinador
            FROM usuarios u
            JOIN coordinador_tutorias c ON c.id_usuario = u.id
            WHERE u.usuario = :usuario
            LIMIT 1
        ");

        $stmt->bindParam(':usuario', $username, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // EXPEDIENTES

    /**
     * Buscar expedientes de alumnos segun filtros
     *
     * @param int|string $semestre ID del semestre (opcional)
     * @param int|string $carrera ID de la carrera (opcional)
     * @param int|string $sede ID de la sede (opcional)
     * @return array Lista de alumnos con sus datos y canalizaciones
     */
    public function buscarExpedientes($semestre, $carrera, $sede) {

        $sql = "SELECT 
                    a.id_alumno,
                    a.matricula,
                    u.nombre,
                    u.apellidos,
                    car.nombre AS carrera,
                    sem.numero AS semestre,
                    se.nombre AS sede,
                    c.id_canalizacion
                FROM alumno a
                INNER JOIN usuarios u ON a.id_usuario = u.id
                INNER JOIN carreras car ON a.id_carrera = car.id_carrera
                INNER JOIN semestres sem ON a.id_semestre = sem.id_semestre
                INNER JOIN sedes se ON a.id_sede = se.id_sede
                LEFT JOIN canalizaciones c ON c.id_alumno = a.id_alumno
                WHERE 1=1";

        $params = [];

        if (isset($semestre) && $semestre !== '') {
            $sql .= " AND a.id_semestre = :semestre";
            $params[':semestre'] = $semestre;
        }

        if (isset($carrera) && $carrera !== '') {
            $sql .= " AND a.id_carrera = :carrera";
            $params[':carrera'] = $carrera;
        }

        if (isset($sede) && $sede !== '') {
            $sql .= " AND a.id_sede = :sede";
            $params[':sede'] = $sede;
        }

        $sql .= " ORDER BY u.apellidos, u.nombre";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // CATALOGOS PARA FILTROS

    /**
     * Obtener lista de sedes
     *
     * @return array Lista de sedes con id y nombre
     */
    public function getSedes() {
        $sql = "SELECT id_sede, nombre FROM sedes ORDER BY nombre ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtener lista de carreras
     *
     * @return array Lista de carreras con id y nombre
     */
    public function getCarreras() {
        $sql = "SELECT id_carrera, nombre FROM carreras ORDER BY nombre ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtener lista de semestres
     *
     * @return array Lista de semestres con id y numero
     */
    public function getSemestres() {
        $sql = "SELECT id_semestre, numero FROM semestres ORDER BY numero ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // CANALIZACIONES

    /**
     * Obtener todas las canalizaciones registradas
     *
     * @return array Lista de canalizaciones con datos de alumno, maestro, materia y estado
     */
    public function getCanalizaciones() {
        $sql = "SELECT 
                    c.id_canalizacion,
                    a.matricula,
                    CONCAT(u.nombre, ' ', u.apellidos) AS alumno,
                    se.numero AS semestre,
                    ca.nombre AS carrera,
                    m.nombre_materia AS materia,
                    CONCAT(um.nombre, ' ', um.apellidos) AS maestro,
                    c.fecha,
                    c.estatus,
                    c.documento
                FROM canalizaciones c
                INNER JOIN alumno a ON c.id_alumno = a.id_alumno
                INNER JOIN usuarios u ON a.id_usuario = u.id
                INNER JOIN carreras ca ON a.id_carrera = ca.id_carrera
                INNER JOIN semestres se ON a.id_semestre = se.id_semestre
                LEFT JOIN materia m ON c.id_materia = m.id_materia
                LEFT JOIN maestro ma ON c.id_maestro = ma.id_maestro
                LEFT JOIN usuarios um ON ma.id_usuario = um.id
                ORDER BY c.fecha DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtener detalle de una canalizacion por su ID
     *
     * @param int $id ID de la canalizacion
     * @return array|false Datos de la canalizacion o false si no existe
     */
    public function getCanalizacionById($id) {
        $stmt = $this->db->prepare("
            SELECT *
            FROM canalizaciones
            WHERE id_canalizacion = :id
        ");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Obtener todas las canalizaciones de un alumno especifico
     *
     * @param int $idAlumno ID del alumno
     * @return array Lista de canalizaciones del alumno
     */
    public function obtenerCanalizacionesPorAlumno($idAlumno) {
        $sql = "SELECT 
                    c.id_canalizacion,
                    c.fecha,
                    c.motivo,
                    c.estatus,
                    m.nombre_materia AS materia,
                    CONCAT(ua.nombre, ' ', ua.apellidos) AS alumno,
                    CONCAT(um.nombre, ' ', um.apellidos) AS maestro
                FROM canalizaciones c
                LEFT JOIN materia m ON c.id_materia = m.id_materia
                LEFT JOIN maestro ma ON c.id_maestro = ma.id_maestro
                LEFT JOIN usuarios um ON ma.id_usuario = um.id
                INNER JOIN alumno a ON c.id_alumno = a.id_alumno
                INNER JOIN usuarios ua ON a.id_usuario = ua.id
                WHERE c.id_alumno = ?
                ORDER BY c.fecha DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$idAlumno]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}
?>