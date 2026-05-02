<?php

/**
 * Class graficos_model
 * -----------------------------------------------------
 * Modelo encargado de gestionar las operaciones de base
 * de datos relacionadas con los datos que se grafican dentro del
 * sistema de tutorias.
 *
 * Incluye metodos para obtencion de canalizaciones, consulta de datos
 * del alumno, relacion con materias aprobadas y no aprobadas.
 */
class graficas_model
{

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
    public function __construct()
    {
        $this->db = new mysqli('localhost', 'root', '', 'bd_tutorias');
        if ($this->db->connect_error) {
            die("Error al conectar a la base de datos: " . $this->db->connect_error);
        }
    }


    /**
     * Obtiene las canalizaciones totales divididos por periodos
     * -----------------------------------------------------
     * 
     */

    public function datoscanalizaciones()
    {
        $sql = "SELECT COUNT(*) as total, id_periodo  FROM canalizaciones GROUP BY id_periodo";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $datos = [];
        foreach ($stmt->get_result() as $row) {
            //Pendiende cambiar el nombre de la etiqueta por el periodo
            $datos['Periodo ' . $row['id_periodo']] = $row['total'];
        }

        $resultados = [
            [
                'titulo' => 'Grafica general de canalizaciones',
                'etiquetas' => array_keys($datos),
                'valores' => array_values($datos)
            ]
        ];
        return $resultados;
    }

    public function getperiodos($id)
    {
        $sql = "SELECT semestres FROM periodo where id=?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    /**
     * Obtiene las canalizaciones del grupo seleccionado
     * -----------------------------------------------------
     * 
     */

    public function grupocanalizacion($grupo)
    {
        $sql = "SELECT u.nombre, COUNT(c.id_canalizacion) as total
            FROM alumno a
            INNER JOIN usuarios u ON a.id_usuario = u.id
            LEFT JOIN canalizaciones c ON a.id_alumno = c.id_alumno
            WHERE a.grupo = ?
            GROUP BY a.id_alumno, u.nombre
            ORDER BY u.nombre ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $grupo);
        $stmt->execute();
        $resultado = $stmt->get_result();


        $etiquetas = [];
        $valores = [];

        while ($row = $resultado->fetch_assoc()) {
        $etiquetas[] = $row['nombre'];
        $valores[] = $row['total']; 
        }

        return [[
            'titulo' => 'Canalizaciones del grupo ' . $grupo,
            'etiquetas' => $etiquetas,
            'valores' => $valores
        ]];
    }

    public function sedecanalizacion($sede)
    {
        $sql = "SELECT c.id_periodo, COUNT(c.id_canalizacion) as total
            FROM alumno a
            INNER JOIN canalizaciones c ON a.id_alumno = c.id_alumno
            INNER JOIN sedes s ON a.id_sede = s.id_sede
            WHERE s.nombre = ?
            GROUP BY c.id_periodo";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $sede);
        $stmt->execute();
        $resultado = $stmt->get_result();


        $etiquetas = [];
        $valores = [];

        while ($row = $resultado->fetch_assoc()) {
        $etiquetas[] = 'Periodo '.$row['id_periodo'];
        $valores[] = $row['total']; 
        }

        return [[
            'titulo' => 'Canalizaciones de la sede: ' . $sede,
            'etiquetas' => $etiquetas,
            'valores' => $valores
        ]];
    }

    public function semestrecanalizacion($semestre)
    {
        $sql = "SELECT c.id_periodo, COUNT(c.id_canalizacion) as total
            FROM alumno a
            INNER JOIN canalizaciones c ON a.id_alumno = c.id_alumno
            WHERE a.id_semestre = ?
            GROUP BY c.id_periodo";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $semestre);
        $stmt->execute();
        $resultado = $stmt->get_result();


        $etiquetas = [];
        $valores = [];

        while ($row = $resultado->fetch_assoc()) {
        $etiquetas[] = 'Periodo '.$row['id_periodo'];
        $valores[] = $row['total']; 
        }

        return [[
            'titulo' => 'Canalizaciones del semestre : ' . $semestre,
            'etiquetas' => $etiquetas,
            'valores' => $valores
        ]];
    }

    public function carreracanalizacion($carrera)
    {
        $sql = "SELECT c.id_periodo, COUNT(c.id_canalizacion) as total
            FROM alumno a
            INNER JOIN canalizaciones c ON a.id_alumno = c.id_alumno
            INNER JOIN carreras ca ON a.id_carrera = ca.id_carrera
            WHERE ca.nombre = ?
            GROUP BY c.id_periodo";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $carrera);
        $stmt->execute();
        $resultado = $stmt->get_result();


        $etiquetas = [];
        $valores = [];

        while ($row = $resultado->fetch_assoc()) {
        $etiquetas[] = 'Periodo '.$row['id_periodo'];
        $valores[] = $row['total']; 
        }

        return [[
            'titulo' => 'Canalizaciones de la carrera: ' . $carrera,
            'etiquetas' => $etiquetas,
            'valores' => $valores
        ]];
    }
    

    public function sedecanalizacion_todas(){
        $sql = "SELECT s.nombre, COUNT(c.id_canalizacion) as total
            FROM alumno a
            INNER JOIN sedes s ON a.id_sede = s.id_sede
            INNER JOIN canalizaciones c ON a.id_alumno = c.id_alumno
            GROUP BY a.id_sede, s.nombre";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $resultado = $stmt->get_result();


        $etiquetas = [];
        $valores = [];

        while ($row = $resultado->fetch_assoc()) {
        $etiquetas[] = $row['nombre'];
        $valores[] = $row['total']; 
        }

        return [[
            'titulo' => 'Canalizaciones de las sedes',
            'etiquetas' => $etiquetas,
            'valores' => $valores
        ]];
    }

    public function semestrecanalizacion_todas(){
        $sql = "SELECT s.numero, COUNT(c.id_canalizacion) as total
            FROM alumno a
            INNER JOIN semestres s ON a.id_semestre = s.id_semestre
            INNER JOIN canalizaciones c ON a.id_alumno = c.id_alumno
            GROUP BY a.id_semestre, s.numero";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $resultado = $stmt->get_result();


        $etiquetas = [];
        $valores = [];

        while ($row = $resultado->fetch_assoc()) {
        $etiquetas[] = 'Semestre '.$row['numero'];
        $valores[] = $row['total']; 
        }

        return [[
            'titulo' => 'Canalizaciones de los semestres',
            'etiquetas' => $etiquetas,
            'valores' => $valores
        ]];
    }

    public function carreracanalizacion_todas(){
        $sql = "SELECT ca.nombre, COUNT(c.id_canalizacion) as total
            FROM carreras ca
            LEFT JOIN alumno a ON ca.id_carrera = a.id_carrera
            LEFT JOIN canalizaciones c ON a.id_alumno = c.id_alumno
            GROUP BY ca.id_carrera, ca.nombre
            ORDER BY total DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $resultado = $stmt->get_result();


        $etiquetas = [];
        $valores = [];

        while ($row = $resultado->fetch_assoc()) {
        $etiquetas[] = $row['nombre'];
        $valores[] = $row['total']; 
        }

        return [[
            'titulo' => 'Canalizaciones de las carreras',
            'etiquetas' => $etiquetas,
            'valores' => $valores
        ]];
    }

    public function semestrecanalizacion_sede($semestre,$sede)
    {
        $sql = "SELECT ca.nombre, COUNT(c.id_canalizacion) as total
            FROM carreras ca
            LEFT JOIN alumno a ON ca.id_carrera = a.id_carrera AND a.id_semestre = ?
            LEFT JOIN sedes s ON a.id_sede = s.id_sede AND s.nombre = ?
            LEFT JOIN canalizaciones c ON a.id_alumno = c.id_alumno
            GROUP BY ca.id_carrera, ca.nombre
            ORDER BY total DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ss", $semestre ,$sede);
        $stmt->execute();
        $resultado = $stmt->get_result();


        $etiquetas = [];
        $valores = [];

        while ($row = $resultado->fetch_assoc()) {
        $etiquetas[] = $row['nombre'];
        $valores[] = $row['total']; 
        }

        return [[
            'titulo' => 'Canalizaciones del semestre ' . $semestre.' de '.$sede,
            'etiquetas' => $etiquetas,
            'valores' => $valores
        ]];
    }

    public function semestrecanalizacion_carrera($semestre,$carrera)
    {
        $sql = "SELECT s.nombre, COUNT(c.id_canalizacion) as total
            FROM sedes s
            LEFT JOIN alumno a ON s.id_sede = a.id_sede AND a.id_semestre = ?
            LEFT JOIN carreras ca ON a.id_carrera = ca.id_carrera AND ca.nombre = ?
            LEFT JOIN canalizaciones c ON a.id_alumno = c.id_alumno
            GROUP BY s.id_sede, s.nombre
            ORDER BY total DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ss", $semestre ,$carrera);
        $stmt->execute();
        $resultado = $stmt->get_result();


        $etiquetas = [];
        $valores = [];

        while ($row = $resultado->fetch_assoc()) {
        $etiquetas[] = $row['nombre'];
        $valores[] = $row['total']; 
        }

        return [[
            'titulo' => 'Canalizaciones del semestre ' . $semestre.' de '.$carrera,
            'etiquetas' => $etiquetas,
            'valores' => $valores
        ]];
    }

    public function carreracanalizacion_sede($carrera,$sede)
    {
        $sql = "SELECT s.numero AS nombre, COUNT(c.id_canalizacion) as total
            FROM semestres s
            LEFT JOIN alumno a ON a.id_semestre = s.id_semestre
            LEFT JOIN carreras ca ON a.id_carrera = ca.id_carrera AND ca.nombre = ?
            LEFT JOIN canalizaciones c ON a.id_alumno = c.id_alumno
            LEFT JOIN sedes se ON a.id_sede = se.id_sede AND se.nombre = ?
            GROUP BY s.id_semestre, s.numero
            ORDER BY total DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ss", $carrera, $sede);
        $stmt->execute();
        $resultado = $stmt->get_result();


        $etiquetas = [];
        $valores = [];

        while ($row = $resultado->fetch_assoc()) {
        $etiquetas[] = $row['nombre'];
        $valores[] = $row['total']; 
        }

        return [[
            'titulo' => 'Canalizaciones de la carrera ' . $carrera . ' en la sede ' . $sede,
            'etiquetas' => $etiquetas,
            'valores' => $valores
        ]];
    }

    public function app(){
        
    }

}
