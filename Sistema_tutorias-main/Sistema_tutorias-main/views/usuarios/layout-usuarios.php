<?php
/**
 * ===========================================================
 * @file layout-usuarios.php
 * -----------------------------------------------------------
 * Layout general utilizado para cargar las vistas del sistema
 * dependiendo del tipo de usuario autenticado.
 *
 * Este layout es responsable de:
 * - Cargar las librerias CSS necesarias
 * - Determinar el menu segun el rol del usuario
 * - Mostrar el encabezado del dashboard
 * - Cargar la vista dinamica correspondiente
 * - Incluir el footer global del sistema
 *
 * @var string $section_view Ruta de la vista que sera cargada
 * dinamicamente dentro del layout
 * ===========================================================
 */
?>

<!DOCTYPE html>
<html lang="es">
<head>

  <?php
  /**
   * CONFIGURACION DEL DOCUMENTO
   * Define codificacion de caracteres y configuracion
   * para dispositivos moviles.
   */
  ?>

  <!-- Configuracion basica del documento -->
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ITSAT - Tutorías</title>

  <?php
  /**
   * LIBRERIAS EXTERNAS
   * Se cargan frameworks y bibliotecas necesarias
   * para estilos y componentes visuales.
   */
  ?>

  <!-- Enlaces a librerias externas (Bootstrap y Boxicons) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

  <?php
  /**
   * HOJA DE ESTILOS DEL SISTEMA
   * Archivo CSS principal utilizado para el layout
   * de los usuarios del sistema.
   */
  ?>

  <!-- Hoja de estilos propia del sistema -->
  <link rel="stylesheet" href="public/assets/css/layout-alumno.css">
</head>
<body>

  <?php
  /**
   * MENU DINAMICO
   * Se determina que menu mostrar dependiendo
   * del tipo de usuario almacenado en la sesion.
   */
  ?>

  <!-- MENÚ DINÁMICO SEGUN TIPO DE USUARIO -->
  <?php
  // Se obtiene el tipo de usuario desde la sesion
  $usuario = $_SESSION['tipo_usuario'] ?? '';

  /**
   * SELECCION DEL MENU
   * Se carga el menu correspondiente al rol
   * del usuario autenticado.
   */

  // Se carga el menu correspondiente segun el rol del usuario
  switch ($usuario) {
      case 'alumno':
          include __DIR__ . '/../../mod/menu_alumno.php';
          break;

      case 'maestro':
          include __DIR__ . '/../../mod/menu_maestro.php';
          break;

      case 'coordinador':
          include __DIR__ . '/../../mod/menu_coordinador.php';
          break;

      case 'tutor':
          include __DIR__ . '/../../mod/menu_tutor.php';
          break;

      default:
          echo "<p class='text-danger'>Tipo de usuario no reconocido</p>";
          break;
  }
  ?>

  <?php
  /**
   * CONTENEDOR PRINCIPAL
   * Agrupa todo el contenido visible del sistema
   * despues del menu lateral.
   */
  ?>

  <!--CONTENIDO PRINCIPAL-->
  <div class="main-content" id="mainContent">

      <?php
      /**
       * ENCABEZADO DEL DASHBOARD
       * Muestra el logo institucional y un mensaje
       * de bienvenida personalizado con el nombre
       * del usuario autenticado.
       */
      ?>

      <!-- Encabezado del dashboard -->
      <div class="dashboard-header mb-4">
        <div class="header-box bg-white shadow-sm rounded p-3 d-flex align-items-center" style="width: 100%;">

          <!-- Logo de la institucion -->
          <img src="/SISTEMA_TUTORIAS/public/assets/img/itsat.png" alt="Logo ITSAT" class="logo-login me-3">

          <!-- Mensaje de bienvenida con el nombre del usuario -->
          <h2 class="m-0 text-dark">
            Bienvenido a la comunidad, 
            <?= isset($_SESSION['nombre_usuario']) ? htmlspecialchars($_SESSION['nombre_usuario']) : 'Usuario'; ?>!
          </h2>
        </div>
      </div>

      <?php
      /**
       * CONTENIDO DINAMICO
       * Aqui se carga la vista correspondiente
       * enviada desde el controlador.
       */
      ?>

      <!-- Area donde se cargan las vistas dinamicas -->
      <div class="section-content text-center p-4">
        <?php 
          if (isset($section_view)) {
              include $section_view; 
          }
        ?>
      </div>
  </div>

  <?php
  /**
   * FOOTER GLOBAL
   * Se incluye el pie de pagina comun utilizado
   * en todo el sistema.
   */
  ?>

  <!-- FOOTER GLOBAL -->
  <?php include_once __DIR__ . '/../../mod/footer.php'; ?>

  <?php
  /**
   * SCRIPTS JAVASCRIPT
   * Libreria necesaria para el funcionamiento
   * de componentes interactivos de Bootstrap.
   */
  ?>

  <!-- Scripts de Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  
</body>
</html>