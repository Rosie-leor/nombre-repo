<?php
include_once __DIR__ . '/../config/conexiondb.php';

/**
 * Clase Formulario_Model
 *
 * Gestiona la obtencion y almacenamiento de datos de formularios
 * y canalizaciones.
 */
class formulario_model {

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
    public function __construct() {
        $this->db = (new conectar())->conexion;
    }

    /**
     * Obtiene los datos de una canalizacion por su ID
     *
     * @param int $id ID de la canalizacion
     * @return array|null Arreglo asociativo con los datos de la canalizacion
     */
    public function getCanalizacionById($id) {

        $sql = "SELECT 
                    c.id_canalizacion,
                    c.fecha,
                    c.motivo,
                    c.estatus,
                    a.id_alumno,
                    u.nombre,
                    u.apellidos,
                    CONCAT(u.nombre, ' ', u.apellidos) AS alumno,
                    a.matricula,
                    a.id_carrera,
                    a.id_semestre
                FROM canalizaciones c
                INNER JOIN alumno a ON a.id_alumno = c.id_alumno
                INNER JOIN usuarios u ON a.id_usuario = u.id
                WHERE c.id_canalizacion = ?
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene todas las preguntas de un formulario junto con las respuestas existentes
     *
     * @param int $id_canalizacion ID de la canalizacion
     * @return array Arreglo de preguntas con sus respuestas
     */
    public function getPreguntasConRespuestas($id_canalizacion) {

        $sql = "SELECT
                    p.id,
                    p.seccion,
                    p.pregunta_key,
                    p.pregunta_text,
                    p.tipo,
                    p.opciones,
                    p.orden,
                    r.respuesta
                FROM formulario_pregunta p
                LEFT JOIN respuestas_formulario r
                    ON r.pregunta_key = p.pregunta_key
                   AND r.seccion = p.seccion
                   AND r.id_canalizacion = ?
                ORDER BY p.seccion, p.orden";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_canalizacion]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Guarda o actualiza las respuestas de un formulario (UPSERT)
     *
     * @param int $id ID de la canalizacion
     * @param string $seccion Seccion del formulario
     * @param array $datos Arreglo de respuestas donde la clave es pregunta_key
     * @param int $usuario_id ID del usuario que responde
     * @param string $rol Rol del usuario que responde
     * @return void
     */
    public function guardarRespuestas($id, $seccion, $datos, $usuario_id, $rol) {
        $sql = "INSERT INTO respuestas_formulario
                (id_canalizacion, seccion, pregunta_key, pregunta_text, respuesta, usuario_id, rol)
                VALUES (?, ?, ?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                    respuesta = VALUES(respuesta),
                    actualizado_en = CURRENT_TIMESTAMP";

        $stmt = $this->db->prepare($sql);

        foreach ($datos as $key => $valor) {
            $stmt->execute([
                $id,
                $seccion,
                $key,
                ucfirst(str_replace('_', ' ', $key)),
                $valor,
                $usuario_id,
                $rol
            ]);
        }
    }

    /**
     * Actualiza el estatus de una canalizacion
     *
     * @param int $id ID de la canalizacion
     * @param string $estatus Nuevo estatus
     * @return void
     */
    public function actualizarEstatusCanalizacion($id, $estatus) {
        $sql = "UPDATE canalizaciones SET estatus = ? WHERE id_canalizacion = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$estatus, $id]);
    }

    /**
     * Obtiene todas las respuestas de una canalizacion
     *
     * @param int $id ID de la canalizacion
     * @return array Arreglo multidimensional de respuestas organizadas por seccion y pregunta_key
     */
    public function getRespuestasByCanalizacion($id) {

        $sql = "SELECT seccion, pregunta_key, respuesta
                FROM respuestas_formulario
                WHERE id_canalizacion = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        $respuestas = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $respuestas[$row['seccion']][$row['pregunta_key']] = $row['respuesta'];
        }

        return $respuestas;
    }
}
?>