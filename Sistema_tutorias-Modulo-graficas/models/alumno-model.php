<?php
// Incluye la conexion a la base de datos
include_once 'config/conexiondb.php';

/**
 * Modelo Alumno
 *
 * Gestiona todas las operaciones relacionadas con los alumnos,
 * sus formularios, canalizaciones y notificaciones.
 */
class alumno_model
{

    /**
     * Conexion a la base de datos
     *
     * @var PDO
     */
    private $db;

    /**
     * Constructor
     *
     * Inicializa la conexion a la base de datos.
     */
    public function __construct()
    {
        $this->db = (new conectar())->conexion;
    }

    /**
     * Obtiene el id de respuesta de un formulario para un usuario
     *
     * @param int $idFormulario
     * @param int $idUsuario
     * @return int|null
     */
    public function obtenerIdRespuesta($idFormulario, $idUsuario)
    {
        $sql = "SELECT id_respuesta FROM respuestas_formulario_alumno WHERE id_formulario = ? AND id_usuario = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$idFormulario, $idUsuario]);
        return $stmt->fetchColumn();
    }

    // USUARIO Y DATOS BASICOS

    /**
     * Obtiene los datos de un usuario por su nombre de usuario
     *
     * @param string $username
     * @return array|null
     */
    public function getUsuarioByUsername($username)
    {
        $sql = "SELECT u.id, u.usuario, u.password, u.tipo, u.primera_vez, u.nombre, u.apellidos, a.id_alumno, a.matricula, a.id_carrera, a.id_semestre, a.id_sede, a.id_tutor 
                FROM usuarios u 
                INNER JOIN alumno a ON u.id = a.id_usuario 
                WHERE u.usuario = :username AND u.tipo = 'alumno' LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':username', $username);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene los datos basicos de un alumno por su id_alumno
     *
     * @param int $id_alumno
     * @return array|null
     */
    public function getAlumnoPorIdAlumno($id_alumno)
    {
        $sql = "SELECT a.id_alumno, u.id AS id_usuario, u.nombre, u.apellidos 
                FROM alumno a 
                INNER JOIN usuarios u ON a.id_usuario = u.id 
                WHERE a.id_alumno = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id_alumno, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene los datos academicos de un alumno
     *
     * @param int $id_usuario
     * @return array|null
     */
    public function getDatosAcademicos($id_usuario)
    {
        $sql = "SELECT u.nombre, u.apellidos, u.correo, a.matricula, c.nombre AS carrera, s.numero AS semestre, se.nombre AS sede
                FROM alumno a 
                INNER JOIN usuarios u ON a.id_usuario = u.id 
                INNER JOIN carreras c ON a.id_carrera = c.id_carrera 
                INNER JOIN semestres s ON a.id_semestre = s.id_semestre 
                INNER JOIN sedes se ON a.id_sede = se.id_sede 
                WHERE a.id_usuario = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id_usuario, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // FORMULARIOS Y DATOS PERSONALES

    /**
     * Guarda o actualiza un campo de respuesta de formulario
     *
     * @param int $idRespuesta
     * @param string $campo
     * @param string $valor
     * @return bool
     */
    public function guardarCampo($idRespuesta, $campo, $valor)
    {
        $sql = "SELECT id FROM respuestas_campos WHERE id_respuesta = ? AND campo = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$idRespuesta, $campo]);

        if ($stmt->fetch()) {
            $sql = "UPDATE respuestas_campos SET valor = ? WHERE id_respuesta = ? AND campo = ?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$valor, $idRespuesta, $campo]);
        }

        $sql = "INSERT INTO respuestas_campos (id_respuesta, campo, valor) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$idRespuesta, $campo, $valor]);
    }

    /**
     * Obtiene la respuesta de un formulario para un usuario
     *
     * @param int $idFormulario
     * @param int $idUsuario
     * @return array
     */

    /**
     * Obtiene todas las respuestas de un formulario usando id_respuesta
     *
     * @param int $idFormulario
     * @param int $idUsuario
     * @return array
     */
    public function obtenerRespuestasFormulario($idFormulario, $idUsuario)
    {
        $stmt = $this->db->prepare("SELECT id_respuesta FROM respuestas_formulario_alumno WHERE id_formulario = ? AND id_usuario = ? LIMIT 1");
        $stmt->execute([$idFormulario, $idUsuario]);
        $respuesta = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$respuesta) {
            return [];
        }

        $idRespuesta = $respuesta['id_respuesta'];
        $stmt = $this->db->prepare("SELECT campo, valor FROM respuestas_campos WHERE id_respuesta = ?");
        $stmt->execute([$idRespuesta]);
        $datos = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $datos[$row['campo']] = $row['valor'];
        }

        return $datos;
    }


    /**
     * Obtiene todos los formularios asociados a un usuario
     *
     * @param int $id_usuario
     * @return array
     */
    public function obtenerFormularios($id_usuario)
    {
        $sql = "SELECT * FROM datos_personales WHERE id_usuario = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_usuario]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene los formularios de un alumno
     *
     * @param int $id_alumno
     * @return array
     */
    public function getFormularios($id_alumno)
    {
        $sql = "SELECT dp.id_dato, dp.nombre, dp.ruta, dp.fecha_subida 
                FROM datos_personales dp 
                INNER JOIN alumno a ON dp.id_usuario = a.id_usuario 
                WHERE a.id_alumno = :id_alumno 
                ORDER BY dp.fecha_subida DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id_alumno', $id_alumno, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // CANALIZACIONES

    /**
     * Obtiene la lista de alumnos asignados a un tutor
     *
     * @param int $idTutor
     * @param string $semestre
     * @param string $carrera
     * @param string $sede
     * @return array
     */
    public function obtenerExpedientesPorTutor($idTutor, $semestre = '', $carrera = '', $sede = '')
    {
        $sql = "SELECT a.id_alumno, CONCAT(u.nombre,' ',u.apellidos) AS nombre_completo, car.nombre AS carrera, sem.numero AS semestre, se.nombre AS sede 
                FROM alumno a 
                INNER JOIN usuarios u ON u.id = a.id_usuario 
                INNER JOIN carreras car ON car.id_carrera = a.id_carrera 
                INNER JOIN semestres sem ON sem.id_semestre = a.id_semestre 
                INNER JOIN sedes se ON se.id_sede = a.id_sede 
                WHERE a.id_tutor = ?";
        $params = [$idTutor];

        if ($semestre !== '') {
            $sql .= " AND sem.numero = ?";
            $params[] = $semestre;
        }
        if ($carrera !== '') {
            $sql .= " AND car.nombre = ?";
            $params[] = $carrera;
        }
        if ($sede !== '') {
            $sql .= " AND se.nombre = ?";
            $params[] = $sede;
        }

        $sql .= " ORDER BY u.apellidos, u.nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene los datos del tutor asignado a un alumno
     *
     * @param int $id_usuario
     * @return array|null
     */
    public function getTutorByAlumno($id_usuario)
    {
        $sql = "SELECT ua.nombre AS nombre_alumno, ua.apellidos AS apellidos_alumno, ut.nombre AS nombre_tutor, ut.apellidos AS apellidos_tutor, ut.correo AS correo_tutor 
                FROM alumno a 
                INNER JOIN usuarios ua ON a.id_usuario = ua.id 
                LEFT JOIN tutor t ON a.id_tutor = t.id_tutor 
                LEFT JOIN usuarios ut ON t.id_usuario = ut.id 
                WHERE a.id_usuario = :id_usuario LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getCanalizaciones($id_usuario)
    {
        $sql = "SELECT c.fecha, m.nombre_materia AS materia, c.motivo, c.estatus, u.nombre AS nombre_maestro, u.apellidos AS apellidos_maestro 
                FROM canalizaciones c 
                INNER JOIN alumno a ON c.id_alumno = a.id_alumno 
                INNER JOIN materia m ON c.id_materia = m.id_materia 
                LEFT JOIN maestro ma ON c.id_maestro = ma.id_maestro 
                LEFT JOIN usuarios u ON ma.id_usuario = u.id 
                WHERE a.id_usuario = :id 
                ORDER BY c.fecha DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id_usuario, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerCanalizacionesPorTutor(int $idTutor): array
    {
        $sql = "SELECT c.id_canalizacion, c.id_alumno, c.id_materia, c.id_maestro, c.fecha, c.motivo, c.estatus, c.documento, CONCAT(u.nombre, ' ', u.apellidos) AS alumno, a.matricula, m.nombre_materia, CONCAT(um.nombre, ' ', um.apellidos) AS maestro 
                FROM canalizaciones c 
                INNER JOIN alumno a ON c.id_alumno = a.id_alumno 
                INNER JOIN usuarios u ON a.id_usuario = u.id 
                LEFT JOIN materia m ON c.id_materia = m.id_materia 
                LEFT JOIN maestro ma ON c.id_maestro = ma.id_maestro 
                LEFT JOIN usuarios um ON ma.id_usuario = um.id 
                WHERE a.id_tutor = :idTutor 
                ORDER BY c.fecha DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':idTutor' => $idTutor]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerCanalizacionPorId(int $id)
    {
        $sql = "SELECT c.*, CONCAT(u.nombre, ' ', u.apellidos) AS alumno, a.matricula, m.nombre_materia, CONCAT(um.nombre, ' ', um.apellidos) AS maestro 
                FROM canalizaciones c 
                INNER JOIN alumno a ON c.id_alumno = a.id_alumno 
                INNER JOIN usuarios u ON a.id_usuario = u.id 
                LEFT JOIN materia m ON c.id_materia = m.id_materia 
                LEFT JOIN maestro ma ON c.id_maestro = ma.id_maestro 
                LEFT JOIN usuarios um ON ma.id_usuario = um.id 
                WHERE c.id_canalizacion = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizarEstatusCanalizacion(int $idCan, string $estatus)
    {
        $sql = "UPDATE canalizaciones SET estatus = :estatus WHERE id_canalizacion = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':estatus' => $estatus, ':id' => $idCan]);
    }

    public function getUsuarioIdPorAlumno(int $id_alumno)
    {
        $sql = "SELECT id_usuario FROM alumno WHERE id_alumno = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id_alumno, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn();
    }

    public function getNotificaciones($id_alumno)
    {
        $sql = "SELECT c.id_canalizacion, COALESCE(c.leido, 0) AS leido, m.nombre AS nombre_maestro, m.apellidos AS apellidos_maestro, mat.nombre_materia AS materia 
                FROM canalizaciones c 
                INNER JOIN maestro m ON c.id_maestro = m.id_maestro 
                INNER JOIN materia mat ON c.id_materia = mat.id_materia 
                WHERE c.id_alumno = ? ORDER BY c.id_canalizacion DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_alumno]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function marcarCanalizacionesLeidas($id_alumno)
    {
        $sql = "UPDATE canalizaciones SET leido = 1 WHERE id_alumno = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id_alumno]);
    }

    public function crearNotificacion($id_canalizacion)
    {
        $sql = "UPDATE canalizaciones SET leido = 0 WHERE id_canalizacion = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id_canalizacion]);
    }

    public function marcarFormularioCompletado($idRespuesta)
    {
        $sql = "UPDATE respuestas_formulario_alumno SET completado = 1 WHERE id_respuesta = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$idRespuesta]);
    }

    public function crearRespuesta($idFormulario, $idUsuario)
    {
        $sql = "SELECT id_respuesta FROM respuestas_formulario_alumno WHERE id_formulario = ? AND id_usuario = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$idFormulario, $idUsuario]);
        $id = $stmt->fetchColumn();
        if ($id) {
            return $id;
        }

        $sql = "INSERT INTO respuestas_formulario_alumno (id_formulario, id_usuario) VALUES (?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$idFormulario, $idUsuario]);
        return $this->db->lastInsertId();
    }

    public function getFormulariosRespondidosAlumno($id_alumno)
    {
        $sql = "SELECT id_usuario FROM alumno WHERE id_alumno = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_alumno]);
        $idUsuario = $stmt->fetchColumn();
        if (!$idUsuario) {
            return [];
        }

        $sql = "SELECT rf.id_formulario, rf.fecha, rf.completado, 
                CASE WHEN rf.id_formulario = 1 THEN 'Formulario de Identificacion' 
                     WHEN rf.id_formulario = 2 THEN 'Formulario Familiar' 
                END AS nombre_formulario 
                FROM respuestas_formulario_alumno rf 
                WHERE rf.id_usuario = ? 
                ORDER BY rf.fecha DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$idUsuario]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function tieneFormularioRespondido($idFormulario, $idUsuario)
    {
        $sql = "SELECT COUNT(*) FROM respuestas_formulario_alumno WHERE id_formulario = ? AND id_usuario = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$idFormulario, $idUsuario]);
        return $stmt->fetchColumn() > 0;
    }

    public function obtenerCanalizacionesPorAlumno($id_alumno)
    {
        $sql = "SELECT 
                c.id_canalizacion AS id,
                u.nombre AS alumno_nombre,
                u.apellidos AS alumno_apellidos,
                m.nombre_materia AS materia,
                CONCAT(mu.nombre, ' ', mu.apellidos) AS maestro_nombre,
                c.fecha,
                c.estatus
            FROM canalizaciones c
            INNER JOIN alumno a ON c.id_alumno = a.id_alumno
            INNER JOIN usuarios u ON a.id_usuario = u.id
            INNER JOIN materia m ON c.id_materia = m.id_materia
            INNER JOIN maestro ma ON c.id_maestro = ma.id_maestro
            INNER JOIN usuarios mu ON ma.id_usuario = mu.id
            WHERE c.id_alumno = :id_alumno
            ORDER BY c.fecha DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id_alumno', $id_alumno, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Elimina un documento asociado al alumno
     */
    // public function eliminarDocumentos($id) {

        
    // }
}
