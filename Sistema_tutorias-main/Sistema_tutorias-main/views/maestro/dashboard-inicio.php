<?php
/**
 * ===========================================================
 * @file dashboard-inicio-view.php
 * -----------------------------------------------------------
 * Vista del dashboard inicial del sistema de SISTEMA_TUTORIAS.
 *
 * Esta vista muestra la pantalla principal al ingresar
 * al sistema. Incluye una imagen representativa y un
 * mensaje de bienvenida dirigido al usuario.
 *
 * Se utiliza como seccion introductoria dentro del
 * layout principal del sistema.
 * ===========================================================
 */
?>

<?php
/**
 * CONTENEDOR PRINCIPAL
 * Agrupa todo el contenido visual mostrado en el
 * dashboard inicial del sistema.
 */
?>

<!-- contenedor principal centrado para todo el contenido -->
<div class="text-center">

    <?php
    /**
     * IMAGEN PRINCIPAL DEL DASHBOARD
     * Imagen representativa utilizada en la pantalla
     * principal del sistema de SISTEMA_TUTORIAS.
     */
    ?>

    <!-- imagen principal que se muestra en el dashboard del alumno -->
    <img src="/proyecto-SISTEMA_TUTORIAS-mvc/public/assets/img/dashboard.png" 
         alt="Logo TEC Álamo" 
         class="img-fluid mb-3 mx-auto d-block" 
         style="max-width: 500px;">

    <?php
    /**
     * MENSAJE DE BIENVENIDA
     * Texto motivacional que invita al alumno
     * a participar en las sesiones de SISTEMA_TUTORIAS.
     */
    ?>

    <!-- mensaje de bienvenida que invita al alumno a participar en SISTEMA_TUTORIAS -->
    <p class="welcome-msg text-center">
        ¡Participa en las sesiones de tutorías! 
    </p>

</div>