<!--
/**
 * Menu lateral del modulo alumno
 *
 * Este archivo define la estructura del menu de navegacion vertical
 * utilizado dentro del panel del alumno en el Sistema_tutorias.
 *
 * El menu permite acceder a las diferentes secciones del sistema
 * disponibles para el rol de alumno, como datos academicos,
 * formularios, informacion del tutor y canalizaciones.
 *
 * Estructura del menu:
 * - Cabecera con nombre del sistema
 * - Lista de enlaces de navegacion
 * - Acceso a cambio de contraseña
 * - Opcion para cerrar sesion
 *
 * Cada enlace valida el parametro GET "a" para determinar si
 * la opcion se encuentra activa dentro del sistema.
 *
 * @package Views
 * @subpackage Alumno
 * @author Sistema Tutorías ITSAT
 */
-->

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

  <!--
  /**
   * Cabecera del menu
   *
   * Contiene el titulo principal del sistema y el nombre
   * de la institucion educativa.
   */
  -->
  <div class="p-3 menu-titulo-container" style="margin-top: 30px;">
    <!-- Titulo principal -->
    <span class="menu-titulo">Tutorías</span>
    <!-- Subtitulo de la institucion -->
    <span class="menu-subtitulo">ITSAT</span>
  </div>

  <!--
  /**
   * Lista principal de navegacion
   *
   * Contiene todas las opciones disponibles para el alumno
   * dentro del sistema.
   */
  -->
  <ul class="nav flex-column">

    <!--
    /**
     * Opcion de inicio
     *
     * Redirige al dashboard principal del alumno.
     */
    -->
    <li class="nav-item mt-4">
      <a href="index.php?m=alumno&a=index"
         class="nav-link <?php if(!empty($_GET['a']) && $_GET['a']=='index') echo 'active'; ?>">
        <!-- Icono de home -->
        <i class='bx bx-home bx-sm me-2'></i>Inicio
      </a>
    </li>

    <!--
    /**
     * Seccion de datos academicos
     *
     * Permite visualizar la informacion academica del alumno
     * registrada dentro del sistema.
     */
    -->
    <li class="nav-item mt-4">
      <a href="index.php?m=alumno&a=datos_academicos"
         class="nav-link <?php if(!empty($_GET['a']) && $_GET['a']=='datos_academicos') echo 'active'; ?>">
        <!-- Icono de usuario -->
        <i class='bx bx-user-circle bx-sm me-2' style='vertical-align: middle;'></i>Datos académicos
      </a>
    </li>

    <!--
    /**
     * Seccion de formularios
     *
     * Permite al alumno acceder a los formularios
     * de informacion personal y familiar.
     */
    -->
    <li class="nav-item mt-3">
      <a href="index.php?m=alumno&a=formularios"
         class="nav-link <?php if(!empty($_GET['a']) && $_GET['a']=='datos_personales') echo 'active'; ?>">
        <!-- Icono de edicion -->
        <i class='bx bx-edit bx-sm me-2' style='vertical-align: middle;'></i>Formularios
      </a>
    </li>

    <!--
    /**
     * Seccion de tutor
     *
     * Permite visualizar la informacion del tutor
     * asignado al alumno.
     */
    -->
    <li class="nav-item mt-3">
      <a href="index.php?m=alumno&a=mi_tutor"
         class="nav-link <?php if(!empty($_GET['a']) && $_GET['a']=='mi_tutor') echo 'active'; ?>">
        <!-- Icono de busqueda -->
        <i class='bx bx-search bx-sm me-2' style='vertical-align: middle;'></i>Tutor
      </a>
    </li>

    <!--
    /**
     * Seccion de canalizaciones
     *
     * Permite al alumno visualizar las canalizaciones
     * registradas dentro del sistema.
     */
    -->
    <li class="nav-item mt-3">
      <a href="index.php?m=alumno&a=canalizaciones"
         class="nav-link <?php if(!empty($_GET['a']) && $_GET['a']=='canalizaciones') echo 'active'; ?>">
        <!-- Icono de notificacion -->
        <i class='bx bx-bell bx-sm me-2' style='vertical-align: middle;'></i>Canalizaciones
      </a>
    </li>

    <!--
    /**
     * Opcion cambiar contraseña
     *
     * Permite al usuario actualizar su contraseña
     * de acceso al sistema.
     */
    -->
    <li class="nav-item mt-3">
      <a href="index.php?m=usuarios&a=cambiarPassword"
         class="nav-link cambiar-pass-link <?php if(!empty($_GET['a']) && $_GET['a']=='cambiarPassword') echo 'active'; ?>">
        <div class="inner-pass">
          <!-- Icono de llave -->
          <i class='bx bx-key bx-sm'></i>
          <div class="text-pass">
            <!-- Texto dividido en dos lineas -->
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
     * Finaliza la sesion del usuario y redirige
     * al modulo de autenticacion del sistema.
     */
    -->
    <li class="nav-item mt-3">
      <a href="/Sistema_tutorias/mod/login_out.php" class="nav-link text-danger">
        <!-- Icono de salida -->
        <i class='bx bx-log-out bx-sm me-2' style='vertical-align: middle;'></i>Cerrar sesión
      </a>
    </li>

  </ul>
</aside>