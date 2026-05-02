<!--
/**
 * Menu lateral del modulo maestro
 *
 * Define la estructura del menu de navegacion utilizado
 * en el panel principal del maestro dentro del Sistema_tutorias.
 *
 * Este menu permite acceder a las principales funciones
 * disponibles para el rol maestro como inicio, gestion
 * de alumnos asignados, canalizaciones, cambio de
 * contraseña y cierre de sesion.
 *
 * @package Views
 * @subpackage Maestro
 */
-->

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

  <!--
  /**
   * Cabecera del menu
   *
   * Contiene el titulo del sistema y el nombre
   * de la institucion.
   */
  -->
  <div class="p-3 menu-titulo-container" style="margin-top: 30px;">
    <!-- Titulo principal del menu -->
    <span class="menu-titulo">Tutorías</span>
    <!-- Subtitulo de la institucion -->
    <span class="menu-subtitulo">ITSAT</span>
  </div>

  <!--
  /**
   * Lista principal de navegacion
   *
   * Contiene todas las opciones disponibles
   * para el usuario con rol maestro.
   */
  -->
  <ul class="nav flex-column">

    <!--
    /**
     * Opcion inicio
     *
     * Redirige al dashboard principal
     * del maestro.
     */
    -->
    <li class="nav-item mt-4">
      <a href="index.php?m=maestro&a=index"
         class="nav-link <?php if(!empty($_GET['a']) && $_GET['a']=='index') echo 'active'; ?>">
        <!-- Icono de home -->
        <i class='bx bx-home bx-sm me-2'></i>Inicio
      </a>
    </li>

    <!--
    /**
     * Seccion mis alumnos
     *
     * Permite visualizar el listado de alumnos
     * asignados al maestro dentro del sistema.
     */
    -->
    <li class="nav-item mt-3">
      <a href="?m=maestro&a=mis_alumnos" 
         class="nav-link <?php if(isset($_GET['a']) && $_GET['a']=='mis_alumnos') echo 'active'; ?>">
        <!-- Icono de usuario -->
        <i class='bx bx-user me-2'></i>Mis Alumnos
      </a>
    </li>

    <!--
    /**
     * Seccion canalizaciones
     *
     * Permite al maestro visualizar y gestionar
     * las canalizaciones generadas para los
     * alumnos.
     */
    -->
    <li class="nav-item mt-3">
      <a href="?m=maestro&a=canalizaciones" 
         class="nav-link <?php if(isset($_GET['a']) && $_GET['a']=='canalizaciones') echo 'active'; ?>">
        <!-- Icono de libro/notificacion de canalizaciones -->
        <i class='bx bx-book-alt me-2'></i>Canalizaciones
      </a>
    </li>

    <!--
    /**
     * Opcion cambiar contraseña
     *
     * Permite al usuario actualizar
     * su contraseña de acceso al sistema.
     */
    -->
    <li class="nav-item mt-3">
      <a href="index.php?m=usuarios&a=cambiarPassword"
         class="nav-link <?php if(!empty($_GET['a']) && $_GET['a']=='cambiarPassword') echo 'active'; ?>">
        <div class="inner-pass">
          <!-- Icono de llave -->
          <i class='bx bx-key bx-sm'></i>
          <!-- Texto dividido en dos lineas -->
          <div class="text-pass">
            <span class="titulo-cambiar">Cambiar</span>
            <span class="titulo-contrasena">contraseña</span>
          </div>
        </div>
      </a>
    </li>

    <!--
    /**
     * Opcion cerrar sesion
     *
     * Finaliza la sesion del usuario
     * y redirige al sistema de login.
     */
    -->
    <li class="nav-item mt-3">
      <a href="/Sistema_tutorias/mod/login_out.php" class="nav-link text-danger">
        <!-- Icono de apagado -->
        <i class='bx bx-power-off me-2'></i> Cerrar sesión
      </a>
    </li>

  </ul>
</aside>