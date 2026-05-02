<?php
include_once 'config/conexiondb.php';

/**
 * Class maestro_model
 * -----------------------------------------------------
 * Modelo encargado de gestionar las operaciones de base
 * de datos relacionadas con los maestros dentro del
 * sistema de tutorias.
 *
 * Incluye metodos para autenticacion, consulta de alumnos,
 * materias, canalizaciones y operaciones CRUD asociadas.
 */
class maestro_model {
    private $db;

    /**
     * Constructor de la clase
     * -----------------------------------------------------
     * Inicializa la conexion a la base de datos utilizando
     * la clase conectar y configura el manejo de errores
     * de PDO para lanzar excepciones.
     */
    public function __construct() {
        $this->db = (new conectar())->conexion;
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    /**
     * Obtener usuario por nombre de usuario
     * -----------------------------------------------------
     * Busca un usuario del tipo maestro dentro del sistema
     * utilizando su nombre de usuario. Devuelve informacion
     * relacionada con el maestro y su identificador.
     *
     * @param string $username Nombre de usuario
     * @return array|false Datos del usuario si existe, false en caso contrario
     */
    public function getUsuarioByUsername($username) {
        $sql = "SELECT 
                    u.id AS id_usuario,
                    u.usuario,
                    u.password,
                    u.tipo,
                    u.primera_vez,
                    m.id_maestro,
                    u.nombre,
                    u.apellidos,
                    m.id_tutor
                FROM usuarios u 
                INNER JOIN maestro m ON u.id = m.id_usuario
                WHERE u.usuario = ? AND u.tipo = 'maestro'
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Obtener alumnos asignados al maestro
     * -----------------------------------------------------
     * Recupera la lista de alumnos asociados a las materias
     * impartidas por el maestro. Permite aplicar filtros
     * opcionales por semestre, sede y carrera.
     *
     * @param int $maestro_id Identificador del maestro
     * @param array $filtros Filtros opcionales de busqueda
     * @return array Lista de alumnos encontrados
     */
    public function getMisAlumnos($maestro_id, $filtros = []) {
    $sql = "SELECT 
                a.id_alumno,
                CONCAT(u.nombre, ' ', u.apellidos) AS nombre_completo,
                a.matricula,
                c.nombre AS carrera,
                s.numero AS semestre,
                se.nombre AS sede,
                GROUP_CONCAT(DISTINCT m.nombre_materia SEPARATOR ', ') AS materias_nombres
            FROM maestro ma
            INNER JOIN maestro_materia mm ON mm.id_maestro = ma.id_maestro
            INNER JOIN materia m ON m.id_materia = mm.id_materia
            INNER JOIN alumno_materia am ON am.id_materia = m.id_materia
            INNER JOIN alumno a ON a.id_alumno = am.id_alumno
            INNER JOIN usuarios u ON u.id = a.id_usuario
            INNER JOIN carreras c ON a.id_carrera = c.id_carrera
            INNER JOIN semestres s ON a.id_semestre = s.id_semestre
            INNER JOIN sedes se ON a.id_sede = se.id_sede
            WHERE ma.id_maestro = ?";

    $params = [$maestro_id];

    if (!empty($filtros['semestre'])) {
        $sql .= " AND s.numero = ?";
        $params[] = $filtros['semestre'];
    }

    if (!empty($filtros['sede'])) {
        $sql .= " AND se.nombre = ?";
        $params[] = $filtros['sede'];
    }

    if (!empty($filtros['carrera'])) {
        $sql .= " AND c.nombre = ?";
        $params[] = $filtros['carrera'];
    }

    $sql .= " GROUP BY a.id_alumno
              ORDER BY u.apellidos, u.nombre";

    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    /**
     * Obtener informacion del maestro
     * -----------------------------------------------------
     * Recupera la informacion principal de un maestro,
     * incluyendo su nombre completo, usuario y si
     * cuenta con rol de tutor dentro del sistema.
     *
     * @param int $maestro_id Identificador del maestro
     * @return array|false Informacion del maestro o false
     */
    public function getMaestroInfo($maestro_id) {
        $sql = "SELECT m.id_maestro, CONCAT(u.nombre, ' ', u.apellidos) AS nombre_completo, u.usuario, m.id_tutor
                FROM maestro m
                INNER JOIN usuarios u ON m.id_usuario = u.id
                WHERE m.id_maestro = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$maestro_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Obtener materias asignadas al maestro
     * -----------------------------------------------------
     * Devuelve la lista de materias que imparte un maestro
     * dentro del sistema.
     *
     * @param int $maestro_id Identificador del maestro
     * @return array Lista de materias
     */
    public function getMateriasByMaestro($maestro_id) {
        $sql = "SELECT m.id_materia, m.nombre_materia
                FROM materia m
                INNER JOIN maestro_materia mm ON m.id_materia = mm.id_materia
                WHERE mm.id_maestro = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$maestro_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtener canalizaciones registradas por el maestro
     * -----------------------------------------------------
     * Recupera todas las canalizaciones realizadas por
     * un maestro especifico, incluyendo datos del alumno,
     * materia y estado de la canalizacion.
     *
     * @param int $id_maestro Identificador del maestro
     * @return array Lista de canalizaciones
     */
    public function getCanalizacionesByMaestro($id_maestro) {
        $sql = "SELECT 
                    c.id_canalizacion,
                    CONCAT(u.nombre, ' ', u.apellidos) AS alumno,
                    m.nombre_materia AS materia,
                    c.fecha,
                    c.motivo,
                    c.estatus,
                    c.documento
                FROM canalizaciones c
                INNER JOIN alumno a ON a.id_alumno = c.id_alumno
                INNER JOIN usuarios u ON u.id = a.id_usuario
                INNER JOIN materia m ON m.id_materia = c.id_materia
                WHERE c.id_maestro = ?
                ORDER BY c.fecha DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_maestro]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Insertar una nueva canalizacion
     * -----------------------------------------------------
     * Registra una nueva canalizacion realizada por un
     * maestro hacia un alumno dentro del sistema.
     *
     * @param array $data Datos de la canalizacion
     * @return bool Resultado de la ejecucion de la consulta
     */
    public function insertarCanalizacion($data) {
        $sql = "INSERT INTO canalizaciones 
                (id_maestro, id_alumno, id_materia, motivo, estatus, fecha)
                VALUES (?, ?, ?, ?, ?, NOW())";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['id_maestro'],
            $data['id_alumno'],
            $data['id_materia'],
            $data['motivo'],
            $data['estatus']
        ]);
    }

    /**
     * Eliminar canalizacion
     * -----------------------------------------------------
     * Elimina una canalizacion registrada en el sistema
     * utilizando su identificador unico.
     *
     * @param int $id Identificador de la canalizacion
     * @return bool Resultado de la ejecucion
     */
    public function eliminarCanalizacion($id) {
        $sql = "DELETE FROM canalizaciones WHERE id_canalizacion = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    /**
     * Obtener nombre de materia
     * -----------------------------------------------------
     * Recupera el nombre de una materia especifica
     * utilizando su identificador.
     *
     * @param int $id_materia Identificador de la materia
     * @return string|false Nombre de la materia
     */
    public function getNombreMateria($id_materia) {
        $sql = "SELECT nombre_materia FROM materia WHERE id_materia = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_materia]);
        return $stmt->fetchColumn();
    }

    /**
     * Obtener nombre del maestro
     * -----------------------------------------------------
     * Recupera el nombre completo de un maestro
     * utilizando su identificador dentro del sistema.
     *
     * @param int $id_maestro Identificador del maestro
     * @return string|false Nombre completo del maestro
     */
    public function getNombreMaestro($id_maestro) {
        $sql = "SELECT CONCAT(u.nombre, ' ', u.apellidos) 
                FROM maestro m
                INNER JOIN usuarios u ON m.id_usuario = u.id
                WHERE m.id_maestro = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_maestro]);
        return $stmt->fetchColumn();
    }

}
?>