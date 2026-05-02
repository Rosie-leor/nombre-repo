/**
 * ===========================================================
 * ALUMNOS-MAESTRO.JS
 * -----------------------------------------------------------
 * Script encargado de gestionar la funcionalidad del modal
 * de canalizacion de alumnos desde la vista del maestro.
 * Permite cargar informacion del alumno seleccionado,
 * sincronizar datos en la tabla del modal y enviar el
 * formulario de canalizacion mediante peticion fetch.
 * ===========================================================
 */

document.addEventListener('DOMContentLoaded', function() {

    /**
     * REFERENCIA AL MODAL DE CANALIZACION
     * -------------------------------------------------------
     * Modal utilizado para registrar una canalizacion
     * de un alumno hacia el area correspondiente.
     */
    var canalizarModal = document.getElementById('canalizarModal');

    /**
     * EVENTO AL MOSTRAR EL MODAL
     * -------------------------------------------------------
     * Se ejecuta cuando el modal es abierto y carga la
     * informacion del alumno seleccionada desde el boton.
     */
    canalizarModal.addEventListener('show.bs.modal', function (event) {

        /**
         * BOTON QUE ACTIVA EL MODAL
         * ---------------------------------------------------
         * Contiene los atributos data con la informacion
         * del alumno que se desea canalizar.
         */
        var button = event.relatedTarget;

        /**
         * DATOS DEL ALUMNO
         */
        var idAlumno = button.getAttribute('data-id-alumno');
        var matricula = button.getAttribute('data-matricula');
        var nombreAlumno = button.getAttribute('data-nombre');
        var carrera = button.getAttribute('data-carrera');
        var semestre = button.getAttribute('data-semestre');
        var materias = JSON.parse(button.getAttribute('data-materias'));

        /**
         * INFORMACION GENERAL DEL ALUMNO EN EL MODAL
         */
        document.getElementById('modalNombreTabla').textContent = nombreAlumno;
        document.getElementById('modalMateriaTabla').textContent = materias.length > 0 ? materias[0].nombre_materia : 'No especificada';

        /**
         * LLENADO DEL SELECT DE MATERIAS
         * ---------------------------------------------------
         * Se generan dinamicamente las opciones del select
         * utilizando las materias asociadas al alumno.
         */
        var selectMateria = document.getElementById('modalMateria');
        selectMateria.innerHTML = '<option value="">Seleccione una materia</option>';

        materias.forEach(function(materia){
            if (materia && materia.nombre_materia.trim() !== '') {

                var option = document.createElement('option');

                option.value = materia.id_materia;
                option.textContent = materia.nombre_materia;
                option.setAttribute('data-nombre', materia.nombre_materia);

                selectMateria.appendChild(option);
            }
        });
        
        /**
         * SELECCION AUTOMATICA DE MATERIA
         * ---------------------------------------------------
         * Si el alumno solo tiene una materia asociada
         * se selecciona automaticamente en el select.
         */
        if (materias.length === 1) {
            selectMateria.value = materias[0].id_materia;
            document.getElementById('modalMateriaTabla').textContent = materias[0].nombre_materia;
        }

        /**
         * CAMPO OCULTO DEL ID DEL ALUMNO
         */
        document.getElementById('modalIdAlumno').value = idAlumno;
    });

    /**
     * SINCRONIZACION DE MATERIA SELECCIONADA
     * -------------------------------------------------------
     * Actualiza la materia mostrada en la tabla del modal
     * cuando el usuario cambia la seleccion del select.
     */
    document.getElementById('modalMateria').addEventListener('change', function() {

        var selectedOption = this.options[this.selectedIndex];
        var materiaNombre = selectedOption.getAttribute('data-nombre') || 'No especificada';

        document.getElementById('modalMateriaTabla').textContent = materiaNombre;

    });

    /**
     * SINCRONIZACION DEL ESTATUS
     * -------------------------------------------------------
     * Cambia el texto y el estilo visual del badge de estatus
     * dependiendo del valor seleccionado en el formulario.
     */
    document.getElementById('modalEstatus').addEventListener('change', function() {

        document.getElementById('modalEstatusTabla').textContent = this.value;

        var badge = document.getElementById('modalEstatusTabla');
        badge.className = 'badge';

        if (this.value === 'Pendiente') 
            badge.classList.add('bg-warning', 'text-dark');

        else if (this.value === 'En proceso') 
            badge.classList.add('bg-info', 'text-white');

        else 
            badge.classList.add('bg-success');

    });

    /**
     * ENVIO DEL FORMULARIO DE CANALIZACION
     * -------------------------------------------------------
     * Envia los datos del formulario al controlador mediante
     * una peticion fetch y procesa la respuesta del servidor.
     */
    document.getElementById('formCanalizar').addEventListener('submit', function(e){

        e.preventDefault();

        const formData = new FormData(this);

        /**
         * BOTON DE ENVIO
         * ---------------------------------------------------
         * Se desactiva temporalmente mientras se procesa
         * la solicitud para evitar multiples envios.
         */
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;

        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';
        submitBtn.disabled = true;

        /**
         * PETICION AL CONTROLADOR
         */
        fetch('controllers/canalizaciones-controller.php', { method: 'POST', body: formData })

        .then(res => res.json())

        .then(data => {

            if(data.success){

                alert(data.message);

                bootstrap.Modal.getInstance(canalizarModal).hide();

                location.reload();

            } else {

                alert('Error: ' + data.message);

            }

        })

        .catch(err => {

            console.error(err);

            alert('Error al guardar la canalizacion.');

        })

        .finally(() => {

            submitBtn.innerHTML = originalText;

            submitBtn.disabled = false;

        });

    });

});