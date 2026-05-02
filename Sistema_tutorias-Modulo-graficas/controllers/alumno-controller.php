<?php 

/**
 * Controlador del modulo alumno
 *
 * Gestiona las acciones relacionadas con el alumno dentro del sistema
 * de Sistema_tutorias. Permite visualizar informacion academica, formularios,
 * tutor asignado, canalizaciones y notificaciones.
 *
 * @package Controllers
 */

include_once 'models/alumno-model.php';

/**
 * Clase alumno_controller
 *
 * Controlador encargado de manejar las operaciones del alumno.
 */
class alumno_controller {

    /**
     * Modelo del alumno
     *
     * Instancia utilizada para interactuar con la base de datos
     * y obtener o guardar informacion relacionada con el alumno.
     *
     * @var alumno_model
     */
    private $modelAlumno;

    /**
     * Constructor del controlador
     *
     * Inicializa el modelo del alumno para poder utilizar
     * sus metodos dentro del controlador.
     */
    public function __construct() {
        $this->modelAlumno = new alumno_model();
    }

    /**
     * Muestra el dashboard principal del alumno
     *
     * Carga la vista principal del modulo alumno dentro
     * del layout correspondiente.
     */
    public function index() {
        $section_view = __DIR__ . '/../views/alumno/dashboard-alumno-view.php';
        include_once __DIR__ . '/../views/alumno/layout-alumno-view.php';
    }

    /**
     * Muestra los datos academicos del alumno
     *
     * Obtiene la informacion academica del alumno desde
     * la base de datos y carga la vista correspondiente.
     */
    public function datos_academicos() {
        $alumno = $this->modelAlumno->getDatosAcademicos($_SESSION['alumno_id']);
        $section_view = __DIR__ . '/../views/alumno/datos-academicos-view.php';
        include_once __DIR__ . '/../views/alumno/layout-alumno-view.php';
    }
   
    /**
     * Muestra la seccion de formularios del alumno
     *
     * Verifica si los formularios requeridos ya fueron
     * respondidos y carga la vista correspondiente.
     */
    public function formularios() {

        $idAlumno = $_SESSION['alumno_id'];

        $respondidoIdentificacion = $this->modelAlumno
            ->tieneFormularioRespondido(1, $idAlumno);

        $respondidoFamiliar = $this->modelAlumno
            ->tieneFormularioRespondido(2, $idAlumno);

        $section_view = __DIR__ . '/../views/alumno/formularios-view.php';

        include_once __DIR__ . '/../views/alumno/layout-alumno-view.php';
    }

    /**
     * Muestra el formulario de identificacion
     *
     * Permite visualizar o editar el formulario
     * de identificacion del alumno.
     */
    public function formulario_identificacion() {

        $datos = $this->modelAlumno
            ->obtenerRespuestasFormulario(1, $_SESSION['alumno_id']);

        $soloLectura = false;

        $section_view = __DIR__ . '/../views/alumno/formulario-identificacion-view.php';
        include_once __DIR__ . '/../views/alumno/layout-alumno-view.php';
    }

    /**
     * Muestra un formulario en modo solo lectura
     *
     * Permite visualizar un formulario previamente
     * respondido sin permitir su modificacion.
     */
    public function ver_formulario() {

        if (!isset($_GET['id_formulario'])) {
            header('Location: index.php?m=alumno&a=formularios');
            exit;
        }

        $idFormulario = $_GET['id_formulario'];
        $idAlumno     = $_SESSION['alumno_id'];

        $respuesta = $this->modelAlumno
            ->obtenerRespuestasFormulario($idFormulario, $idAlumno);

        if (!$respuesta) {
            header('Location: index.php?m=alumno&a=formularios');
            exit;
        }

        $datos = [];
        $soloLectura = true;

        foreach ($respuesta as $campo => $valor) {

            if (in_array($campo, ['id_respuesta', 'id_formulario', 'id_alumno', 'fecha'])) {
                continue;
            }

            $datos[$campo] = $valor;
        }

        $section_view = __DIR__ . '/../views/alumno/formulario-identificacion-view.php';
        include_once __DIR__ . '/../views/alumno/layout-alumno-view.php';
    }

//     /**
//      * Obtiene el identificador de una respuesta
//      *
//      * Consulta la base de datos para obtener el ID
//      * de la respuesta asociada a un formulario y usuario.
//      *
//      * @param int $idFormulario
//      * @param int $idUsuario
//      * @return mixed
//      */
//     public function obtenerIdRespuesta($idFormulario, $idUsuario) {

//     $sql = "SELECT id_respuesta
//             FROM respuestas_formulario_alumno
//             WHERE id_formulario = ? 
//             AND id_usuario = ?";

//     $stmt = $this->modelAlumno->prepare($sql);
//     $stmt->execute([$idFormulario, $idUsuario]);

//     return $stmt->fetchColumn();
// }

    /**
     * Muestra el formulario familiar en modo solo lectura
     *
     * Permite visualizar las respuestas del formulario
     * familiar previamente registradas.
     */
    public function ver_formulario_familiar() {

    if (!isset($_GET['id_formulario'])) {
        header('Location: index.php?m=alumno&a=formularios');
        exit;
    }

    $idFormulario = $_GET['id_formulario'];
    $idAlumno     = $_SESSION['alumno_id'];

    $respuesta = $this->modelAlumno
        ->obtenerRespuestasFormulario($idFormulario, $idAlumno);

    if (!$respuesta) {
        header('Location: index.php?m=alumno&a=formularios');
        exit;
    }

    $soloLectura = true;

    $datos = $respuesta;

    $section_view = __DIR__ . '/../views/alumno/formulario-familiar-view.php';
    include_once __DIR__ . '/../views/alumno/layout-alumno-view.php';
}

    /**
     * Permite editar un formulario previamente respondido
     *
     * Recupera los datos almacenados del formulario
     * y los prepara para ser editados por el alumno.
     */
    public function editar_formulario() { 

    if (!isset($_GET['id_formulario'])) {
        header('Location: index.php?m=alumno&a=formularios');
        exit;
    }

    $idFormulario = $_GET['id_formulario'];
    $idAlumno     = $_SESSION['alumno_id'];

    $respuesta = $this->modelAlumno
        ->obtenerRespuestasFormulario($idFormulario, $idAlumno);

    if (!$respuesta) {
        header('Location: index.php?m=alumno&a=formularios');
        exit;
    }

    $datos = [];

    if ($idFormulario == 1) {

        foreach ($respuesta as $campo => $valor) {

            if (in_array($campo, ['id_respuesta','id_formulario','id_alumno','fecha'])) {
                continue;
            }

            $datos[$campo] = $valor;
        }

        $section_view = __DIR__ . '/../views/alumno/formulario-identificacion-view.php';
    }

    if ($idFormulario == 2) {

        $familiar = json_decode($respuesta['familiar'] ?? '{}', true);
        foreach ($familiar as $k => $v) {
            $datos['familiar_'.$k] = $v;
        }

        $psico = json_decode($respuesta['psico'] ?? '{}', true);
        foreach ($psico as $k => $v) {
            $datos['psico_'.$k] = $v;
        }

        $social = json_decode($respuesta['social'] ?? '{}', true);
        foreach ($social as $k => $v) {
            $datos['social_'.$k] = $v;
        }

        $personal = json_decode($respuesta['personal'] ?? '{}', true);
        foreach ($personal as $k => $v) {
            $datos['personal_'.$k] = $v;
        }

        $obs = json_decode($respuesta['personal_obs'] ?? '{}', true);
        foreach ($obs as $k => $v) {
            $datos['personal_obs_'.$k] = $v;
        }

        $vida = json_decode($respuesta['vida'] ?? '{}', true);
        foreach ($vida as $k => $v) {
            $datos['vida_'.$k] = $v;
        }

        $section_view = __DIR__ . '/../views/alumno/formulario-familiar-view.php';
    }

    include_once __DIR__ . '/../views/alumno/layout-alumno-view.php';
}

    /**
     * Guarda las respuestas del formulario de identificacion
     *
     * Procesa los datos enviados desde el formulario
     * y los almacena en la base de datos.
     */
    public function guardar_identificacion() {

        $idAlumno = $_SESSION['alumno_id'];
        $idFormulario = 1;

        $idRespuesta = $this->modelAlumno
            ->crearRespuesta($idFormulario, $idAlumno);

        foreach ($_POST['identificacion'] as $campo => $valor) {
            $this->modelAlumno
                ->guardarCampo($idRespuesta, $campo, $valor);
        }

        $_SESSION['mensaje'] = "Tu respuesta se guardo correctamente";

        header("Location: index.php?m=alumno&a=formulario_identificacion");
        exit;
    }

    /**
     * Guarda las respuestas del formulario familiar
     *
     * Procesa todos los grupos de datos enviados
     * desde el formulario familiar y los almacena.
     */
    public function guardar_familiar() {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header("Location: index.php?m=alumno&a=formularios");
        exit;
    }

    $idAlumno = $_SESSION['alumno_id'];
    $idFormulario = 2;

    $idRespuesta = $this->modelAlumno
        ->crearRespuesta($idFormulario, $idAlumno);

    foreach ($_POST as $grupo => $campos) {

    if ($grupo == 'guardar') continue;

    if (is_array($campos)) {

        foreach ($campos as $campo => $valor) {

            $nombreCampo = $grupo . "_" . $campo;

            $this->modelAlumno
                ->guardarCampo($idRespuesta, $nombreCampo, $valor);
        }

    } else {

        $this->modelAlumno
            ->guardarCampo($idRespuesta, $grupo, $campos);
    }
}

    $this->modelAlumno
        ->marcarFormularioCompletado($idRespuesta);

    $_SESSION['mensaje'] = "Formulario guardado correctamente";

    header("Location: index.php?m=alumno&a=formularios");
    exit;
}

    /**
     * Muestra el formulario familiar
     *
     * Permite al alumno responder o editar
     * el formulario familiar.
     */
    public function formulario_familiar() {

    $respuesta = $this->modelAlumno
        ->obtenerRespuestasFormulario(2, $_SESSION['alumno_id']);

    $soloLectura = false;

    $datos = $respuesta ?? [];

    $section_view = __DIR__ . '/../views/alumno/formulario-familiar-view.php';
    include_once __DIR__ . '/../views/alumno/layout-alumno-view.php';
}

    /**
     * Muestra la informacion del tutor asignado
     *
     * Obtiene los datos del tutor del alumno
     * y carga la vista correspondiente.
     */
    public function mi_tutor() {

        if (!isset($_SESSION['alumno_id'])) {
            header("Location: index.php?c=login&a=index");
            exit;
        }

        $datosTutor = $this->modelAlumno->getTutorByAlumno($_SESSION['alumno_id']);

        $section_view = __DIR__ . '/../views/alumno/tutor-view.php';

        include_once __DIR__ . '/../views/alumno/layout-alumno-view.php';
    }



    /**
     * Elimina un documento del alumno
     *
     * Permite borrar un documento asociado
     * al alumno desde la base de datos.
     */
    public function eliminar_documento() {

        if (!isset($_GET['id_dato'])) {
            $_SESSION['mensaje'] = "No se recibio documento";
            header("Location: index.php?m=alumno&a=datos_personales");
            exit;
        }

        $resultado = $this->modelAlumno->eliminarDocumentos($_GET['id_dato']);

        $_SESSION['mensaje'] = $resultado ? "Documento eliminado" : "Error al eliminar documento";

        header("Location: index.php?m=alumno&a=datos_personales");
        exit;
    }

    /**
     * Muestra las canalizaciones del alumno
     *
     * Obtiene las canalizaciones registradas
     * y carga la vista correspondiente.
     */
    public function canalizaciones() {

        $canalizaciones = $this->modelAlumno->getCanalizaciones($_SESSION['alumno_id']);

        $section_view = __DIR__ . '/../views/alumno/canalizaciones-view.php';

        include_once __DIR__ . '/../views/alumno/layout-alumno-view.php';
    }

    /**
     * Devuelve las notificaciones del alumno en formato JSON
     *
     * Genera una lista de mensajes basados en las
     * canalizaciones registradas para el alumno.
     */
    public function notificaciones() {

        $canalizaciones = $this->modelAlumno
            ->getNotificaciones($_SESSION['alumno_id']);

        $respuesta = [];

        foreach ($canalizaciones as $c) {
            $respuesta[] = [
                'mensaje' => "Por favor atiende la canalizacion de "
                    . $c['nombre_maestro'] . " "
                    . $c['apellidos_maestro']
                    . ", de la materia "
                    . $c['materia']
                    . ". Acude con tu tutor y consulta tus asesorias.",
                'leido' => $c['leido'] ?? 0
            ];
        }

        echo json_encode($respuesta);
    }

    /**
     * Marca todas las notificaciones como leidas
     *
     * Actualiza el estado de las canalizaciones
     * para indicar que el alumno ya las reviso.
     */
    public function marcarLeidas() {
        $this->modelAlumno
            ->marcarCanalizacionesLeidas($_SESSION['alumno_id']);
    }
}
?>