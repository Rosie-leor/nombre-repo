<?php
// Modelos
include_once 'models/coordinador-model.php';
include_once 'models/alumno-model.php';
include_once 'models/usuarios-model.php';

/**
 * Controlador Coordinador
 *
 * Gestiona todas las acciones relacionadas con el coordinador,
 * incluyendo la visualizacion de dashboard, expedientes de alumnos,
 * formularios, canalizaciones y usuarios.
 */
class coordinador_controller {
    
    /**
     * Modelo de coordinador
     * @var coordinador_model
     */
    private $modelCoordinador;

    /**
     * Modelo de alumno
     * @var alumno_model
     */
    private $modeloAlumno;

    /**
     * Constructor
     *
     * Inicializa los modelos necesarios para las operaciones
     */
    public function __construct() {
        $this->modelCoordinador = new coordinador_model();
        $this->modeloAlumno = new alumno_model();
    }

    /**
     * Muestra el dashboard principal del coordinador
     */
    public function index() {
        $section_view = __DIR__ . '/../views/coordinador/dashboard-coordinador-view.php';
        include_once __DIR__ . '/../views/coordinador/layout-coordinador-view.php';
    }

    /**
     * Muestra los expedientes de los alumnos con filtros
     */
    public function expediente_alumnado() {

        // Cargar catalogos para los filtros
        $sedes     = $this->modelCoordinador->getSedes();
        $carreras  = $this->modelCoordinador->getCarreras();
        $semestres = $this->modelCoordinador->getSemestres();

        // Obtener filtros
        $semestre = $_GET['semestre'] ?? '';
        $carrera  = $_GET['carrera'] ?? '';
        $sede     = $_GET['sede'] ?? '';

        // Buscar alumnos
        $resultados = $this->modelCoordinador->buscarExpedientes($semestre, $carrera, $sede);

        // Cargar vista
        $section_view = __DIR__ . '/../views/coordinador/expedientes-view.php';
        include_once __DIR__ . '/../views/coordinador/layout-coordinador-view.php';
    }

    /**
     * Valida que haya sesion de coordinador activa
     *
     * Redirige al login si no existe sesion
     */
    private function validarSesionCoordinador() {
        if (!isset($_SESSION['coordinador_id'])) {
            header('Location: index.php?m=usuarios&a=index');
            exit();
        }
    }

    /**
     * Mostrar todos los formularios de un alumno
     */
    public function formularios_alumno() {
        $this->validarSesionCoordinador();

        $idAlumno = $_GET['id_alumno'] ?? null;
        if (!$idAlumno) die('Alumno no valido');

        $idUsuarioAlumno = $this->modeloAlumno->getUsuarioIdPorAlumno($idAlumno);

        // Verificar si formularios ya fueron respondidos
        $respondidoIdentificacion = $this->modeloAlumno->tieneFormularioRespondido(1, $idUsuarioAlumno);
        $respondidoFamiliar = $this->modeloAlumno->tieneFormularioRespondido(2, $idUsuarioAlumno);

        $soloLectura = true; // Solo lectura para coordinador

        $section_view = __DIR__ . '/../views/alumno/formularios-view.php';
        include_once __DIR__ . '/../views/coordinador/layout-coordinador-view.php';
    }

    /**
     * Ver formulario de identificacion (solo lectura)
     */
    public function ver_formulario() {
        $this->validarSesionCoordinador();

        $idFormulario = $_GET['id_formulario'] ?? null;
        $idAlumno     = $_GET['id_alumno'] ?? null;

        if (!$idFormulario || !$idAlumno) {
            die("Datos incompletos");
        }

        // Obtener id_usuario real del alumno
        $idUsuarioAlumno = $this->modeloAlumno->getUsuarioIdPorAlumno($idAlumno);

        if (!$idUsuarioAlumno) {
            die("No se encontro el usuario del alumno.");
        }

        // Obtener respuestas del formulario
        $respuesta = $this->modeloAlumno->obtenerRespuestasFormulario($idFormulario, $idUsuarioAlumno);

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

        // Cargar layout del tutor
        include_once __DIR__ . '/../views/coordinador/layout-coordinador-view.php';
    }

    /**
     * Ver canalizaciones de un alumno via AJAX
     */
    public function ajax_canalizaciones() {
        $id_alumno = $_GET['id_alumno'] ?? null;
        if (!$id_alumno) die("Alumno no especificado.");

        $canalizaciones = $this->modeloAlumno->getCanalizaciones($id_alumno);

        include __DIR__ . '/../views/coordinador/ver-canalizaciones.php';
        exit;
    }

    /**
     * Ver todas las canalizaciones
     */
    public function canalizaciones() {
        $canalizaciones = $this->modelCoordinador->getCanalizaciones();
        $section_view = __DIR__ . '/../views/coordinador/canalizaciones-view.php';
        include_once __DIR__ . '/../views/coordinador/layout-coordinador-view.php';
    }

    /**
     * Actualizar canalizacion (GET muestra formulario, POST guarda cambios)
     */
    public function actualizar_canalizacion() {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $id = $_GET['id'] ?? null;
            if (!$id) die("ID no especificado");

            $canalizacion = $this->modelCoordinador->getCanalizacionById($id);

            $section_view = __DIR__ . '/../views/coordinador/editar-canalizacion.php';
            include_once __DIR__ . '/../views/coordinador/layout-coordinador-view.php';
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->modelCoordinador->actualizarCanalizacion(
                $_POST['id_canalizacion'],
                $_POST['fecha'],
                $_POST['materia'],
                $_POST['motivo'],
                $_POST['estatus']
            );
            header("Location: index.php?m=coordinador&a=canalizaciones");
            exit;
        }
    }

    /**
     * Vista para editar canalizacion
     */
    public function editar_canalizacion() {
        $id = $_GET['id'] ?? null;
        if (!$id) die("ID de canalizacion no especificado.");

        $canalizacion = $this->modelCoordinador->getCanalizacionById($id);
        if (!$canalizacion) die("Canalizacion no encontrada.");

        $section_view = __DIR__ . '/../views/coordinador/editar-canalizacion.php';
        include_once __DIR__ . '/../views/coordinador/layout-coordinador-view.php';
    }

    // USUARIOS

    /**
     * Mostrar todos los usuarios
     */
    public function usuarios() {
        $model = new usuarios_model();
        $usuarios = $model->getAll();

        $section_view = __DIR__ . '/../views/usuarios/usuarios-view.php';
        include_once __DIR__ . '/../views/coordinador/layout-coordinador-view.php';
    }

    /**
     * Agregar un nuevo usuario
     */
    public function agregarUsuario() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $model = new usuarios_model();
            $obj = new usuarios_model();

            $obj->set_Usuario($_POST['usuario']);
            $obj->set_Password($_POST['password']);
            $obj->set_Tipo($_POST['tipo']);

            $model->save($obj);

            header("Location: index.php?m=coordinador&a=usuarios");
            exit;
        }
    }

    /**
     * Eliminar un usuario
     */
    public function eliminarUsuario() {
        if (isset($_GET['id'])) {
            $model = new usuarios_model();
            $model->delete($_GET['id']);
        }
        header("Location: index.php?m=coordinador&a=usuarios");
        exit;
    }

    /**
     * Vista para editar un usuario
     */
    public function editarUsuario() {
        $section_view = __DIR__ . '/../views/usuarios/editar-usuarios-view.php';
        include_once __DIR__ . '/../views/coordinador/layout-coordinador-view.php';
    }

    /**
     * Actualizar un usuario (POST)
     */
    public function actualizarUsuario() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $model = new usuarios_model();
            $obj = new usuarios_model();

            $obj->set_Id($_POST['id']);
            $obj->set_Usuario($_POST['usuario']);
            $obj->set_Tipo($_POST['tipo']);
            $obj->set_Password($_POST['password']); // opcional
        }
    }

    /**
     * Canalizaciones por alumno
     */
    public function canalizacionesAlumno() {
        if (!isset($_GET['id'])) {
            header('Location: index.php?m=coordinador&a=canalizaciones');
            exit;
        }

        $id_alumno = (int) $_GET['id'];

        require_once __DIR__ . '/../models/coordinador-model.php';
        $modelo = new coordinador_model();

        // Obtener solo canalizaciones del alumno
        $canalizaciones = $modelo->obtenerCanalizacionesPorAlumno($id_alumno);

        // Cargar la vista normal de canalizaciones
        $section_view = __DIR__ . '/../views/coordinador/canalizaciones-view.php';
        include_once __DIR__ . '/../views/coordinador/layout-coordinador-view.php';
    }

}