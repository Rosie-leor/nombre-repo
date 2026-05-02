<?php
/**
 * Controlador de usuarios
 *
 * Gestiona el proceso de autenticacion del sistema,
 * incluyendo inicio de sesion, redireccion segun rol
 * y cambio de contrasena de los usuarios.
 *
 * @package Controllers
 */

// Se incluyen los modelos
include_once __DIR__ . '/../models/usuarios-model.php';
include_once __DIR__ . '/../models/alumno-model.php';
include_once __DIR__ . '/../models/maestro-model.php';
include_once __DIR__ . '/../models/tutor-model.php';
include_once __DIR__ . '/../models/coordinador-model.php';

/**
 * Clase usuarios_controller
 *
 * Controlador principal encargado de administrar
 * la autenticacion de usuarios y la gestion de sesiones
 * dentro del sistema.
 */
class usuarios_controller {

    /**
     * Modelo de usuarios
     *
     * @var usuarios_model
     */
    private $Model;

    /**
     * Modelo de alumnos
     *
     * @var alumno_model
     */
    private $modelAlumno;

    /**
     * Modelo de maestros
     *
     * @var maestro_model
     */
    private $Model_maestro;

    /**
     * Modelo de tutores
     *
     * @var tutor_model
     */
    private $Model_tutor;

    /**
     * Modelo de coordinadores
     *
     * @var coordinador_model
     */
    private $modelCoordinador;

    /**
     * Constructor del controlador
     *
     * Inicia la sesion del sistema y crea
     * las instancias de los modelos necesarios
     * para gestionar los diferentes tipos de usuario.
     */
    public function __construct() {
        if (session_status() == PHP_SESSION_NONE) session_start(); 

        $this->Model = new usuarios_model();
        $this->modelAlumno = new alumno_model();
        $this->Model_maestro = new maestro_model();
        $this->Model_tutor = new tutor_model();
        $this->modelCoordinador = new coordinador_model();
    }

    /**
     * Metodo principal del controlador
     *
     * Muestra la vista de inicio de sesion o redirige
     * al usuario segun su rol si ya tiene una sesion activa.
     *
     * @return void
     */
    public function index() {
        if (isset($_SESSION['alumno_id'])) header('Location: index.php?m=alumno&a=index');
        elseif (isset($_SESSION['maestro_id'])) header('Location: index.php?m=maestro&a=index');
        elseif (isset($_SESSION['tutor_id'])) header('Location: index.php?m=tutor&a=index');
        elseif (isset($_SESSION['coordinador_id'])) header('Location: index.php?m=coordinador&a=index');

        $loginView = __DIR__ . '/../views/login-view.php';
        if(file_exists($loginView)) include_once $loginView; 
        else die("Error al cargar la vista de login"); 
    }

    /**
     * Procesa el inicio de sesion
     *
     * Valida los datos enviados desde el formulario
     * y redirige al metodo correspondiente segun
     * el tipo de usuario seleccionado.
     *
     * @return void
     */
    public function login() {

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php'); exit;
        }

        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $tipo = $_POST['tipo_usuario'] ?? '';

        if (empty($username) || empty($password) || empty($tipo)) {
            header('Location: index.php?error=Por favor complete todos los campos'); exit;
        }

        switch ($tipo) {
            case 'alumno': $this->login_alumno($username, $password); break;
            case 'maestro': $this->login_maestro($username, $password); break;
            case 'tutor': $this->login_tutor($username, $password); break;
            case 'coordinador': $this->login_coordinador($username, $password); break;
            default: header('Location: index.php?error=No existe el rol'); exit;
        }
    }

    /**
     * Login de alumno
     *
     * Verifica las credenciales del alumno
     * y crea la sesion correspondiente.
     *
     * @param string $username
     * @param string $password
     * @return void
     */
    private function login_alumno($username, $password) {

        $usuario = $this->modelAlumno->getUsuarioByUsername($username);

        if ($usuario && password_verify($password, $usuario['password'])) {
            $_SESSION['alumno_id'] = $usuario['id'];
            $_SESSION['tipo_usuario'] = 'alumno';
            $_SESSION['nombre_usuario'] = $usuario['nombre'] ?? $usuario['usuario'];
            header('Location: index.php?m=alumno&a=index');
        } else {
            header('Location: index.php?error=Usuario o contraseña incorrecta');
        }
        exit;
    }

    /**
     * Login de maestro
     *
     * Valida las credenciales del maestro
     * y genera la sesion correspondiente.
     *
     * @param string $username
     * @param string $password
     * @return void
     */
    private function login_maestro($username, $password) {

        $usuario = $this->Model_maestro->getUsuarioByUsername($username);

        if ($usuario && password_verify($password, $usuario['password'])) {
            $_SESSION['maestro_id'] = $usuario['id_maestro'];
            $_SESSION['tipo_usuario'] = 'maestro';
            $_SESSION['nombre_usuario'] = $usuario['nombre'] ?? $usuario['usuario'];
            header('Location: index.php?m=maestro&a=index');
        } else {
            header('Location: index.php?error=Usuario o contraseña incorrecta');
        }
        exit;
    }

    /**
     * Login de tutor
     *
     * Verifica las credenciales del tutor
     * y establece la sesion correspondiente.
     *
     * @param string $username
     * @param string $password
     * @return void
     */
    private function login_tutor($username, $password) {

        $usuario = $this->Model_tutor->getUsuarioByUsername($username);

        if ($usuario && password_verify($password, $usuario['password'])) {
            $_SESSION['tutor_id'] = $usuario['id_tutor'];
            $_SESSION['tipo_usuario'] = 'tutor';
            $_SESSION['nombre_usuario'] = $usuario['nombre'] . ' ' . $usuario['apellidos'];
            header('Location: index.php?m=tutor&a=index');
        } else {
            header('Location: index.php?error=Usuario o contraseña incorrecta');
        }
        exit;
    }

    /**
     * Login de coordinador
     *
     * Valida credenciales del coordinador
     * y verifica que el rol sea correcto.
     *
     * @param string $username
     * @param string $password
     * @return void
     */
    private function login_coordinador($username, $password) {

        $usuario = $this->modelCoordinador->getUsuarioByUsername($username);

        if ($usuario && password_verify($password, $usuario['password']) && $usuario['tipo'] === 'coordinador') {
            $_SESSION['coordinador_id'] = $usuario['id'];
            $_SESSION['tipo_usuario'] = 'coordinador';
            $_SESSION['nombre_usuario'] = $usuario['nombre'] . ' ' . $usuario['apellidos'];
            header('Location: index.php?m=coordinador&a=index');
        } else {
            header('Location: index.php?error=Usuario o contraseña incorrecta');
        }
        exit;
    }

    /**
     * Cambiar contrasena del usuario
     *
     * Permite actualizar la contrasena del usuario
     * autenticado segun el rol que tenga en sesion.
     *
     * @return void
     */
    public function cambiarPassword() {

        $id_usuario = null;

        if (isset($_SESSION['alumno_id'])) $id_usuario = $_SESSION['alumno_id'];
        elseif (isset($_SESSION['maestro_id'])) $id_usuario = $_SESSION['maestro_id'];
        elseif (isset($_SESSION['tutor_id'])) $id_usuario = $_SESSION['tutor_id'];
        elseif (isset($_SESSION['coordinador_id'])) $id_usuario = $_SESSION['coordinador_id'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id_usuario) {

            $password_actual = $_POST['password_actual'] ?? '';
            $password_nueva = $_POST['password_nueva'] ?? '';
            $password_confirmar = $_POST['password_confirmar'] ?? '';

            if (!$this->Model->verificarPasswordActual($id_usuario, $password_actual)) {
                $mensaje = "La contrasena actual es incorrecta."; 
                $tipo = "error";
            } 
            elseif ($password_nueva !== $password_confirmar) {
                $mensaje = "Las contrasenas no coinciden."; 
                $tipo = "error";
            } 
            elseif ($this->Model->cambiarPassword($id_usuario, $password_nueva)) {
                $mensaje = "Contrasena actualizada correctamente."; 
                $tipo = "success";
            } 
            else {
                $mensaje = "Error al actualizar la contrasena."; 
                $tipo = "error";
            }
        }

        $section_view = __DIR__ . '/../views/usuarios/contraseña-view.php';
        include_once __DIR__ . '/../views/usuarios/layout-usuarios.php';
    }

}
?>