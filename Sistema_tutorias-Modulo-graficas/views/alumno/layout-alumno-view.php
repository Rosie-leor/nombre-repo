<?php
/**
 * ===========================================================
 * @file layout-alumno-view.php
 * -----------------------------------------------------------
 * Layout principal del modulo alumno dentro del sistema
 * de SISTEMA_TUTORIAS. Este archivo define la estructura general
 * de la interfaz utilizada por los alumnos.
 *
 * Incluye los siguientes componentes:
 * - Menu lateral de navegacion
 * - Encabezado superior con bienvenida y notificaciones
 * - Contenedor de contenido dinamico
 * - Pie de pagina del sistema
 *
 * La vista que se muestra en el area principal se carga
 * dinamicamente mediante la variable $section_view
 * enviada desde el controlador correspondiente.
 *
 * @var string $section_view Ruta de la vista que sera cargada
 * @var string $_SESSION['nombre_usuario'] Nombre del usuario autenticado
 * ===========================================================
 */
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <?php
  /**
   * -----------------------------------------------------------
   * CONFIGURACION RESPONSIVE
   * -----------------------------------------------------------
   * Permite que la interfaz se adapte correctamente a
   * dispositivos moviles como celulares y tablets.
   */
  ?>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>ITSAT - Tutorías</title>
<?php
  /**
   * -----------------------------------------------------------
   * BOOTSTRAP
   * -----------------------------------------------------------
   * Framework utilizado para estilos, componentes y
   * estructura responsiva del sistema.
   */
  ?>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<?php
  /**
   * -----------------------------------------------------------
   * BOXICONS
   * -----------------------------------------------------------
   * Libreria de iconos utilizada para elementos visuales
   * como el icono de notificaciones.
   */
  ?>
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
<?php
  /**
   * -----------------------------------------------------------
   * HOJA DE ESTILOS DEL LAYOUT
   * -----------------------------------------------------------
   * Archivo CSS personalizado que contiene los estilos
   * especificos para el layout del modulo alumno.
   */
  ?>
 <link rel="stylesheet" href="/SISTEMA_TUTORIAS/public/assets/css/layout-alumno.css">

</head>
<body>
<?php
  /**
   * -----------------------------------------------------------
   * MENU LATERAL DEL ALUMNO
   * -----------------------------------------------------------
   * Se incluye el archivo que contiene el menu de
   * navegacion lateral del sistema.
   */
  ?>
  <?php include __DIR__ . '/../../mod/menu_alumno.php'; ?>

  <div class="main-content" id="mainContent">
<?php
    /**
     * -----------------------------------------------------------
     * ENCABEZADO SUPERIOR DEL DASHBOARD
     * -----------------------------------------------------------
     * Contiene el logo institucional, mensaje de bienvenida
     * y el sistema de notificaciones del usuario.
     */
    ?>
    <div class="dashboard-header mb-4">
      <div class="header-box bg-white shadow-sm rounded p-3 d-flex justify-content-between align-items-center w-100">
<?php
        /**
         * -----------------------------------------------------------
         * SECCION IZQUIERDA DEL HEADER
         * -----------------------------------------------------------
         * Muestra el logo institucional y el mensaje de bienvenida
         * con el nombre del usuario autenticado.
         */
        ?>
        <div class="d-flex align-items-center">
          <img src="/SISTEMA_TUTORIAS/public/assets/img/itsat.png"
               alt="Logo ITSAT"
               class="logo-login me-3">
         <?php
          /**
           * Muestra el nombre del usuario almacenado en la sesion
           */
          ?>
          <h2 class="m-0 text-dark">
            Bienvenido a la comunidad alumno/a,
            <?= $_SESSION['nombre_usuario'] ?? 'Usuario'; ?> !
          </h2>
        </div>
         <?php
        /**
         * -----------------------------------------------------------
         * SECCION DERECHA DEL HEADER
         * -----------------------------------------------------------
         * Contiene el icono de notificaciones y el listado
         * desplegable de mensajes del sistema.
         */
        ?>
        
        <div class="dropdown">
        <?php
          /**
           * ICONO DE CAMPANA PARA NOTIFICACIONES
           */
          ?>
          <i class='bx bx-bell fs-3 position-relative'
             id="btnNotificaciones"
             data-bs-toggle="dropdown"
             aria-expanded="false"
             style="cursor:pointer">
            <?php
            /**
             * CONTADOR DE NOTIFICACIONES NO LEIDAS
             */
            ?>
            <span id="contadorNotificaciones"
                  class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                  style="font-size: 0.65rem; display:none;">
            </span>
          </i>
           <?php
          /**
           * LISTA DESPLEGABLE DE NOTIFICACIONES
           */
          ?>
          <ul class="dropdown-menu dropdown-menu-end shadow p-2"
              id="listaNotificaciones"
              style="width: 320px; max-height: 300px; overflow-y: auto;">
          </ul>
        </div>

      </div>
    </div>
<?php
    /**
     * -----------------------------------------------------------
     * CONTENIDO PRINCIPAL DINAMICO
     * -----------------------------------------------------------
     * En esta seccion se carga la vista correspondiente
     * segun la accion solicitada por el usuario.
     */
    ?>
    <div class="section-content text-center p-4">
      <!-- Aquí se carga la vista correspondiente según la acción -->
      <?php if (!empty($section_view)) include $section_view; ?>
    </div>

  </div>
<?php
  /**
   * -----------------------------------------------------------
   * PIE DE PAGINA DEL SISTEMA
   * -----------------------------------------------------------
   * Se incluye el archivo que contiene el footer
   * institucional del sistema.
   */
  ?>
  <?php include_once __DIR__ . '/../../mod/footer.php'; ?>
<?php
  /**
   * -----------------------------------------------------------
   * BOOTSTRAP JAVASCRIPT
   * -----------------------------------------------------------
   * Necesario para el funcionamiento de componentes
   * interactivos como dropdowns y menus.
   */
  ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php
  /**
   * -----------------------------------------------------------
   * SCRIPT DE NOTIFICACIONES
   * -----------------------------------------------------------
   * Archivo JavaScript encargado de cargar, mostrar y
   * actualizar las notificaciones del usuario.
   */
  ?>
  <script src="public/assets/js/notificaciones.js"></script>
</body>
</html>