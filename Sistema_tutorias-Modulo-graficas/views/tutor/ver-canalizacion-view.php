<?php
/**
 * ===========================================================
 * @file ver-canalizacion-view.php
 * -----------------------------------------------------------
 * Vista utilizada para mostrar el detalle de una canalizacion
 * registrada dentro del sistema de SISTEMA_TUTORIAS.
 *
 * La vista presenta informacion del alumno, materia,
 * maestro responsable, fecha, motivo y estatus de la
 * canalizacion. Tambien permite visualizar un documento
 * adjunto si existe.
 *
 * @var array $can Informacion completa de la canalizacion
 * ===========================================================
 */

/**
 * VALIDACION DE DATOS
 * Se verifica si existe informacion de la canalizacion.
 * En caso contrario se muestra un mensaje de advertencia
 * y se detiene la ejecucion de la vista.
 */

// Si no hay informacion de la canalizacion, mostrar mensaje y salir
if (!isset($can) || !$can) {
    echo '<div class="alert alert-warning">No hay informacion.</div>';
    return;
}
?>

<?php
/**
 * CONTENEDOR PRINCIPAL
 * Agrupa toda la informacion relacionada con
 * el detalle de la canalizacion seleccionada.
 */
?>

<!-- Contenedor principal de la vista -->
<div class="expediente-wrapper">
  
  <?php
  /**
   * TITULO DE LA SECCION
   * Encabezado principal que indica que se
   * muestra el detalle de la canalizacion.
   */
  ?>

  <!-- Titulo de la seccion -->
  <h2 class="mb-4">Detalle de canalización</h2>

  <div class="card">
    <div class="card-body">

      <?php
      /**
       * INFORMACION DEL ALUMNO
       * Muestra