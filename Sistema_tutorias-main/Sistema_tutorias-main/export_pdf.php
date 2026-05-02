<?php
/**
 * Inicio de sesion
 */
session_start();

/**
 * Autoload de Dompdf
 */
require 'librerias/dompdf/autoload.inc.php';

use Dompdf\Dompdf;

/**
 * Validar que venga el id de canalizacion
 */
if (!isset($_GET['id'])) die('Canalizacion no valida');

/**
 * Id de la canalizacion a exportar
 * 
 * @var int
 */
$id = (int)$_GET['id'];

/**
 * Incluir conexion a la base de datos
 */
include 'config/conexiondb.php';

/**
 * Conexion a la base de datos
 * 
 * @var PDO
 */
$db = (new conectar())->conexion;

/**
 * Obtener datos de la canalizacion y del alumno relacionado
 */
$stmt = $db->prepare("
    SELECT c.id_canalizacion, c.fecha, c.motivo, c.estatus,
           u.nombre, u.apellidos, a.matricula, a.id_carrera AS carrera, a.id_semestre AS semestre
    FROM canalizaciones c
    INNER JOIN alumno a ON a.id_alumno = c.id_alumno
    INNER JOIN usuarios u ON u.id = a.id_usuario
    WHERE c.id_canalizacion = ?
");
$stmt->execute([$id]);

/**
 * Datos de la canalizacion
 * 
 * @var array
 */
$canalizacion = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$canalizacion) die('Canalizacion no encontrada');

/**
 * Obtener respuestas del formulario de la canalizacion
 * 
 * @var array
 */
$stmt = $db->prepare("
    SELECT seccion, pregunta_key, respuesta 
    FROM respuestas_formulario 
    WHERE id_canalizacion = ?
");
$stmt->execute([$id]);

$respuestas = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $respuestas[$row['seccion']][$row['pregunta_key']] = $row['respuesta'];
}

/**
 * Crear contenido HTML para el PDF
 * 
 * @var string
 */
$html = '<h2>Canalizacion N° '.$canalizacion['id_canalizacion'].'</h2>';
$html .= '<p><strong>Alumno:</strong> '.$canalizacion['nombre'].' '.$canalizacion['apellidos'].'</p>';
$html .= '<p><strong>Matricula:</strong> '.$canalizacion['matricula'].'</p>';
$html .= '<p><strong>Carrera:</strong> '.$canalizacion['carrera'].'</p>';
$html .= '<p><strong>Semestre:</strong> '.$canalizacion['semestre'].'</p>';
$html .= '<p><strong>Fecha:</strong> '.$canalizacion['fecha'].'</p>';
$html .= '<p><strong>Motivo:</strong> '.$canalizacion['motivo'].'</p>';
$html .= '<p><strong>Estatus:</strong> '.$canalizacion['estatus'].'</p>';

/**
 * Agregar secciones con sus respectivas respuestas
 */
foreach (['maestro','tutor','coordinador'] as $seccion) {
    if(isset($respuestas[$seccion])) {
        $html .= '<h3>'.strtoupper($seccion).'</h3><ul>';
        foreach ($respuestas[$seccion] as $key => $valor) {
            $html .= '<li><strong>'.$key.':</strong> '.$valor.'</li>';
        }
        $html .= '</ul>';
    }
}

/**
 * Instanciar y generar PDF
 */
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4','portrait');
$dompdf->render();

/**
 * Descargar PDF con nombre especifico
 */
$dompdf->stream("canalizacion_".$id.".pdf", ["Attachment" => true]);
?>