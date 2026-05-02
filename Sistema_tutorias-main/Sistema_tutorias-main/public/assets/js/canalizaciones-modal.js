/**
 * ===========================================================
 * CANALIZACIONES-MODAL.JS
 * -----------------------------------------------------------
 * Script encargado de gestionar el modal de confirmacion
 * para eliminar canalizaciones dentro del sistema.
 * Permite abrir el modal, cancelar la accion, cerrar el
 * modal al hacer clic fuera de el y enviar la solicitud
 * de eliminacion mediante peticion AJAX usando fetch.
 * ===========================================================
 */


/**
 * REFERENCIAS A ELEMENTOS DEL DOM
 * -----------------------------------------------------------
 * Se obtienen los elementos necesarios para controlar
 * el comportamiento del modal de confirmacion.
 */
const modal = document.getElementById('modalConfirmacion');
const inputId = document.getElementById('inputId');
const btnCancelar = document.getElementById('btnCancelar');
const formEliminar = document.getElementById('formEliminar');


/**
 * APERTURA DEL MODAL
 * -----------------------------------------------------------
 * Se activa cuando el usuario hace clic en un boton
 * de eliminar dentro de la tabla de canalizaciones.
 * El id de la canalizacion se asigna al campo oculto.
 */
document.querySelectorAll('.btn-eliminar').forEach(btn => {
    btn.addEventListener('click', function () {

        inputId.value = this.dataset.id;

        modal.style.display = 'flex';

    });
});


/**
 * CIERRE DEL MODAL MEDIANTE BOTON CANCELAR
 * -----------------------------------------------------------
 * Oculta el modal cuando el usuario decide cancelar
 * la operacion de eliminacion.
 */
btnCancelar.addEventListener('click', () => {

    modal.style.display = 'none';

});


/**
 * CIERRE DEL MODAL AL HACER CLIC FUERA DEL CONTENIDO
 * -----------------------------------------------------------
 * Si el usuario hace clic en el fondo del modal
 * este se cerrara automaticamente.
 */
window.addEventListener('click', function(e) {

    if (e.target === modal) modal.style.display = 'none';

});


/**
 * ENVIO DEL FORMULARIO DE ELIMINACION
 * -----------------------------------------------------------
 * Realiza una peticion AJAX al servidor para eliminar
 * la canalizacion seleccionada sin recargar la pagina.
 */
formEliminar.addEventListener('submit', function(e) {

    /**
     * EVITAR RECARGA DE PAGINA
     */
    e.preventDefault();

    const id = inputId.value;

    /**
     * PETICION FETCH AL CONTROLADOR
     * -------------------------------------------------------
     * Envia el id de la canalizacion al metodo encargado
     * de eliminar el registro en el servidor.
     */
    fetch('/proyecto-tutorias-mvc/index.php?m=maestro&a=eliminar_canalizacion', {

        method: 'POST',

        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },

        body: 'id=' + encodeURIComponent(id)

    })

    .then(res => res.json())

    .then(data => {

        if(data.success) {

            /**
             * ELIMINAR FILA DE LA TABLA
             * ------------------------------------------------
             * Si la eliminacion fue exitosa se elimina
             * visualmente la fila correspondiente.
             */
            const fila = document.querySelector(`.btn-eliminar[data-id='${id}']`).closest('tr');

            fila.remove();

            alert('Canalizacion eliminada correctamente');

        } else {

            alert('No se pudo eliminar la canalizacion');

        }

        modal.style.display = 'none';

    })

    .catch(err => {

        console.error(err);

        alert('Ocurrio un error');

        modal.style.display = 'none';

    });

});