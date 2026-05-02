<?php
/**
 * ===========================================================
 * @file tutor-view.php
 * -----------------------------------------------------------
 * Vista utilizada para mostrar la informacion del tutor
 * asignado al alumno dentro del sistema de SISTEMA_TUTORIAS.
 *
 * Esta vista presenta los datos principales del tutor
 * academico, incluyendo nombre completo, correo
 * electronico y opciones para enviar un mensaje.
 *
 * Tambien incluye un modal que permite elegir el
 * servicio de correo para enviar un mensaje al tutor,
 * como Gmail, Outlook o el cliente de correo
 * predeterminado del sistema.
 *
 * @var array $datosTutor Contiene la informacion del tutor
 * y del alumno asignado.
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
     * TITULO DE LA PAGINA
     * -----------------------------------------------------------
     * Texto que aparece en la pestaña del navegador.
     */
    ?>
    <title>Mi Tutor</title>
    <?php
    /**
     * -----------------------------------------------------------
     * HOJA DE ESTILOS DE LA VISTA
     * -----------------------------------------------------------
     * Archivo CSS que contiene los estilos especificos
     * para el diseño de la interfaz del tutor.
     */
    ?>
    <link rel="stylesheet" href="/SISTEMA_TUTORIAS/public/assets/css/tutor-alumno.css">
</head>
<body>

<div class="contenedor">
    <?php
    /**
     * -----------------------------------------------------------
     * CONTENEDOR DE LA IMAGEN DEL TUTOR
     * -----------------------------------------------------------
     * Se muestra una imagen representativa del tutor
     * dentro del perfil del alumno.
     */
    ?>
    <div class="tutor-foto">
        <img src="public/assets/img/mujer.png">
    </div>
    <?php
    /**
     * -----------------------------------------------------------
     * NOMBRE COMPLETO DEL TUTOR
     * -----------------------------------------------------------
     * Se muestra el nombre y apellidos del tutor
     * academico asignado al alumno.
     */
    ?>
    <h2 class="nombre-tutor">
        <?= $datosTutor['nombre_tutor'] . " " . $datosTutor['apellidos_tutor'] ?>
    </h2>
    <?php
    /**
     * -----------------------------------------------------------
     * DESCRIPCION DEL TUTOR
     * -----------------------------------------------------------
     * Muestra el nombre del alumno que esta asignado
     * al tutor academico.
     */
    ?>
    <p class="descripcion">
        Tutor académico del alumno: 
        <?= $datosTutor['nombre_alumno'] . " " . $datosTutor['apellidos_alumno'] ?>
    </p>
    <?php
    /**
     * -----------------------------------------------------------
     * SECCION DE INFORMACION DE CONTACTO
     * -----------------------------------------------------------
     * Incluye el correo electronico del tutor y un
     * boton que permite abrir el modal para enviar
     * un mensaje mediante diferentes servicios.
     */
    ?>
    <div class="info">
        <div class="fila">
            <?php
            /**
             * ICONO REPRESENTATIVO DE CORREO
             */
            ?>
            <span class="icon">📧</span>
            <?php
            /**
             * ENLACE MAILTO
             * Permite abrir directamente el cliente
             * de correo del sistema con la direccion
             * del tutor.
             */
            ?>
            <a href="mailto:<?= $datosTutor['correo_tutor'] ?>">
                <?= $datosTutor['correo_tutor'] ?>
            </a>
        </div>
        <?php
        /**
         * BOTON QUE ABRE EL MODAL DE OPCIONES
         * PARA ENVIAR CORREO
         */
        ?>
        <button id="btnOpcionesCorreo" type="button" class="btn-correo">
            Enviar correo
        </button>
    </div>
    <?php
    /**
     * -----------------------------------------------------------
     * MODAL DE OPCIONES DE ENVIO DE CORREO
     * -----------------------------------------------------------
     * Permite elegir el servicio de correo que se
     * utilizara para enviar el mensaje al tutor.
     */
    ?>
    <div id="modalCorreo" class="modal">
        <div class="modal-contenido">

            <h3>Enviar correo con:</h3>
            <?php
            /**
             * BOTON PARA ABRIR GMAIL
             */
            ?>
            <button class="opcion" id="gmail"> Gmail</button>
            <?php
            /**
             * BOTON PARA ABRIR OUTLOOK
             */
            ?>
            <button class="opcion" id="outlook"> Outlook</button>
             <?php
            /**
             * BOTON PARA USAR EL CLIENTE DE CORREO
             * PREDETERMINADO DEL SISTEMA
             */
            ?>
            <button class="opcion" id="default"> Correo predeterminado</button>
            <?php
            /**
             * BOTON PARA CERRAR EL MODAL
             */
            ?>
            <button class="cerrar">Cerrar</button>
        </div>
    </div>

</div>

<!-- Archivo JavaScript que controla el modal y los botones -->
<script src="/SISTEMA_TUTORIAS/public/assets/js/tutor-alumno.js"></script>

</body>
</html>