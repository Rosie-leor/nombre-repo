<?php 
/**
 * Controlador del modulo maestro
 *
 * Gestiona las funcionalidades principales del rol maestro
 * dentro del  Sistema_tutorias academicas. Permite visualizar
 * alumnos asignados, registrar canalizaciones y administrar
 * las canalizaciones existentes.
 *
 * @package Controllers
 */

// Incluye el archivo que maneja la sesion del usuario
include_once __DIR__ . '/../mod/sesion.php';

/**
 * Clase maestro_controller
 *
 * Controlador encargado de manejar las acciones
 * relacionadas con el rol maestro dentro del sistema.
 */
class maestro_controller {

    /**
     * Modelo del maestro
     *
     * Contiene los metodos de acceso a datos relacionados
     * con alumnos, materias y canalizaciones.
     *
     * @var maestro_model
     */
    private $modelMaestro;

    /**
     * Constructor del controlador
     *
     * Inicializa el modelo maestro para poder utilizar
     * sus metodos dentro del controlador.
     */
    public function __construct() {

        // Se incluye el modelo del maestro
        include_once __DIR__ . '/../models/maestro-model.php';

        // Se crea una instancia del modelo para usar sus metodos
        $this->modelMaestro = new maestro_model();
    }

    /**
     * Muestra el dashboard principal del maestro
     *
     * Carga la vista inicial del modulo maestro
     * dentro del layout general correspondiente.
     *
     * @return void
     */
    public function index() {

        // Vista que se mostrara en el contenido principal
        $section_view = __DIR__ . '/../views/maestro/dashboard-inicio.php';

        // Se carga el layout general del maestro
        include __DIR__ . '/../views/maestro/layout-maestro.php';
    }

    /**
     * Muestra la lista de alumnos asignados al maestro
     *
     * Permite aplicar filtros por semestre, sede y carrera
     * para consultar los alumnos asignados al docente.
     *
     * @return void
     */
    public function mis_alumnos() {

        // Se guardan los filtros que llegan por la URL (si existen)
        $filtros = [
            'semestre' => $_GET['semestre'] ?? null,
            'sede'     => $_GET['sede'] ?? null,
            'carrera'  => $_GET['carrera'] ?? null
        ];

        // Se obtienen los alumnos del maestro segun los filtros
        $alumnos = $this->modelMaestro->getMisAlumnos($_SESSION['maestro_id'], $filtros);

        // Vista que mostrara la lista de alumnos
        $section_view = __DIR__ . '/../views/maestro/mis-alumnos.php';

        // Se carga el layout general del maestro
        include __DIR__ . '/../views/maestro/layout-maestro.php';
    }

    /**
     * Muestra todas las canalizaciones del maestro
     *
     * Recupera las canalizaciones registradas por
     * el maestro autenticado dentro del sistema.
     *
     * @return void
     */
    public function canalizaciones() {

        // Se obtienen las canalizaciones asociadas al maestro
        $canalizaciones = $this->modelMaestro->getCanalizacionesByMaestro($_SESSION['maestro_id']);

        // Vista que mostrara las canalizaciones
        $section_view = __DIR__ . '/../views/maestro/canalizaciones.php';

        // Se carga el layout general del maestro
        include __DIR__ . '/../views/maestro/layout-maestro.php';
    }

    /**
     * Muestra el formulario para registrar una nueva canalizacion
     *
     * Obtiene los alumnos asignados al maestro y las materias
     * que imparte para generar el formulario de registro.
     *
     * @return void
     */
    public function canalizacion_nueva() {

        // Se obtienen los alumnos del maestro
        $alumnos  = $this->modelMaestro->getMisAlumnos($_SESSION['maestro_id']);

        // Se obtienen las materias que imparte el maestro
        $materias = $this->modelMaestro->getMateriasByMaestro($_SESSION['maestro_id']);

        // Vista que contiene el formulario de nueva canalizacion
        $section_view = __DIR__ . '/../views/maestro/canalizacion-nueva.php';

        // Se carga el layout general del maestro
        include __DIR__ . '/../views/maestro/layout-maestro.php';
    }

    /**
     * Guarda una nueva canalizacion
     *
     * Recibe los datos enviados desde el formulario
     * y registra la canalizacion en la base de datos.
     * Posteriormente genera una notificacion para el alumno.
     *
     * @return void
     */
    public function guardar_canalizacion() {

        // Verifica que la peticion sea de tipo POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        // Se reciben los datos enviados desde el formulario
        $id_alumno  = $_POST['alumno'];
        $id_materia = $_POST['materia'];

        // Guardar canalizacion en la base de datos
        $id_canalizacion = $this->modelMaestro->insertarCanalizacion([
            'id_maestro' => $_SESSION['maestro_id'],
            'id_alumno'  => $id_alumno,
            'id_materia' => $id_materia,
            'motivo'     => $_POST['motivo'],
            'estatus'    => 'Pendiente'
        ]);

        /**
         * Crear notificacion para el alumno
         * indicando que existe una nueva canalizacion
         */
        include_once __DIR__ . '/../models/alumno-model.php';
        $alumnoModel = new alumno_model();

        // Se marca la canalizacion como no leida para el alumno
        $alumnoModel->crearNotificacion($id_canalizacion);

        // Redirigir a la vista de canalizaciones
        header("Location: index.php?m=maestro&a=canalizaciones");
        exit;
    }

    /**
     * Elimina una canalizacion registrada
     *
     * Recibe el identificador de la canalizacion
     * y realiza la eliminacion mediante el modelo.
     * La respuesta se devuelve en formato JSON.
     *
     * @return void
     */
    public function eliminar_canalizacion() {

        // Se indica que la respuesta sera en formato JSON
        header('Content-Type: application/json');

        // Verifica que la peticion sea POST y que exista un ID
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {

            // Se intenta eliminar la canalizacion usando el modelo
            $resultado = $this->modelMaestro->eliminarCanalizacion($_POST['id']);

            // Se devuelve el resultado en formato JSON
            echo json_encode(['success' => (bool)$resultado]);
        } else {

            // Si falla, se devuelve un resultado falso
            echo json_encode(['success' => false]);
        }
        exit;
    }
}
?>