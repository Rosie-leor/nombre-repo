<!--
/**
 * Scripts principales del sistema
 *
 * Este archivo incluye todas las dependencias JavaScript
 * necesarias para el funcionamiento de la interfaz del
 * sistema de tutorias.
 *
 * Se cargan librerias base como jQuery y Bootstrap,
 * utilidades de interfaz como Perfect Scrollbar y
 * scripts propios del sistema.
 *
 * @package Views
 * @subpackage Layout
 */
-->

<!--
/**
 * Construccion del bundle principal de scripts
 *
 * Esta seccion agrupa las librerias fundamentales
 * utilizadas por la interfaz del sistema.
 */
-->
<!-- build:js assets/vendor/js/core.js -->

<!--
/**
 * jQuery
 *
 * Libreria base utilizada para manipulacion del DOM,
 * manejo de eventos y ejecucion de peticiones AJAX.
 */
-->
<script src="assets/vendor/libs/jquery/jquery.js"></script>

<!--
/**
 * Popper.js
 *
 * Libreria requerida por Bootstrap para el manejo
 * de componentes interactivos como tooltips y popovers.
 */
-->
<script src="assets/vendor/libs/popper/popper.js"></script>

<!--
/**
 * Bootstrap JavaScript
 *
 * Proporciona funcionalidades interactivas como
 * modales, menus desplegables, collapse y otros
 * componentes dinamicos de la interfaz.
 */
-->
<script src="assets/vendor/js/bootstrap.js"></script>

<!--
/**
 * Perfect Scrollbar
 *
 * Plugin que permite mejorar y personalizar
 * la apariencia y comportamiento de las
 * barras de desplazamiento en contenedores.
 */
-->
<script src="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

<!--
/**
 * Menu.js
 *
 * Script encargado del comportamiento del menu lateral,
 * incluyendo apertura, cierre de submenus y adaptacion
 * responsiva de la navegacion.
 */
-->
<script src="assets/vendor/js/menu.js"></script>
<!-- endbuild -->

<!--
/**
 * Script principal del sistema
 *
 * Contiene la logica general de la interfaz
 * y configuraciones globales de la aplicacion.
 */
-->
<script src="assets/js/main.js"></script>

<!--
/**
 * Control de popovers
 *
 * Implementa la logica necesaria para mostrar
 * y gestionar popovers dentro de la interfaz.
 */
-->
<script src="assets/js/ui-popover.js"></script>


<!--
/**
 * Script externo de GitHub Buttons
 *
 * Se carga de forma asincronica y diferida
 * para evitar bloquear la carga principal
 * de la pagina.
 */
-->
<script async defer src="https://buttons.github.io/buttons.js"></script>