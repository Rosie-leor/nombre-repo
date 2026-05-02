<!--
/**
 * Menu lateral del modulo tutor
 *
 * Define la estructura de navegacion utilizada
 * por los usuarios con rol tutor dentro deltutorias.
 *
 * Este menu permite acceder a las funciones
 * principales como dashboard, expediente del
 * alumnado, canalizaciones, cambio de contraseña
 * y cierre de sesion.
 *
 * @package Views
 * @subpackage Tutor
 */
-->

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

  <!--
  /**
   * Cabecera del menu
   *
   * Contiene el titulo del sistema y el
   * identificador de la institucion.
   */
  -->
  <div class="p-3 menu-titulo-container" style="margin-top: 30px;">
    <!-- Titulo principal del menu -->
    <span class="menu-titulo">Tutorías</span>
    <!-- Subtitulo o acronimo de la institucion -->
    <span class="menu-subtitulo">ITSAT</span>
  </div>

  <!--
  /**
   * Lista principal de navegacion
   *
   * Contiene todas las opciones disponibles
   * para el usuario con rol tutor.
   */
  -->
  <ul class="nav flex-column">

    <!--
    /**
     * Opcion inicio
     *
     * Redirige al panel principal del tutor.
     */
    -->
    <li class="nav-item mt-4">
      <a href="index.php?m=tutor&a=index"
         class="nav-link <?php if(!empty($_GET['a']) && $_GET['a']=='index') echo 'active'; ?>">
        <!-- Icono de home -->
        <i class='bx bx-home bx-sm me-2'></i>Inicio
      </a>
    </li>

    <!--
    /**
     * Seccion expediente del alumnado
     *
     * Permite visualizar los expedientes
     * academicos de los alumnos asignados
     * al tutor.
     */
    -->
    <li class="nav-item mt-4">
      <a href="index.php?m=tutor&a=expedienteAlumnado"
         class="nav-link <?php if(!empty($_GET['a']) && $_GET['a']=='expedienteAlumnado') echo 'active'; ?>">
        <!-- Icono de usuario -->
        <i class='bx bx-user-circle bx-sm me-2' style="vertical-align: middle;"></i>
        <!-- Texto dividido en dos lineas -->
        <span style="display: inline-block; vertical-align: middle;">
          Expediente<br>
          <span style="position: relative; left: 2px;">alumnado</span>
        </span>
      </a>
    </li>

    <!--
    /**
     * Seccion canalizaciones
     *
     * Permite consultar las canalizaciones
     * relacionadas con los alumnos tutorados.
     */
    -->
    <li class="nav-item mt-3">
      <a href="index.php?m=tutor&a=canalizaciones" 
         class="nav-link <?php if(!empty($_GET['a']) && $_GET['a']=='canalizaciones') echo 'active'; ?>">
        <!-- Icono de campana/notificacion -->
        <i class='bx bx-bell bx-sm me-2' style='vertical-align: middle;'></i>Canalizaciones
      </a>
    </li>

    <!--
    /**
     * Opcion cambiar contraseña
     *
     * Permite al usuario modificar su
     * contraseña de acceso al sistema.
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
     * Finaliza la sesion activa del usuario
     * y redirige al sistema de autenticacion.
     */
    -->
    <li class="nav-item mt-3">
      <a href="/Sistema_tutorias/mod/login_out.php" class="nav-link text-danger">
        <!-- Icono de apagado -->
        <i class='bx bx-log-out bx-sm me-2' style='vertical-align: middle;'></i>Cerrar sesión
      </a>
    </li>

  </ul>
</aside>