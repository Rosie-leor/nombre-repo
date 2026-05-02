<?php
include_once 'models/formulario-model.php';

/**
 * Controlador del modulo de formularios de canalizacion
 *
 * Este controlador gestiona la visualizacion y almacenamiento
 * de los cuestionarios asociados a una canalizacion academica.
 * Permite que maestro, tutor y coordinador registren respuestas
 * segun su rol dentro del sistema.
 *
 * @package Controllers
 */
class formulario_controller {

    /**
     * Instancia del modelo formulario
     *
     * @var formulario_model
     */
    private $model;

    /**
     * Constructor del controlador
     *
     * Inicializa el modelo encargado de manejar
     * las operaciones relacionadas con formularios
     * y canalizaciones.
     */
    public function __construct() {
        $this->model = new formulario_model();
    }

    /**
     * Metodo principal del controlador
     *
     * Funciona como alias del metodo abrir()
     * para mantener consistencia con el patron MVC.
     *
     * @return void
     */
    public function index() {
        $this->abrir();
    }

    /**
     * Abre el formulario de canalizacion
     *
     * Obtiene la canalizacion seleccionada,
     * recupera las respuestas existentes
     * y determina el layout adecuado segun
     * el rol del usuario autenticado.
     *
     * @return void
     */
    public function abrir() {

    if (!isset($_GET['id'])) die('Canalizacion no valida');

    $id = (int)$_GET['id'];
    $canalizacion = $this->model->getCanalizacionById($id);
    if (!$canalizacion) die('Canalización no encontrada');

    /**
     * Obtener respuestas registradas por
     * maestro, tutor y coordinador
     */
    $respuestas = $this->model->getRespuestasByCanalizacion($id);

    $rol = $_SESSION['tipo_usuario'];

    /**
     * Determinar layout dependiendo del rol
     * del usuario autenticado
     */
    if ($rol === 'maestro') {
        $layout = __DIR__ . '/../views/maestro/layout-maestro.php';
    } elseif ($rol === 'tutor') {
        $layout = __DIR__ . '/../views/tutor/layout-tutor-view.php';
    } else {
        $layout = __DIR__ . '/../views/coordinador/layout-coordinador-view.php';
    }

    /**
     * Vista que contiene el cuestionario
     * de la canalizacion
     */
    $section_view = __DIR__ . '/../views/formulario/cuestionario.php';

    /**
     * Control de acceso segun rol y estatus
     * de la canalizacion
     */
    $habilitaMaestro     = ($rol === 'maestro' && $canalizacion['estatus'] === 'Pendiente');
    $habilitaTutor       = ($rol === 'tutor' && $canalizacion['estatus'] === 'Pendiente');
    $habilitaCoordinador = ($rol === 'coordinador' && $canalizacion['estatus'] === 'En proceso');

    include $layout;
}

    /**
     * Guarda las respuestas del cuestionario
     *
     * Dependiendo del rol del usuario se registran
     * respuestas de maestro, tutor o coordinador.
     * Tambien se actualiza el estatus de la
     * canalizacion dentro del sistema.
     *
     * @return void
     */
    public function guardar() {

    if (!isset($_POST['id_canalizacion'])) die('Canalizacion no valida');

    $id = (int)$_POST['id_canalizacion'];
    $rol = $_SESSION['tipo_usuario'];

    /**
     * Registro de respuestas del maestro
     */
if ($rol === 'maestro' && isset($_POST['maestro'])) {
    $usuario_id = $_SESSION['maestro_id'] ?? null;
    if (!$usuario_id) die('ID de maestro no encontrado en sesion');

    $this->model->guardarRespuestas($id, 'maestro', $_POST['maestro'], $usuario_id, 'maestro');

    header("Location: index.php?m=maestro&a=canalizaciones");
    exit;
}

/**
 * Registro de respuestas del tutor
 * y cambio de estatus a En proceso
 */
if ($rol === 'tutor' && isset($_POST['tutor'])) {
    $usuario_id = $_SESSION['tutor_id'] ?? null;
    if (!$usuario_id) die('ID de tutor no encontrado en sesion');

    $this->model->guardarRespuestas($id, 'tutor', $_POST['tutor'], $usuario_id, 'tutor');

    $this->model->actualizarEstatusCanalizacion($id, 'En proceso');

    header("Location: index.php?m=tutor&a=canalizaciones");
    exit;
}

/**
 * Registro de respuestas del coordinador
 * y cambio de estatus a Atendida
 */
if ($rol === 'coordinador' && isset($_POST['coordinador'])) {
    $usuario_id = $_SESSION['coordinador_id'] ?? null;
    if (!$usuario_id) die('ID de coordinador no encontrado en sesion');

    $this->model->guardarRespuestas($id, 'coordinador', $_POST['coordinador'], $usuario_id, 'coordinador');

    $this->model->actualizarEstatusCanalizacion($id, 'Atendida');

    header("Location: index.php?m=coordinador&a=canalizaciones");
    exit;
}
}
}