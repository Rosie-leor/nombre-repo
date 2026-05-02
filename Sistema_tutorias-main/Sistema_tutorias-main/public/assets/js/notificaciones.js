/**
 * ===========================================================
 * NOTIFICACIONES.JS
 * -----------------------------------------------------------
 * Script encargado de gestionar la carga y visualizacion
 * de notificaciones dentro del sistema. Permite consultar
 * las notificaciones del usuario, mostrar el contador de
 * mensajes no leidos y marcarlos como leidos cuando el
 * usuario abre el panel de notificaciones.
 * ===========================================================
 */

document.addEventListener('DOMContentLoaded', () => {

    /**
     * CARGA INICIAL DE NOTIFICACIONES
     * -------------------------------------------------------
     * Al cargar la pagina se realiza una consulta al
     * servidor para obtener las notificaciones del usuario.
     */
    cargarNotificaciones();

    /**
     * EVENTO CLICK EN BOTON DE NOTIFICACIONES
     * -------------------------------------------------------
     * Marca las notificaciones como leidas y oculta
     * el contador visual de notificaciones pendientes.
     */
    document.getElementById('btnNotificaciones')
        .addEventListener('click', () => {

            marcarComoLeidas();

            document.getElementById('contadorNotificaciones').style.display = 'none';

        });

});


/**
 * ===========================================================
 * FUNCION CARGAR NOTIFICACIONES
 * -----------------------------------------------------------
 * Realiza una peticion al servidor para obtener las
 * notificaciones del usuario autenticado y las muestra
 * dentro del menu desplegable de notificaciones.
 * ===========================================================
 */
function cargarNotificaciones() {

    fetch('index.php?m=alumno&a=notificaciones')

        .then(res => res.json())

        .then(data => {

            const lista = document.getElementById('listaNotificaciones');

            const contador = document.getElementById('contadorNotificaciones');

            lista.innerHTML = '';

            let noLeidas = 0;

            /**
             * VALIDACION DE LISTA VACIA
             * ---------------------------------------------------
             * Si no existen notificaciones se muestra un
             * mensaje informativo al usuario.
             */
            if (data.length === 0) {

                lista.innerHTML = `
                    <li class="dropdown-item text-muted text-center">
                        No hay notificaciones
                    </li>`;

                return;

            }

            /**
             * RECORRER NOTIFICACIONES RECIBIDAS
             */
            data.forEach(n => {

                if (n.leido == 0) noLeidas++;

                lista.innerHTML += `
                    <li class="dropdown-item small text-wrap">
                        ${n.mensaje}
                    </li>`;

            });

            /**
             * ACTUALIZAR CONTADOR DE NOTIFICACIONES NO LEIDAS
             */
            if (noLeidas > 0) {

                contador.innerText = noLeidas;

                contador.style.display = 'inline-block';

            }

        });

}


/**
 * ===========================================================
 * FUNCION MARCAR COMO LEIDAS
 * -----------------------------------------------------------
 * Realiza una peticion al servidor para actualizar el
 * estado de las notificaciones y marcarlas como leidas
 * dentro de la base de datos.
 * ===========================================================
 */
function marcarComoLeidas() {

    fetch('index.php?m=alumno&a=marcarLeidas');

}
