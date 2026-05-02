/**
 * ===========================================================
 * EXPEDIENTE-COORDINADOR.JS
 * -----------------------------------------------------------
 * Script encargado de gestionar la carga dinamica de
 * informacion dentro del expediente del alumno para el
 * rol coordinador. Permite consultar formularios y
 * canalizaciones asociadas a un alumno mediante
 * peticiones fetch al servidor.
 * ===========================================================
 */


/**
 * ===========================================================
 * FUNCION CARGAR FORMULARIOS
 * -----------------------------------------------------------
 * Realiza una peticion al servidor para obtener los
 * formularios asociados a un alumno especifico y
 * actualiza el contenido del contenedor principal
 * de la vista.
 *
 * @param {number|string} id_alumno Identificador del alumno
 * ===========================================================
 */
function cargarFormularios(id_alumno) {

    console.log("Cargando formularios...");

    fetch(`index.php?m=coordinador&a=ajax_formularios&id_alumno=${id_alumno}`)
        .then(res => res.text())
        .then(html => {

            document.getElementById('contenido-principal').innerHTML = html;

        });

}


/**
 * ===========================================================
 * FUNCION CARGAR CANALIZACIONES
 * -----------------------------------------------------------
 * Realiza una peticion al servidor para obtener las
 * canalizaciones registradas para un alumno especifico
 * y muestra el resultado dentro del contenedor principal
 * de la interfaz.
 *
 * @param {number|string} id_alumno Identificador del alumno
 * ===========================================================
 */
function cargarCanalizaciones(id_alumno) {

    console.log("Cargando canalizaciones...");

    fetch(`index.php?m=coordinador&a=ajax_canalizaciones&id_alumno=${id_alumno}`)
        .then(res => res.text())
        .then(html => {

            document.getElementById('contenido-principal').innerHTML = html;

        });

}