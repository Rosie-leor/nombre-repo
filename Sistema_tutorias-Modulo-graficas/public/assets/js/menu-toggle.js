/**
 * ===========================================================
 * MENU-TOGGLE.JS
 * -----------------------------------------------------------
 * Script encargado de gestionar la interaccion del menu
 * desplegable dentro de la interfaz del sistema.
 * Permite mostrar u ocultar submenus cuando el usuario
 * hace clic sobre los elementos que contienen la clase
 * menu-toggle.
 * ===========================================================
 */

document.addEventListener('DOMContentLoaded', function() {

  /**
   * BUSQUEDA DE ELEMENTOS CON CLASE MENU-TOGGLE
   * -------------------------------------------------------
   * Se recorren todos los elementos que actuan como
   * controladores de submenus dentro del menu lateral.
   */
  document.querySelectorAll('.menu-toggle').forEach(function(toggle) {

    /**
     * EVENTO CLICK SOBRE EL ELEMENTO DEL MENU
     * -------------------------------------------------------
     * Controla la visualizacion del submenu asociado
     * al elemento seleccionado.
     */
    toggle.addEventListener('click', function(e) {

      /**
       * EVITA EL COMPORTAMIENTO POR DEFECTO DEL ENLACE
       */
      e.preventDefault();

      /**
       * OBTIENE EL SUBMENU ASOCIADO
       */
      const submenu = toggle.nextElementSibling;

      /**
       * CONTROL DE VISIBILIDAD DEL SUBMENU
       * ---------------------------------------------------
       * Si el submenu esta visible se oculta, de lo
       * contrario se muestra.
       */
      if (submenu && submenu.classList.contains('submenu')) {

        submenu.style.display = (submenu.style.display === 'block') ? 'none' : 'block';

      }

    });

  });

});