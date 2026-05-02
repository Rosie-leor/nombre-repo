<?php
/**
 * ===========================================================
 * @file layout-maestro-view.php
 * -----------------------------------------------------------
 * Layout principal utilizado en el modulo maestro del
 * sistema de SISTEMA_TUTORIAS.
 *
 * Este archivo define la estructura general de la interfaz:
 * - Carga de estilos y librerias externas
 * - Inclusion del menu lateral del maestro
 * - Encabezado con mensaje de bienvenida
 * - Contenedor donde se cargan las vistas dinamicas
 * - Pie de pagina comun del sistema
 *
 * @var string $section_view Vista dinamica que sera cargada
 * @var array $_SESSION Informacion del usuario autenticado
 * ===========================================================
 */
?>

<!DOCTYPE html>
<html lang="es">
<head>

  <?php
  /**
   * CONFIGURACION DE META DATOS
   * Define el tipo de codificacion y el comportamiento
   * responsivo del diseño en dispositivos moviles.
   */
  ?>

  <!-- define el tipo de codificacion de caracteres -->
  <meta charset="UTF-8">

  <!-- hace que el diseño adaptable a dispositivos moviles -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <?php
  /**
   * TITULO DE LA APLICACION
   * Texto mostrado en la pestaña del navegador.
   */
  ?>

  <!-- titulo que aparece en la pestaña del navegador -->
  <title>ITSAT - Tutorías</title>

  <?php
  /**
   * LIBRERIAS Y ESTILOS EXTERNOS
   * Se cargan frameworks y librerias utilizadas
   * para la interfaz grafica del sistema.
   */
  ?>

  <!-- hoja de estilos de bootstrap para diseño responsivo -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- iconos de boxicons para botones y menus -->
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

  <!-- iconos de font awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

  <!-- estilos de datatables para tablas dinamicas -->
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

  <?php
  /**
   * ESTILOS PERSONALIZADOS
   * Archivo CSS propio utilizado para el diseño
   * del layout del modulo maestro.
   */
  ?>

  <!-- hoja de estilos personalizada del layout del alumno -->
  <link rel="stylesheet" href="public/assets/css/layout-maestro.css">

</head>

<body>

  <?php
  /**
   * MENU LATERAL DEL MAESTRO
   * Se incluye el menu de navegacion principal
   * correspondiente al rol maestro.
   */
  ?>

  <!-- incluye el menu lateral del maestro -->
  <?php include __DIR__ . '/../../mod/menu_maestro.php'; ?>

  <?php
  /**
   * CONTENEDOR PRINCIPAL
   * Area donde se muestra el contenido dinamico
   * del sistema segun la vista cargada.
   */
  ?>

  <!-- contenedor principal donde se muestra el contenido dinamico -->
  <div class="main-content" id="mainContent">

      <?php
      /**
       * ENCABEZADO DEL DASHBOARD
       * Contiene el logo institucional y el mensaje
       * de bienvenida personalizado para el usuario.
       */
      ?>

      <!-- encabezado del dashboard con mensaje de bienvenida -->
      <div class="dashboard-header mb-4">
        <div class="header-box bg-white shadow-sm rounded p-3 d-flex align-items-center" style="width: 100%;">
          
          <?php
          /**
           * LOGO INSTITUCIONAL
           * Imagen representativa del instituto.
           */
          ?>

          <!-- logo de la institucion -->
          <img src="/SISTEMA_TUTORIAS/public/assets/img/itsat.png" alt="Logo ITSAT" class="logo-login me-3">

          <?php
          /**
           * MENSAJE DE BIENVENIDA
           * Muestra el nombre del usuario autenticado
           * almacenado en la variable de sesion.
           */
          ?>

          <!-- mensaje personalizado con el nombre del maestro -->
          <h2 class="m-0 text-dark">
            Bienvenido a la comunidad maestro/a, <?php echo $_SESSION['nombre_usuario'] ?? 'Usuario'; ?>!
          </h2>

        </div>
      </div>

      <?php
      /**
       * SECCION DE CONTENIDO DINAMICO
       * Aqui se cargan las vistas segun el controlador
       * y la accion ejecutada en el sistema.
       */
      ?>

      <!-- seccion donde se cargan las vistas dinamicas -->
      <div class="section-content p-4">
        <?php 
          // si existe una vista asignada, se incluye aqui
          if(isset($section_view)) include $section_view; 
        ?>
      </div>

  </div>

  <?php
  /**
   * PIE DE PAGINA DEL SISTEMA
   * Archivo compartido por todos los modulos.
   */
  ?>

  <!-- incluye el pie de pagina -->
  <?php include_once __DIR__ . '/../../mod/footer.php'; ?>

  <?php
  /**
   * LIBRERIAS JAVASCRIPT
   * Se cargan scripts necesarios para bootstrap
   * y funcionamiento de tablas dinamicas.
   */
  ?>

  <!-- libreria jquery necesaria para bootstrap y datatables -->
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

  <!-- scripts de bootstrap para componentes interactivos -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- librerias de datatables para manejo de tablas -->
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

</body>
</html>
