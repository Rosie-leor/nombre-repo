<?php
/**
 * ===========================================================
 * @file formularios-alumno-view.php
 * -----------------------------------------------------------
 * Vista utilizada para mostrar los formularios registrados
 * por un alumno dentro del sistema de SISTEMA_TUTORIAS.
 *
 * Esta vista permite visualizar una lista de formularios
 * asociados al alumno, mostrando su tipo, fecha de registro
 * y un enlace para abrir el formulario correspondiente.
 *
 * @var array $formularios Lista de formularios registrados
 * por el alumno
 * ===========================================================
 */
?>

<?php
/**
 * TITULO DE LA SECCION
 * Encabezado que indica que se muestran los
 * formularios asociados al alumno.
 */
?>

<!-- Titulo de la sección -->
<h4>Formularios del alumno</h4>

<?php
/**
 * VALIDACION DE REGISTROS
 * Se verifica si el alumno tiene formularios registrados.
 */
?>

<!-- Verifica si el alumno tiene formularios registrados -->
<?php if (empty($formularios)): ?>

    <?php
    /**
     * MENSAJE INFORMATIVO
     * Se muestra cuando el alumno no ha registrado
     * formularios dentro del sistema.
     */
    ?>

    <!-- Mensaje informativo si no hay formularios -->
    <div class="alert alert-info">
        Este alumno no ha registrado formularios.
    </div>

<?php else: ?>

    <?php
    /**
     * TABLA DE FORMULARIOS
     * Muestra los formularios registrados por el alumno
     * junto con su fecha y enlace de acceso.
     */
    ?>

    <!-- Tabla que muestra los formularios del alumno -->
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Tipo</th>
                <th>Fecha</th>
                <th>Enlace</th>
            </tr>
        </thead>

        <?php
        /**
         * CUERPO DE LA TABLA
         * Se recorren los formularios disponibles
         * para mostrarlos en la tabla.
         */
        ?>

        <tbody>

            <!-- Recorre cada formulario y muestra su informacion -->
            <?php foreach ($formularios as $f): ?>

                <tr>

                    <?php
                    /**
                     * NOMBRE O TIPO DE FORMULARIO
                     */
                    ?>

                    <!-- Nombre o tipo del formulario -->
                    <td><?= htmlspecialchars($f['nombre']) ?></td>

                    <?php
                    /**
                     * FECHA DE REGISTRO
                     */
                    ?>

                    <!-- Fecha en que se subio el formulario -->
                    <td><?= $f['fecha_subida'] ?></td>

                    <?php
                    /**
                     * ENLACE AL FORMULARIO
                     * Permite abrir el formulario en una
                     * nueva pestaña del navegador.
                     */
                    ?>

                    <!-- Boton para abrir/ver el formulario en una nueva pestaña -->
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