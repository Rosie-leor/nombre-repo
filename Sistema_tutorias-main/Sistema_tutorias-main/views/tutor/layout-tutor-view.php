<?php
/**
 * ===========================================================
 * @file layout-tutor-view.php
 * -----------------------------------------------------------
 * Layout principal utilizado para las vistas del modulo tutor.
 *
 * Este archivo define la estructura general de la interfaz
 * para los usuarios con rol tutor dentro del sistema.
 *
 * Funcionalidades principales:
 * - Carga de estilos globales
 * - Inclusion del menu lateral del tutor
 * - Header con mensaje de bienvenida
 * - Contenedor para cargar vistas dinamicas
 * - Inclusion del footer del sistema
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
     * CONFIGURACION BASICA DEL DOCUMENTO
     * Define codificacion de caracteres y adaptacion
     * a dispositivos moviles.
     */
    ?>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ITSAT - Tutorías</title>

    <?php
    /**
     * BOOTSTRAP CSS
     * Framework utilizado para estilos responsivos
     * y componentes de interfaz.
     */
    ?>

    <!-- Bootstrap CSS desde CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <?php
    /**
     * BOXICONS
     * Biblioteca de iconos utilizada en menus y botones.
     */
    ?>

    <!-- Boxicons para iconos -->
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">

    <?php
    /**
     * HOJA DE ESTILOS GLOBAL DEL TUTOR
     * Define estilos generales utilizados en
     * las vistas del modulo tutor.
     */
    ?>

    <!-- CSS global para el tutor -->
    <link rel="stylesheet" href="/SISTEMA_TUTORIAS/public/assets/css/tutor-expediente.css">

    <?php
    /**
     * CARGA CONDICIONAL DE ESTILOS
     * Si la vista actual corresponde al perfil academico
     * del alumno, se carga una hoja de estilos especifica.
     */
    ?>

    <!-- Cargar CSS especifico del perfil del alumno SOLO si esa vista esta activa -->
    <?php if (isset($section_view) && strpos($section_view, 'datos-academicos-view.php') !== false): ?>
        <link rel="stylesheet" href="/SISTEMA_TUTORIAS/public/assets/css/datosa-alumno.css">
    <?php endif; ?>

</head>
<body>

    <?php
    /**
     * MENU LATERAL DEL TUTOR
     * Se incluye el archivo que contiene la navegacion
     * principal para los usuarios con rol tutor.
     */
    ?>

    <!-- Menu lateral del tutor -->
    <?php include __DIR__ . '/../../mod/menu_tutor.php'; ?>

    <?php
    /**
     * CONTENEDOR PRINCIPAL
     * Agrupa todo el contenido visible dentro del layout.
     */
    ?>

    <!-- CONTENEDOR PRINCIPAL DEL CONTENIDO -->
    <div class="main-content" id="mainContent">

        <?php
        /**
         * HEADER DEL DASHBOARD
         * Muestra el logo institucional y el mensaje
         * de bienvenida con el nombre del usuario.
         */
        ?>

        <!-- Header / Banner de bienvenida -->
        <div class="dashboard-header mb-4">
            <div class="header-box bg-white shadow-sm rounded p-3 d-flex align-items-center w-100">
                
                <!-- Logo ITSAT -->
                <img src="/SISTEMA_TUTORIAS/public/assets/img/itsat.png" alt="Logo ITSAT" class="logo-login me-3">

                <!-- Mensaje de bienvenida con el nombre del usuario -->
                <h2 class="m-0 text-dark">
                    Bienvenido a la comunidad tutor/a, <?php echo $_SESSION['nombre_usuario'] ?? 'Usuario'; ?>!
                </h2>
            </div>
        </div>

        <?php
        /**
         * DETECCION DE VISTA ACTIVA
         * Se verifica si la vista cargada corresponde
         * al perfil academico del alumno para ajustar
         * el estilo de presentacion del contenido.
         */
        ?>

        <!-- CONTENIDO DINAMICO -->
        <?php  
            // Detecta si la vista actual es el perfil del alumno
            // para decidir si centrar o no el contenido
            $isPerfilAlumno = isset($section_view) && strpos($section_view, 'datos-academicos-view.php') !== false;
        ?>

        <?php
        /**
         * CONTENEDOR DE VISTAS DINAMICAS
         * Aqui se carga la vista correspondiente
         * enviada desde el controlador.
         */
        ?>

        <!-- Contenedor para mostrar la vista correspondiente -->
        <div class="section-content <?= $isPerfilAlumno ? '' : 'text-center' ?> p-4">
            <?php if (isset($section_view)) include $section_view; ?>
        </div>

    </div>

    <?php
    /**
     * FOOTER DEL SISTEMA
     * Se incluye el pie de pagina comun
     * utilizado en el sistema.
     */
    ?>

    <!-- Footer del sitio -->
    <?php include_once __DIR__ . '/../../mod/footer.php'; ?>

    <?php
    /**
     * SCRIPTS JAVASCRIPT
     * Librerias necesarias para el funcionamiento
     * de componentes interactivos del sistema.
     */
    ?>

    <!-- Scripts JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/SISTEMA_TUTORIAS/public/assets/js/menu-toggle.js"></script>

</body>
</html>