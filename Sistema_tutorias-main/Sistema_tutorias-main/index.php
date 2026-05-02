<?php
/**
 * ===========================================================
 * @file index.php
 * -----------------------------------------------------------
 * Punto de entrada principal del sistema de SISTEMA_TUTORIAS.
 *
 * Este archivo funciona como Front Controller dentro
 * de la arquitectura MVC del sistema.
 *
 * Responsabilidades principales:
 * - Iniciar la sesion del usuario
 * - Cargar la conexion a la base de datos
 * - Obtener el modulo y accion desde la URL
 * - Cargar dinamicamente el controlador solicitado
 * - Ejecutar la accion correspondiente
 * - Manejar respuestas JSON para peticiones AJAX
 * - Gestionar errores cuando no existe el controlador
 *   o la accion solicitada
 *
 * Parametros esperados en la URL:
 * - m : modulo o controlador
 * - a : accion o metodo del controlador
 *
 * Ejemplo de uso:
 * index.php?m=maestro&a=mis_alumnos
 * ===========================================================
 */

/**
 * INICIO DE SESION
 * Se inicia la sesion del usuario si aun no
 * existe una sesion activa.
 */

// Iniciar sesion si no esta activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * CONFIGURACION DE ERRORES
 * Se habilita la visualizacion de errores
 * durante el desarrollo del sistema.
 */

// Activar errores para desarrollo
error_reporting(E_ALL);
ini_set('display_errors', 1);

/**
 * CONEXION A BASE DE DATOS
 * Se incluye el archivo encargado de
 * establecer la conexion con la base
 * de datos del sistema.
 */

// Incluir conexion a base de datos
include_once 'config/conexiondb.php';

/**
 * OBTENCION DE PARAMETROS
 * Se obtienen los parametros enviados
 * mediante la URL para determinar el
 * modulo y la accion a ejecutar.
 */

// Obtener modulo y accion desde URL
$module = $_GET['m'] ?? '';  
$action = $_GET['a'] ?? '';  

/**
 * MODULO POR DEFECTO
 * Si no se especifica un modulo en la URL,
 * se utiliza el controlador de usuarios.
 */

// Caso por defecto: sin modulo definido
if (empty($module)) {
    include_once 'controllers/usuarios-controller.php';
    $controller = new usuarios_controller();

    /**
     * EJECUCION DE ACCION
     * Se verifica si existe la accion solicitada
     * dentro del controlador.
     */

    // Si se indica una accion valida, ejecutarla
    if (!empty($action) && method_exists($controller, $action)) {
        $controller->$action();
    } else {
        /**
         * ACCION POR DEFECTO
         * Si no se especifica una accion valida
         * se ejecuta el metodo index del controlador.
         */

        // Si no hay accion, mostrar index por defecto
        $controller->index();
    }

} else {
   
    /**
     * CARGA DINAMICA DEL CONTROLADOR
     * Se construye la ruta del archivo
     * y el nombre de la clase del controlador
     * segun el modulo solicitado.
     */

    // Cargar dinamicamente un modulo especifico
    $controllerFile  = "controllers/{$module}-controller.php";
    $controllerClass = "{$module}_controller";

    /**
     * VERIFICACION DEL ARCHIVO
     * Se valida que el archivo del controlador exista
     * antes de intentar cargarlo.
     */

    // Verificar si el archivo del controller existe
    if (file_exists($controllerFile)) {
        include_once $controllerFile;

        /**
         * VERIFICACION DE LA CLASE
         * Se comprueba que la clase del controlador
         * exista dentro del archivo cargado.
         */

        // Verificar si la clase del controller existe
        if (class_exists($controllerClass)) {
            $controller = new $controllerClass();

            /**
             * EJECUCION DE ACCION
             * Se ejecuta el metodo solicitado
             * si existe dentro del controlador.
             */

            // Ejecutar accion si existe
            if (!empty($action) && method_exists($controller, $action)) {
                $resultado = $controller->$action();

                /**
                 * RESPUESTA PARA AJAX
                 * Si la accion devuelve un array u objeto,
                 * se convierte automaticamente a JSON.
                 */

                // Si la accion retorna un array u objeto, devolver JSON (para AJAX)
                if (is_array($resultado) || is_object($resultado)) {
                    header('Content-Type: application/json');
                    echo json_encode($resultado);
                    exit;
                }

            } else {

                /**
                 * ACCION POR DEFECTO DEL CONTROLADOR
                 * Si no existe la accion solicitada,
                 * se ejecuta el metodo index.
                 */

                // Si no hay accion valida, mostrar index del controller
                $controller->index();
            }

        } else {

            /**
             * ERROR DE CLASE
             * Se genera un error si la clase del
             * controlador no existe.
             */

            die("Error: La clase <strong>$controllerClass</strong> no existe");
        }

    } else {

        /**
         * ERROR 404
         * Se devuelve un error cuando el archivo
         * del controlador solicitado no existe.
         */

        // Archivo de controller no encontrado
        http_response_code(404);
        die("Error 404: No se encontró el controller <strong>$controllerFile</strong>");
    }
}
?>