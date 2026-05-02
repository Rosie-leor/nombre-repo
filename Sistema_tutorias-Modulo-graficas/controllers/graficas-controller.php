<?php

/**
 * Controlador de las graficas de las canalizaciones
 *
 *
 * @package Controllers
 */



// se incluye el archivo de sesion para validar accesos
include_once __DIR__ . '/../mod/sesion.php';

// se incluye el modelo de usuarios
include_once 'models/usuarios-model.php';

// se incluye el modelo de alumno
include_once 'models/alumno-model.php';

// se incluye el modelo de las graficas
include_once 'models/graficas-model.php';


/**
 * Clase coordinador_controller
 *
 * Controlador encargado de manejar las acciones
 * relacionadas con el rol coordinador dentro del sistema.
 */
class graficas_controller
{

    /**
     * Modelo de las canalizaciones
     *
     * Contiene los metodos para acceder a la informacion
     * de alumnos, formularios y canalizaciones.
     *
     * @var alumno_model
     */
    private $alumno_model;
    private $graficas_model;



    /**
     * Constructor del controlador
     *
     * Inicializa el modelo de alumno para permitir
     * el acceso a los datos desde el controlador.
     */
    public function __construct()
    {

        // se instancia el modelo de las graficas
        $this->graficas_model = new graficas_model();
    }


    /**
     * Dashboard principal del coordinador
     *
     * Muestra la vista principal del coordinador dentro
     * del sistema de Sistema_coordinadorias.
     *
     * @return void
     */
    public function index()
    {

        // se valida que exista una sesion activa de coordinador
        $this->validarSesioncoordinador();

        // se define la vista que se cargara dentro del layout
        $section_view = __DIR__ . '/../views/coordinador/graficas-coordinador.php';
        include_once __DIR__ . '/../views/coordinador/layout-coordinador-view.php';
    }


    public function obtenerDatosFiltrados()
    {
        if (ob_get_length()) ob_clean();

        $json = file_get_contents('php://input');
        $filtros = json_decode($json, true);

        // Validar si los filtros realmente tienen contenido seleccionado
        $hayFiltros = false;
        if ($filtros) {
            foreach ($filtros as $valor) {
                if (!empty($valor)) {
                    $hayFiltros = true;
                    break;
                }
            }
        }

        if (!$hayFiltros) {
            $resultados = $this->graficas_model->datoscanalizaciones();
        } else {
            $filtrosActivos = array_filter($filtros, function($valor) {
            return $valor !== ''; 
            });

            if ($filtros['grupo'] !== '' || count($filtrosActivos) >= 3) {
                $resultados = $this->graficas_model->grupocanalizacion($filtros['grupo']);
                    
            } elseif($filtros['semestre'] !== ''){
                if($filtros['semestre'] == 'todos'){
                    $resultados = $this->graficas_model->semestrecanalizacion_todas();
                }else{
                   $resultados = $this->semestrefiltro($filtros); 
                }
                
            }elseif($filtros['carrera'] !==''){
                if($filtros['carrera'] == 'todos'){
                    $resultados = $this->graficas_model->carreracanalizacion_todas();
                }else{
                   $resultados = $this->carrerrafiltro($filtros); 
                }
                
            } else{
                if($filtros['sede'] == 'todos'){
                     $resultados = $this->graficas_model->sedecanalizacion_todas(); 
                }else{
                   $resultados = $this->graficas_model->sedecanalizacion($filtrosActivos['sede']); 
                }
                
            }
        }

        header('Content-Type: application/json');
        echo json_encode($resultados);
        exit;
    }

    public function semestrefiltro($filtros)
    {
        if($filtros['sede'] !== ''){
            $resultados = $this->graficas_model->semestrecanalizacion_sede($filtros['semestre'],$filtros['sede']);
        }elseif($filtros['carrera'] !==''){
            $resultados = $this->graficas_model->semestrecanalizacion_carrera($filtros['semestre'],$filtros['carrera']);
        }else{
             $resultados = $this->graficas_model->semestrecanalizacion($filtros['semestre']);
        }
            
        
        return $resultados;
    }

    public function carrerrafiltro($filtros)
    {
        if($filtros['sede'] !== ''){
            $resultados = $this->graficas_model->carreracanalizacion_sede($filtros['carrera'],$filtros['sede']);
        }else{
             $resultados = $this->graficas_model->carreracanalizacion($filtros['carrera']);
        }
        return $resultados;
    }



    /**
     * Validar sesion activa del coordinador
     *
     * Verifica que exista una sesion valida del coordinador
     * antes de permitir el acceso a los modulos.
     *
     * @return void
     */
    private function validarSesioncoordinador()
    {
        if (!isset($_SESSION['coordinador_id'])) {
            die("No hay sesion de coordinador.");
        }
    }

    public function cosa()
    {
        
    }

}
