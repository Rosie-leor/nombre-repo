<?php
/**
 * ===========================================================
 * @file formularios-alumno-view.php
 * -----------------------------------------------------------
 * Vista utilizada en el modulo coordinador para mostrar
 * los formularios registrados por un alumno dentro
 * del sistema de SISTEMA_TUTORIAS.
 *
 * La informacion se presenta en una tabla que incluye
 * el tipo de formulario, la fecha en que fue registrado
 * y un enlace para visualizar el documento correspondiente.
 *
 * En caso de que el alumno no tenga formularios
 * registrados, se muestra un mensaje informativo.
 *
 * @var array $formularios Lista de formularios asociados
 * al alumno seleccionado.
 * ===========================================================
 */
?>

<!-- Titulo de la seccion -->
<h4>Formularios del alumno</h4>

<?php
/**
 * -----------------------------------------------------------
 * VALIDACION DE FORMULARIOS
 * -----------------------------------------------------------
 * Se verifica si el alumno tiene formularios registrados
 * antes de mostrar la tabla con los resultados.
 */
?>

<!-- Comprobar si el alumno tiene formularios registrados -->
<?php if (empty($formularios)): ?>

    <?php
    /**
     * MENSAJE MOSTRADO CUANDO EL ALUMNO
     * NO TIENE FORMULARIOS REGISTRADOS
     */
    ?>

    <!-- Mostrar mensaje si no hay formularios -->
    <div class="alert alert-info">
        Este alumno no ha registrado formularios.
    </div>

<?php else: ?>

    <?php
    /**
     * -----------------------------------------------------------
     * TABLA DE FORMULARIOS
     * -----------------------------------------------------------
     * Muestra la lista de formularios registrados por el alumno
     * junto con su fecha y el enlace para visualizarlos.
     */
    ?>

    <!-- Tabla de formularios -->
    <table class="table table-striped">

        <thead>
            <tr>
                <th>Tipo</th>    <!-- Tipo de formulario -->
                <th>Fecha</th>   <!-- Fecha en que se subio -->
                <th>Enlace</th>  <!-- Enlace para ver el formulario -->
            </tr>
        </thead>

        <tbody>

            <?php
            /**
             * RECORRER LISTA DE FORMULARIOS
             * Permite mostrar cada formulario registrado
             * por el alumno en la tabla.
             */
            ?>

            <!-- Recorrer cada formulario del alumno -->
            <?php foreach ($formularios as $f): ?>

                <tr>

                    <!-- Mostrar nombre del formulario -->
                    <td><?= htmlspecialchars($f['nombre']) ?></td>

                    <!-- Mostrar fecha de subida -->
                    <td><?= $f['fecha_subida'] ?></td>

                    <!-- Boton para abrir el formulario en otra pestaña -->
                    <td>
                        <a href="<?= $f['ruta'] ?>" target="_blank" class="btn btn-sm btn-primary">
                            Ver formulario
                        </a>
                    </td>

                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

<?php endif; ?>