/**
 * ===========================================================
 * CUESTIONARIO-CANALIZACION.JS
 * -----------------------------------------------------------
 * Script encargado de gestionar el cuestionario asociado
 * a una canalizacion dentro del sistema.
 * Controla la habilitacion o bloqueo de secciones del
 * formulario segun el tipo de usuario y el estado actual
 * de la canalizacion. Tambien gestiona el envio del
 * formulario mediante una peticion fetch al servidor.
 * ===========================================================
 */

document.addEventListener("DOMContentLoaded", () => {

  /**
   * REFERENCIAS A LAS SECCIONES DEL FORMULARIO
   * -------------------------------------------------------
   * Cada seccion corresponde al rol que participa en
   * el proceso de canalizacion dentro del sistema.
   */
  const maestro = document.getElementById("seccion-maestro");
  const tutor = document.getElementById("seccion-tutor");
  const coordinador = document.getElementById("seccion-coordinador");

  /**
   * BLOQUEO INICIAL DE TODAS LAS SECCIONES
   * -------------------------------------------------------
   * Al cargar la pagina todas las secciones del
   * cuestionario se deshabilitan por defecto.
   */
  bloquear(maestro);
  bloquear(tutor);
  bloquear(coordinador);

  /**
   * CONTROL DE ACCESO SEGUN TIPO DE USUARIO
   * -------------------------------------------------------
   * Se habilita la seccion correspondiente dependiendo
   * del rol del usuario y del estado de la canalizacion.
   */
  if (TIPO_USUARIO === "maestro" && ESTADO_CANALIZACION === "Nueva") {
    habilitar(maestro);
  }

  if (TIPO_USUARIO === "tutor" && ESTADO_CANALIZACION === "Enviado a tutor") {
    habilitar(tutor);
  }

  if (TIPO_USUARIO === "coordinador" && ESTADO_CANALIZACION === "Enviado a coordinador") {
    habilitar(coordinador);
  }

});


/**
 * ===========================================================
 * FUNCION BLOQUEAR
 * -----------------------------------------------------------
 * Deshabilita todos los campos de una seccion del
 * formulario para evitar su edicion.
 * ===========================================================
 */
function bloquear(seccion) {

  if (!seccion) return;

  seccion.querySelectorAll("input, textarea, select").forEach(e => e.disabled = true);

}


/**
 * ===========================================================
 * FUNCION HABILITAR
 * -----------------------------------------------------------
 * Activa todos los campos de una seccion del formulario
 * permitiendo su edicion por el usuario correspondiente.
 * ===========================================================
 */
function habilitar(seccion) {

  if (!seccion) return;

  seccion.querySelectorAll("input, textarea, select").forEach(e => e.disabled = false);

}


/**
 * ===========================================================
 * ENVIO DEL FORMULARIO DEL CUESTIONARIO
 * -----------------------------------------------------------
 * Gestiona el envio del formulario mediante una
 * peticion fetch hacia el controlador encargado
 * de guardar las respuestas del cuestionario.
 * ===========================================================
 */
document.getElementById("form-cuestionario").addEventListener("submit", e => {

  /**
   * EVITAR RECARGA DE PAGINA
   */
  e.preventDefault();

  const data = new FormData(e.target);

  /**
   * AGREGAR TIPO DE USUARIO AL FORMULARIO
   */
  data.append("tipo_usuario", TIPO_USUARIO);

  /**
   * PETICION AL CONTROLADOR
   */
  fetch("index.php?m=canalizacion&a=guardarCuestionario", {

    method: "POST",
    body: data

  })

  .then(r => r.json())

  .then(res => {

    /**
     * MENSAJE DE RESPUESTA DEL SERVIDOR
     */
    alert(res.mensaje);

    /**
     * RECARGA DE PAGINA SI EL PROCESO FUE EXITOSO
     */
    if (res.ok) location.reload();

  });

});