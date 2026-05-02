<!--
/**
 * Menu lateral del modulo coordinador
 *
 * Define la estructura del menu de navegacion vertical
 * utilizado en el panel del coordinador dentro del
 * Sistema_tutorias.
 *
 * Este menu permite acceder a las secciones principales
 * del sistema como el dashboard, expediente del alumnado,
 * canalizaciones y el modulo de administracion.
 *
 * Incluye tambien accesos para cambiar contraseña
 * y cerrar sesion del sistema.
 *
 * @package Views
 * @subpackage Coordinador
 */
-->

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

  <!--
  /**
   * Cabecera del menu
   *
   * Muestra el titulo del sistema y el nombre
   * de la institucion educativa.
   */
  -->
  <div class="p-3 menu-titulo-container" style="margin-top: 10px;">
    <!-- Titulo principal del menu -->
    <span class="menu-titulo">Tutorías</span>
    <!-- Subtitulo  de la institucion -->
    <span class="menu-subtitulo">ITSAT</span>
  </div>

  <!--
  /**
   * Lista principal de navegacion
   *
   * Contiene todas las opciones disponibles
   * para el rol de coordinador.
   */
  -->
  <ul class="nav flex-column">

    <!--
    /**
     * Opcion inicio
     *
     * Redirige al dashboard principal del coordinador.
     */
    -->
    <li class="nav-item mt-4">
      <a href="index.php?m=coordinador&a=index"
         class="nav-link <?php if(!empty($_GET['a']) && $_GET['a']=='index') echo 'active'; ?>">
        <!-- Icono de home -->
        <i class='bx bx-home bx-sm me-2'></i>Inicio
      </a>
    </li>

    <!--
    /**
     * Seccion expediente del alumnado
     *
     * Permite consultar la informacion academica
     * y administrativa de los alumnos registrados
     * dentro del sistema.
     */
    -->
    <li class="nav-item mt-4">
      <a href="index.php?m=coordinador&a=expediente_alumnado" 
         class="nav-link <?php if(!empty($_GET['a']) && $_GET['a']=='expediente_alumnado') echo 'active'; ?>">
        <!-- Icono de usuario -->
        <i class='bx bx-user-circle bx-sm me-2' style="vertical-align: middle;"></i>
        <!-- Titulo dividido en dos lineas -->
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
     * Permite visualizar y gestionar las canalizaciones
     * generadas dentro del sistema.
     */
    -->
    <li class="nav-item mt-3">
      <a href="index.php?m=coordinador&a=canalizaciones" 
         class="nav-link <?php if(!empty($_GET['a']) && $_GET['a']=='canalizaciones') echo 'active'; ?>">
        <!-- Icono de notificacion -->
        <i class='bx bx-bell bx-sm me-2' style='vertical-align: middle;'></i>Canalizaciones
      </a>
    </li>


    

    <li class="nav-item mt-3">
      <a href="index.php?m=graficas" 
         class="nav-link <?php if(!empty($_GET['m']) && $_GET['m']=='graficas') echo 'active'; ?>">
        <!-- Icono de grafica -->
        <i class='bx bx-chart bx-sm me-2' style='vertical-align: middle;'></i>Graficas
      </a>
    </li>

    <li class="nav-item mt-3">
      <a href="index.php?m=importacion" 
         class="nav-link <?php if(!empty($_GET['m']) && $_GET['m']=='importacion') echo 'active'; ?>">
        <!-- Icono de importacion -->
        <i class='bx bx-download bx-sm me-2' style='vertical-align: middle;'></i>
        <span style="display: inline-block; vertical-align: middle;">
         Importacion<br>
          <span style="position: relative; left: 2px;">del alumnado</span>
        </span>
      </a>
    </li>


    <!--
    /**
     * Seccion sistema
     *
     * Encabezado visual que agrupa las opciones
     * administrativas del sistema.
     */
    -->
    <li class="nav-item mt-4">
      <a href="#" class="nav-link menu-header-text" style="pointer-events: none;">
        Sistema
      </a>
    </li>

    <!--
    /**
     * Submenu administrador
     *
     * Permite acceder a las herramientas de
     * administracion del sistema como la gestion
     * de usuarios.
     */
    -->
    <li class="nav-item mt-2">
      <!-- Enlace que abre/cierra submenu -->
      <a href="javascript:void(0);" class="nav-link menu-toggle">
        <!-- Icono de usuario administrador -->
        <i class="bx bx-user bx-sm me-2" style="vertical-align: middle;"></i>Administrador
      </a>

      <!--
      /**
       * Submenu de opciones administrativas
       *
       * Contiene enlaces para gestionar
       * los usuarios del sistema.
       */
      -->
      <ul class="nav flex-column ms-4 submenu" style="display: none;">
        <li class="nav-item mt-2">
          <a href="index.php?m=coordinador&a=usuarios" 
             class="nav-link <?php if(!empty($_GET['m']) && $_GET['m']=='usuarios') echo 'active'; ?>">
            <!-- Icono de flecha derecha para indicar subitem -->
            <i class='bx bx-right-arrow-alt bx-sm me-2' style='vertical-align: middle;'></i>Usuarios
          </a>
        </li>
      </ul>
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
         class="nav-link <?php if(!empty($_GET['a']) && $_GET['a']=='cambiarPassword') echo 'active'; ?>">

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
     * Finaliza la sesion del usuario activo
     * y redirige al sistema de autenticacion.
     */
    -->
    <li class="nav-item mt-3">
      <a href="/Sistema_tutorias/mod/login_out.php" class="nav-link text-danger">
        <!-- Icono de logout -->
        <i class='bx bx-log-out bx-sm me-2' style='vertical-align: middle;'></i>Cerrar sesión
      </a>
    </li>
  </ul>
</aside>