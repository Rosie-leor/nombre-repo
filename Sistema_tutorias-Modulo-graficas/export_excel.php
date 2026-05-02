<?php
/**
 * export_excel.php
 *
 * Script encargado de generar y descargar un archivo Excel
 * con la informacion de una canalizacion especifica.
 *
 * El archivo se genera en formato XLS utilizando una tabla HTML
 * que incluye los datos generales del maestro, acciones del tutor
 * y evaluacion del coordinador.
 *
 * 
 * 
 * @package Canalizaciones
 */

/**
 * Verifica que exista el parametro id en la URL.
 * Si no existe se detiene la ejecucion del script.
 */
if (!isset($_GET['id'])) {
    die('Canalización no válida');
}

/**
 * Obtiene el id de la canalizacion desde la URL
 * y lo convierte a entero por seguridad.
 *
 * @var int $id Identificador de la canalizacion
 */
$id = (int)$_GET['id'];

/**
 * Incluye el modelo encargado de manejar los datos
 * del formulario de canalizacion.
 */
include_once 'models/formulario-model.php';

/**
 * Instancia del modelo de formulario.
 *
 * @var formulario_model $model
 */
$model = new formulario_model();

/**
 * Obtiene los datos de la canalizacion seleccionada.
 *
 * @var array $canalizacion
 */
$canalizacion = $model->getCanalizacionById($id);

/**
 * Obtiene todas las respuestas asociadas a la canalizacion.
 *
 * @var array $respuestas
 */
$respuestas = $model->getRespuestasByCanalizacion($id);

/**
 * Define el nombre del archivo Excel que se descargara.
 *
 * @var string $filename
 */
$filename = "canalizacion_{$id}.xls";

/**
 * Encabezados HTTP necesarios para forzar la descarga
 * del archivo Excel en el navegador.
 */
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Pragma: no-cache");
header("Expires: 0");

/**
 * Genera la tabla HTML que sera interpretada por Excel.
 */
echo "<table border='1'>";
echo "<tr><th colspan='2'>DATOS GENERALES – MAESTRO</th></tr>";
echo "<tr><td>Nombre del tutor</td><td>{$respuestas['maestro']['nombre_tutor']}</td></tr>";
echo "<tr><td>Fecha</td><td>{$respuestas['maestro']['fecha']}</td></tr>";
echo "<tr><td>Carrera</td><td>{$respuestas['maestro']['carrera']}</td></tr>";
echo "<tr><td>Plan de estudios</td><td>{$respuestas['maestro']['plan_estudios']}</td></tr>";
echo "<tr><td>Semestre</td><td>{$respuestas['maestro']['semestre']}</td></tr>";
echo "<tr><td>Tipo de alumno</td><td>{$respuestas['maestro']['tipo_alumno']}</td></tr>";
echo "<tr><td>Tipo de tutoria</td><td>{$respuestas['maestro']['tipo_tutoria']}</td></tr>";
echo "<tr><td>Detalle grupal</td><td>{$respuestas['maestro']['grupal_detalle']}</td></tr>";
echo "<tr><td>Detalle individual</td><td>{$respuestas['maestro']['individual_detalle']}</td></tr>";
echo "<tr><td>Problematica</td><td>{$respuestas['maestro']['problematica']}</td></tr>";

echo "<tr><th colspan='2'>ACCIONES – TUTOR</th></tr>";
echo "<tr><td>Objetivos</td><td>{$respuestas['tutor']['objetivos']}</td></tr>";
echo "<tr><td>Acciones</td><td>{$respuestas['tutor']['acciones']}</td></tr>";
echo "<tr><td>Calendarizacion</td><td>{$respuestas['tutor']['calendarizacion']}</td></tr>";

echo "<tr><th colspan='2'>EVALUACION – COORDINADOR</th></tr>";
echo "<tr><td>Evaluacion</td><td>{$respuestas['coordinador']['evaluacion']}</td></tr>";

echo "</table>";
?>