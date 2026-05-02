<?php
/**
 * Controlador del modulo tutor
 *
 * Gestiona las funcionalidades del rol tutor dentro del sistema
 * de Sistema_tutorias academicas. Permite consultar expedientes de alumnos,
 * visualizar canalizaciones y revisar formularios respondidos
 * por los estudiantes.
 *
 * @package Controllers
 */

// se incluye el archivo de sesion para validar accesos
include_once __DIR__ . '/../mod/sesion.php';

// se incluye el modelo de usuarios
include_once 'models/usuarios-model.php';

// se incluye el modelo de alumno
include_once __DIR__ . '/../models/alumno-model.php';

/**
 * Clase tutor_controller
 *
 * Controlador encargado de manejar las acciones
 * relacionadas con el rol tutor dentro del sistema.
 */
class tutor_controller {

    /**
     * Modelo del alumno
     *
     * Contiene los metodos para acceder a la informacion
     * de alumnos, formularios y canalizaciones.
     *
     * @var alumno_model
     */
    private $modeloAlumno;

    /**
     * Constructor del controlador
     *
     * Inicializa el modelo de alumno para permitir
     * el acceso a los datos desde el controlador.
     */
    public function __construct() {

        // se instancia el modelo de alumno
        $this->modeloAlumno = new alumno_model();
    }

    /**
     * Dashboard principal del tutor
     *
     * Muestra la vista principal del tutor dentro
     * del sistema de Sistema_tutorias.
     *
     * @return void
     */
    public function index() {

        // se valida que exista una sesion activa de tutor
        $this->validarSesionTutor();

        // se define la vista que se cargara dentro del layout
        $section_view = __DIR__ . '/../views/tutor/dashboard-tutor.php';
        include_once __DIR__ . '/../views/tutor/layout-tutor-view.php';
    }

    /**
     * Listado de expedientes de alumnos asignados al tutor
     *
     * Permite filtrar los expedientes por semestre,
     * carrera y sede academica.
     *
     * @return void
     */
    public function expedienteAlumnado() {

    $this->validarSesionTutor();
    $id_tutor = $_SESSION['tutor_id'];

    $semestre = $_GET['semestre'] ?? '';
    $carrera  = $_GET['carrera'] ?? '';
    $sede     = $_GET['sede'] ?? '';

    $lista = $this->modeloAlumno->obtenerExpedientesPorTutor(
        $id_tutor,
        $semestre,
        $carrera,
        $sede
    );

    $section_view = __DIR__ . '/../views/tutor/expediente-alumno-view.php';
    include_once __DIR__ . '/../views/tutor/layout-tutor-view.php';
}

    /**
     * Listado general de canalizaciones del tutor
     *
     * Recupera todas las canalizaciones asociadas
     * al tutor autenticado en el sistema.
     *
     * @return void
     */
    public function canalizaciones() {

        // se valida la sesion del tutor
        $this->validarSesionTutor();
        $idTutor = $_SESSION['tutor_id'];

        // se obtienen todas las canalizaciones asociadas al tutor
        $lista = $this->modeloAlumno->obtenerCanalizacionesPorTutor($idTutor);

        // se define la vista correspondiente
        $section_view = __DIR__ . '/../views/tutor/canalizaciones-view.php';
        include_once __DIR__ . '/../views/tutor/layout-tutor-view.php';
    }

    /**
     * Listado de canalizaciones de un alumno especifico
     *
     * Permite visualizar todas las canalizaciones
     * asociadas a un alumno determinado.
     *
     * @return void
     */
    public function canalizacionesAlumno() {

        // se valida la sesion del tutor
        $this->validarSesionTutor();

        // se verifica que venga el id del alumno por GET
        if (!isset($_GET['id'])) {
            header('Location: index.php?m=tutor&a=canalizaciones');
            exit;
        }

        $idAlumno = (int) $_GET['id'];

        // se obtienen las canalizaciones del alumno desde el modelo
        $canalizaciones = $this->modeloAlumno->obtenerCanalizacionesPorAlumno($idAlumno);

        // se obtienen los datos del alumno
        $alumno = $this->modeloAlumno->getAlumnoPorIdAlumno($idAlumno);

        // se define la vista correspondiente
        $section_view = __DIR__ . '/../views/tutor/canalizaciones-alumno-view.php';
        include_once __DIR__ . '/../views/tutor/layout-tutor-view.php';
    }

    /**
     * Ver detalle de una canalizacion especifica
     *
     * Permite consultar la informacion completa
     * de una canalizacion registrada en el sistema.
     *
     * @return void
     */
    public function verCanalizacion() {

        // se valida la sesion del tutor
        $this->validarSesionTutor();

        // se obtiene el id de la canalizacion desde GET
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        if ($id <= 0) die("ID invalido");

        // se obtiene la canalización desde el modelo
        $can = $this->modeloAlumno->obtenerCanalizacionPorId($id);
        if (!$can) die("Canalizacion no encontrada");

        // se define la vista a mostrar
        $section_view = __DIR__ . '/../views/tutor/ver-canalizacion-view.php';
        include_once __DIR__ . '/../views/tutor/layout-tutor-view.php';
    }

    /**
     * Ver formulario respondido por el alumno
     *
     * Muestra el formulario en modo solo lectura
     * para que el tutor pueda revisar las respuestas.
     *
     * @return void
     */
   public function ver_formulario() {

    $this->validarSesionTutor();

    $idFormulario = $_GET['id_formulario'] ?? null;
    $idAlumno     = $_GET['id_alumno'] ?? null;

    if (!$idFormulario || !$idAlumno) {
        die("Datos incompletos");
    }

    // Obtener id_usuario real del alumno
    $idUsuarioAlumno = $this->modeloAlumno
        ->getUsuarioIdPorAlumno($idAlumno);

    if (!$idUsuarioAlumno) {
        die("No se encontro el usuario del alumno.");
    }

    // Obtener respuestas del formulario
    $respuesta = $this->modeloAlumno
        ->obtenerRespuestasFormulario($idFormulario, $idUsuarioAlumno);

    if (empty($respuesta)) {
        die("Este alumno no ha respondido el formulario.");
    }

    // Modo solo lectura para tutor
    $soloLectura = true;

    $datos = $respuesta;

    // Cargar vista segun tipo de formulario
    if ($idFormulario == 1) {

        $section_view = __DIR__ . '/../views/alumno/formulario-identificacion-view.php';

    } else {

        $section_view = __DIR__ . '/../views/alumno/formulario-familiar-view.php';
    }

    //Cargar layout del tutor
    include_once __DIR__ . '/../views/tutor/layout-tutor-view.php';
}

    /**
     * Mostrar los formularios respondidos por un alumno
     *
     * Permite al tutor verificar si el alumno ha respondido
     * los formularios de identificacion y familiar.
     *
     * @return void
     */
    public function formularios_alumno() {

        // se valida la sesion del tutor
        $this->validarSesionTutor();

        // se obtiene el alumno seleccionado por GET
        $idAlumno = $_GET['id_alumno'] ?? null;

        if (!$idAlumno) {
            die('Alumno no valido');
        }

        // se obtiene el id del usuario real del alumno
        $idUsuarioAlumno = $this->modeloAlumno
            ->getUsuarioIdPorAlumno($idAlumno);

        // se verifica si el alumno ya respondio el formulario de identificacion
        $respondidoIdentificacion = $this->modeloAlumno
            ->tieneFormularioRespondido(1, $idUsuarioAlumno);

        // se verifica si el alumno ya respondio el formulario familiar
        $respondidoFamiliar = $this->modeloAlumno
            ->tieneFormularioRespondido(2, $idUsuarioAlumno);

        // se activa el modo solo lectura para el tutor
        $soloLectura = true;

        // se reutiliza la vista de formularios del alumno
        $section_view = __DIR__ . '/../views/alumno/formularios-view.php';

        // se carga la vista dentro del layout del tutor
        include_once __DIR__ . '/../views/tutor/layout-tutor-view.php';
    }

    /**
     * Validar sesion activa del tutor
     *
     * Verifica que exista una sesion valida del tutor
     * antes de permitir el acceso a los modulos.
     *
     * @return void
     */
    private function validarSesionTutor() {
        if (!isset($_SESSION['tutor_id'])) {
            die("No hay sesion de tutor.");
        }
    }
}
?>