<?php
/**
 * ===========================================================
 * @file dashboard-tutor-view.php
 * -----------------------------------------------------------
 * Vista del dashboard principal para el modulo tutor
 * dentro del sistema de SISTEMA_TUTORIAS.
 *
 * Esta vista muestra una imagen representativa del sistema
 * junto con un mensaje de bienvenida dirigido al tutor.
 * Se utiliza como pantalla inicial dentro del layout
 * del modulo tutor.
 * ===========================================================
 */
?>

<?php
/**
 * CONTENEDOR PRINCIPAL
 * Agrupa los elementos visuales del dashboard
 * y centra el contenido en la interfaz.
 */
?>

<!-- Contenedor centrado para la imagen y el mensaje -->
<div class="text-center">
    
    <?php
    /**
     * IMAGEN DEL DASHBOARD
     * Imagen representativa mostrada en la
     * pantalla principal del sistema.
     */
    ?>
    
    <!-- Imagen del dashboard -->
    <img src="/SISTEMA_TUTORIAS/public/assets/img/dashboard.png" 
         alt="Logo TEC Álamo" 
         class="img-fluid mb-3 mx-auto d-block" 
         style="max-width: 500px;">
    
    <?php
    /**
     * MENSAJE DE BIENVENIDA
     * Texto motivacional que invita al usuario
     * a participar en las sesiones de SISTEMA_TUTORIAS.
     */
    ?>
    
    <!-- Mensaje de bienvenida o invitacion -->
    <p class="welcome-msg text-center">
        ¡Participa en las sesiones de tutorías! 
    </p>
</div>