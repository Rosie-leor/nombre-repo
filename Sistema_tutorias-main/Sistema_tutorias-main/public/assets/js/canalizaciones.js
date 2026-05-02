/**
 * ===========================================================
 * CANALIZACIONES.JS
 * -----------------------------------------------------------
 * Script encargado de gestionar la creacion dinamica de
 * canalizaciones dentro del sistema.
 * Permite cargar el formulario mediante peticion fetch,
 * obtener alumnos por materia seleccionada y enviar
 * la informacion al servidor para guardar la canalizacion.
 * ===========================================================
 */

document.addEventListener("DOMContentLoaded", () => {

    /**
     * REFERENCIAS A ELEMENTOS DEL DOM
     * -------------------------------------------------------
     * Boton utilizado para crear una nueva canalizacion
     * y contenedor donde se cargara el formulario dinamico.
     */
    const btnNueva = document.getElementById("btnNueva");
    const contenedorFormulario = document.getElementById("formulario-dinamico");

    /**
     * EVENTO PARA MOSTRAR FORMULARIO DE CANALIZACION
     * -------------------------------------------------------
     * Carga el formulario desde el servidor y lo inserta
     * dentro del contenedor dinamico de la vista.
     */
    btnNueva.addEventListener("click", async () => {

        const html = await fetch("/canalizaciones/form").then(r => r.text());

        contenedorFormulario.innerHTML = html;

        agregarEventosFormulario();

    });

});


/**
 * ===========================================================
 * FUNCION PARA REGISTRAR EVENTOS DEL FORMULARIO
 * -----------------------------------------------------------
 * Se ejecuta despues de cargar el formulario dinamico y
 * permite gestionar los eventos de seleccion y guardado.
 * ===========================================================
 */
function agregarEventosFormulario() {

    /**
     * REFERENCIAS A CAMPOS DEL FORMULARIO
     */
    const materia = document.getElementById("materia");
    const alumno = document.getElementById("alumno");
    const btnGuardar = document.getElementById("btnGuardar");


    /**
     * EVENTO CAMBIO DE MATERIA
     * -------------------------------------------------------
     * Cuando se selecciona una materia se realiza una
     * peticion al servidor para obtener los alumnos
     * inscritos en dicha materia.
     */
    materia.addEventListener("change", async () => {

        let idMateria = materia.value;

        if (!idMateria) return;

        let data = new FormData();

        data.append("id_materia", idMateria);

        let respuesta = await fetch("/canalizaciones/alumnosPorMateria", {
            method: "POST",
            body: data
        });

        let lista = await respuesta.json();

        /**
         * LIMPIAR Y RECARGAR LISTA DE ALUMNOS
         */
        alumno.innerHTML = "<option value=''>Selecciona un alumno</option>";

        lista.forEach(a => {

            alumno.innerHTML += `
                <option value="${a.id_alumno}">
                    ${a.nombre} ${a.apellidos}
                </option>`;

        });

    });


    /**
     * EVENTO GUARDAR CANALIZACION
     * -------------------------------------------------------
     * Envia los datos del formulario al servidor mediante
     * una peticion fetch para registrar la canalizacion.
     */
    btnGuardar.addEventListener("click", async () => {

        let data = new FormData();

        data.append("id_materia", materia.value);
        data.append("id_alumno", alumno.value);
        data.append("fecha", document.getElementById("fecha").value);
        data.append("motivo", document.getElementById("motivo").value);
        data.append("estatus", document.getElementById("estatus").value);

        /**
         * PETICION AL SERVIDOR PARA GUARDAR REGISTRO
         */
        let resp = await fetch("/canalizaciones/guardar", {
            method: "POST",
            body: data
        });

        let json = await resp.json();

        /**
         * RESPUESTA DEL SERVIDOR
         */
        if (json.success) {

            alert("Canalizacion guardada correctamente");

            location.reload();

        } else {

            alert("Error al guardar");

        }

    });

}