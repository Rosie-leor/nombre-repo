<?php
require_once 'vendor/autoload.php';

require_once 'models/importacion-model.php';

class importacion_controller {

    /**
     * Modelo 
     * @var ImportacionModel 
     */
    private $modelo; 


    /**
     * Constructor del controlador
     */
    public function __construct() {
      // 2. 
      $this->modelo = new importacion_model(); 
    }

    public function index(){
        $section_view = __DIR__ . '/../views/coordinador/importacion-coordinador.php';
        include_once __DIR__ . '/../views/coordinador/layout-coordinador-view.php';
    }


    // ==========================================
    // DESPACHADOR PRINCIPAL DE CARGAS MASIVAS
    // ==========================================
    public function gestionarCargaMasiva() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $tipo = $_POST['tipo_usuario'] ?? '';

            switch ($tipo) {
                case 'alumno':
                    $this->procesarAlumnos(); // Llama a la función privada
                    break;
                case 'tutor':
                    $this->procesarTutores(); 
                    break;
                case 'maestro':
                    $this->procesarMaestros(); 
                    break;
                case 'vinculacion_alumno': 
                    $this->procesarVinculacionAlumnos();
                    break;
                case 'vinculacion_maestro': 
                    $this->procesarVinculacionMaestros();
                    break;    
                    
                default:
                    $mensajeError = "Selección no válida.";
                    include 'views/usuarios/carga_unica.php';
            }
        }
    }


    // ==========================================
    // FUNCIONES PRIVADAS PARA CARGA MASIVA
    // ==========================================
    
    public function procesarAlumnos() {
        if (isset($_FILES['archivo_excel']) && $_FILES['archivo_excel']['error'] === UPLOAD_ERR_OK) {
            
            // Aquí llama a la librería para obtener $filas
            $filas = $this->obtenerDatosDeArchivo($_FILES['archivo_excel']['tmp_name']);

            $exitos = 0; $errores = 0;

            foreach ($filas as $numFila => $fila) {
                if ($numFila == 1) continue; // Salta la fila 1 de Excel (Encabezados){
                $datos = [
                    'usuario'        => $fila['A'],
                    'password'       => $fila['B'],
                    'nombre'         => $fila['C'],
                    'apellidos'      => $fila['D'],
                    'correo'         => $fila['E'],
                    'matricula'      => $fila['F'],
                    'tutor_usuario'  => $fila['G'],
                    'carrera_nombre' => $fila['H'],
                    'semestre_num'   => $fila['I'],
                    'sede_nombre'    => $fila['J']
                ];

                $resultado = $this->modelo->registrarAlumno($datos);
                $resultado['status'] ? $exitos++ : $errores++;
            }

            $mensajeExito = "Carga de Alumnos finalizada. Éxitos: $exitos | Errores: $errores.";
            include 'views/usuarios/resultado_carga.php'; 
        } else {
            $mensajeError = "No se pudo procesar el archivo.";
            include 'views/usuarios/resultado_carga.php';
        }
    }


    public function procesarTutores() {
        if (isset($_FILES['archivo_excel']) && $_FILES['archivo_excel']['error'] === UPLOAD_ERR_OK) {

            $filas = $this->obtenerDatosDeArchivo($_FILES['archivo_excel']['tmp_name']);
            

            $exitos = 0; $errores = 0;

            foreach ($filas as $numFila => $fila) {
                if ($numFila == 1) continue; // Salta la fila 1 de Excel (Encabezados){
                $datos = [
                    'usuario'             => $fila['A'],
                    'password'            => $fila['B'],
                    'nombre'              => $fila['C'],
                    'apellidos'           => $fila['D'],
                    'correo'              => $fila['E'],
                    'coord_identificador' => $fila['F'] // Ajusta la letra según tu plantilla
                ];

                $resultado = $this->modelo->registrarTutor($datos);
                $resultado['status'] ? $exitos++ : $errores++;
            }

            $mensajeExito = "Carga de Tutores finalizada. Éxitos: $exitos | Errores: $errores.";
            include 'views/usuarios/.php'; 
        } else {
            $mensajeError = "No se pudo procesar el archivo.";
            include 'views/usuarios/.php';
        }
    }

    public function procesarMaestros() {
        if (isset($_FILES['archivo_excel']) && $_FILES['archivo_excel']['error'] === UPLOAD_ERR_OK) {
            
            $filas = $this->obtenerDatosDeArchivo($_FILES['archivo_excel']['tmp_name']);

            $exitos = 0; $errores = 0;

            foreach ($filas as $numFila => $fila) {
                if ($numFila == 1) continue; // Salta la fila 1 de Excel (Encabezados)
                $datos = [
                    'usuario'             => $fila['A'],
                    'password'            => $fila['B'],
                    'nombre'              => $fila['C'],
                    'apellidos'           => $fila['D'],
                    'correo'              => $fila['E'],
                    'tutor_identificador' => $fila['F'] ?? '' // Por si un maestro no es tutor
                ];

                $resultado = $this->modelo->registrarMaestro($datos);
                $resultado['status'] ? $exitos++ : $errores++;
            }

            $mensajeExito = "Carga de Maestros finalizada. Éxitos: $exitos | Errores: $errores.";
            include 'views/usuarios/.php'; 
        } else {
            $mensajeError = "No se pudo procesar el archivo.";
            include 'views/usuarios/.php';
        }
    }

    // ==========================================
    // FUNCIONES PARA CARGA INDIVIDUAL 
    // ==========================================

    
    public function guardarAlumno() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            
            $datos = [
                'usuario'        => trim($_POST['usuario']),
                'password'       => $_POST['password'], 
                'nombre'         => trim($_POST['nombre']),
                'apellidos'      => trim($_POST['apellidos']),
                'correo'         => trim($_POST['correo']),
                'matricula'      => trim($_POST['matricula']),
                'tutor_usuario'  => trim($_POST['tutor_usuario']),
                'carrera_nombre' => trim($_POST['carrera_nombre']),
                'semestre_num'   => (int)$_POST['semestre_num'],
                'sede_nombre'    => trim($_POST['sede_nombre'])
            ];

            $resultado = $this->modelo->registrarAlumno($datos);

            if ($resultado['status'] === true) {
                $mensajeExito = $resultado['msg'];
                include 'views/usuarios/importar_alumnos.php';
            } else {
                $mensajeError = $resultado['msg'];
                include 'views/usuarios/.php';
            }
        } else {
            include 'views/usuarios/.php';
        }
        
    }

    

  
    public function guardarTutor() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $datos = [
                'usuario'             => trim($_POST['usuario']),
                'password'            => $_POST['password'],
                'nombre'              => trim($_POST['nombre']),
                'apellidos'           => trim($_POST['apellidos']),
                'correo'              => trim($_POST['correo']),
                'coord_identificador' => trim($_POST['coord_identificador'])
            ];

            $resultado = $this->modelo->registrarTutor($datos);

            if ($resultado['status'] === true) {
                $mensajeExito = $resultado['msg'];
                include 'views/usuarios/.php';
            } else {
                $mensajeError = $resultado['msg'];
                include 'views/usuarios/.php';
            }
        }
    }

    
    public function guardarMaestro() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            
            $datos = [
                'usuario'             => trim($_POST['usuario']),
                'password'            => $_POST['password'],
                'nombre'              => trim($_POST['nombre']),
                'apellidos'           => trim($_POST['apellidos']),
                'correo'              => trim($_POST['correo']),
                'tutor_identificador' => trim($_POST['tutor_identificador'] ?? '') 
            ];

            $resultado = $this->modelo->registrarMaestro($datos);

            if ($resultado['status'] === true) {
                $mensajeExito = $resultado['msg'];
                include 'views/usuarios/.php';
            } else {
                $mensajeError = $resultado['msg'];
                include 'views/usuarios/.php';
            }
        } else {
            include 'views/usuarios/.php';
        }
    }


    public function procesarVinculacionAlumnos() {
        if (isset($_FILES['archivo_excel']) && $_FILES['archivo_excel']['error'] === UPLOAD_ERR_OK) {
            $rutaTemporal = $_FILES['archivo_excel']['tmp_name'];
            
            $filas = $this->obtenerDatosDeArchivo($rutaTemporal); 

            if (empty($filas)) {
                // Manejar el caso donde el archivo esté vacío
                return;
            }

            $exitos = 0; $errores = 0;

            foreach ($filas as $numFila => $fila) {
                 if ($numFila == 1) continue; 
                $matricula = $fila['A'];
                $claveMateria = $fila['B'];

                $resultado = $this->modelo->inscribirAlumnoMateria($matricula, $claveMateria);
                $resultado['status'] ? $exitos++ : $errores++;
            }

            $mensajeExito = "Inscripción masiva finalizada. Éxitos: $exitos | Errores: $errores.";
            include 'views/usuarios/.php'; 
        }
    }

    public function procesarVinculacionMaestros() {
        if (isset($_FILES['archivo_excel']) && $_FILES['archivo_excel']['error'] === UPLOAD_ERR_OK) {
            $rutaTemporal = $_FILES['archivo_excel']['tmp_name'];
            
            $filas = $this->obtenerDatosDeArchivo($rutaTemporal); 

            if (empty($filas)) {
                // Manejar el caso donde el archivo esté vacío
                return;
            }

            $exitos = 0; $errores = 0;

            foreach ($filas as $numFila => $fila) {
                 if ($numFila == 1) continue; 
                $usuarioMaestro = $fila['A'];
                $claveMateria = $fila['B'];

                $resultado = $this->modelo->asignarMateriaMaestro($usuarioMaestro, $claveMateria);
                $resultado['status'] ? $exitos++ : $errores++;
            }

            $mensajeExito = "Asignación masiva de materias a maestros finalizada. Éxitos: $exitos | Errores: $errores.";
            include 'views/usuarios/.php'; 
        }
    }

    
    public function vincularMaestroMateria() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $usuarioMaestro = trim($_POST['usuario_maestro']);
            $claveMateria = trim($_POST['clave_materia']);

            $resultado = $this->modelo->asignarMateriaMaestro($usuarioMaestro, $claveMateria);

            if ($resultado['status'] === true) {
                $mensajeExito = $resultado['msg'];
                include 'views/usuarios/.php'; 
            } else {
                $mensajeError = $resultado['msg'];
                include 'views/usuarios/.php';
            }
        } else {
            include 'views/usuarios/.php';
        }
    }

    
    public function vincularAlumnoMateria() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $matricula = trim($_POST['matricula']);
            $claveMateria = trim($_POST['clave_materia']);

            $resultado = $this->modelo->inscribirAlumnoMateria($matricula, $claveMateria);

            if ($resultado['status'] === true) {
                $mensajeExito = $resultado['msg'];
                include 'views/usuarios/.php';
            } else {
                $mensajeError = $resultado['msg'];
                include 'views/usuarios/.php';
            }
        } else {
            include 'views/usuarios/.php';
        }
    }


 /**
 * Función auxiliar para convertir Excel/CSV en un arreglo de datos
 */
public function obtenerDatosDeArchivo($rutaTemporal) {
    // 1. Cargar el autoloader de la librería
    // 'vendor/autoload.php'
    

    try {
        // 2. Detectar si es .xlsx, .xls o .csv y cargarlo 
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($rutaTemporal);
        $hoja = $spreadsheet->getActiveSheet();
        
        // 3. Convertir la hoja activa en un arreglo asociativo por columnas (A, B, C...)
        $datos = [];
        foreach ($hoja->getRowIterator() as $fila) {
            $numFila = $fila->getRowIndex();
            $celdas = $fila->getCellIterator();
            $celdas->setIterateOnlyExistingCells(false); // Leer incluso celdas vacías
            
            foreach ($celdas as $celda) {
                $columna = $celda->getColumn(); // Retorna 'A', 'B', 'C', etc.
                $datos[$numFila][$columna] = $celda->getCalculatedValue();
            }
        }
        return $datos;
    } catch (Exception $e) {
        // error (archivo dañado, formato incompatible), retornamos vacío
        return [];
    }
}


}
?>