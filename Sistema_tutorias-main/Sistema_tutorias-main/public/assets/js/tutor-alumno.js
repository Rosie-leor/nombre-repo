/**
 * ===========================================================
 * TUTOR-ALUMNO.JS
 * -----------------------------------------------------------
 * Script encargado de gestionar el envio de correos hacia
 * el tutor del alumno. Permite mostrar un modal con
 * diferentes opciones de envio de correo utilizando
 * servicios como Gmail, Outlook o el cliente de correo
 * predeterminado del sistema.
 * ===========================================================
 */

/**
 * CORREO DEL TUTOR
 * -----------------------------------------------------------
 * Variable que almacena el correo electronico del tutor
 * obtenido desde el servidor mediante PHP.
 */
const correoTutor = "<?= $datosTutor['correo_tutor'] ?>";


/**
 * ===========================================================
 * EVENTO PARA ABRIR MODAL DE ENVIO DE CORREO
 * -----------------------------------------------------------
 * Muestra el modal que contiene las opciones para enviar
 * un correo al tutor del alumno.
 * ===========================================================
 */
document.querySelector(".btn-correo").addEventListener("click", () => {

    document.getElementById("modalCorreo").style.display = "flex";

});


/**
 * ===========================================================
 * EVENTO PARA CERRAR MODAL
 * -----------------------------------------------------------
 * Oculta el modal cuando el usuario hace clic en el
 * boton de cerrar.
 * ===========================================================
 */
document.querySelector(".cerrar").addEventListener("click", () => {

    document.getElementById("modalCorreo").style.display = "none";

});


/**
 * ===========================================================
 * OPCION ENVIO MEDIANTE GMAIL
 * -----------------------------------------------------------
 * Abre la interfaz de composicion de Gmail en una nueva
 * ventana con el correo del tutor como destinatario.
 * ===========================================================
 */
document.getElementById("gmail").addEventListener("click", () => {

    window.open(`https://mail.google.com/mail/?view=cm&fs=1&to=${correoTutor}`);

});


/**
 * ===========================================================
 * OPCION ENVIO MEDIANTE OUTLOOK
 * -----------------------------------------------------------
 * Abre la interfaz de composicion de Outlook con el
 * correo del tutor configurado como destinatario.
 * ===========================================================
 */
document.getElementById("outlook").addEventListener("click", () => {

    window.open(`https://outlook.live.com/mail/deeplink/compose?to=${correoTutor}`);

});


/**
 * ===========================================================
 * OPCION ENVIO MEDIANTE CLIENTE DE CORREO PREDETERMINADO
 * -----------------------------------------------------------
 * Utiliza el esquema mailto para abrir el cliente de
 * correo configurado por defecto en el sistema.
 * ===========================================================
 */
document.getElementById("default").addEventListener("click", () => {

    location.href = `mailto:${correoTutor}`;

});
