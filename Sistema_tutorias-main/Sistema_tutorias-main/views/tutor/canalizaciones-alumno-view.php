<?php
/**
 * ===========================================================
 * @file canalizaciones-alumno-view.php
 * -----------------------------------------------------------
 * Vista utilizada para mostrar las canalizaciones asociadas
 * a un alumno dentro del sistema de SISTEMA_TUTORIAS.
 *
 * Esta vista presenta una tabla con las canalizaciones
 * registradas para el alumno seleccionado, incluyendo
 * informacion sobre la materia, maestro responsable,
 * fecha de registro y estatus actual.
 *
 * @var array $alumno Informacion del alumno seleccionado
 * @var array $canalizaciones Lista de canalizaciones del alumno
 * ===========================================================
 */
?>

<?php
/**
 * HOJA DE ESTILOS
 * Archivo CSS utilizado para dar estilo a la tabla
 * y estructura visual de la vista.
 */
?>

<!-- Enlace al archivo CSS que da estilo a esta vista -->
<link rel="stylesheet" href="public/assets/css/tutor-canalizaciones.css">

<?php
/**
 * CONTENEDOR PRINCIPAL DEL EXPEDIENTE
 * Agrupa toda la informacion visual de las canalizaciones.
 */
?>

<!-- Contenedor principal de todo el expediente -->
<div class="expediente-wrapper">

    <?php
    /**
     * TITULO DE LA SECCION
     * Muestra el nombre completo del alumno al que
     * pertenecen las canalizaciones listadas.
     */
    ?>

    <!-- Titulo que muestra el nombre completo del alumno -->
    <h2 class="text-start mb-3 fw-bold">
        Canalizaciones de
        <?= htmlspecialchars($alumno['nombre'] . ' ' . $alumno['apellidos']) ?>
    </h2>

    <?php
    /**
     * CONTENEDOR DE TABLA
     * Estructura que permite mostrar la informacion
     * de forma responsiva.
     */
    ?>

    <!-- Contenedor de la tabla -->
    <div class="tabla-expediente">
        <div class="table-responsive">

            <?php
            /**
             * TABLA DE CANALIZACIONES
             * Presenta los registros de canalizacion
             * asociados al alumno seleccionado.
             */
            ?>

            <!-- Tabla que muestra las canalizaciones -->
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <!-- Encabezados de las columnas -->
                        <th>Alumno</th>
                        <th>Materia canalizada</th>
                        <th>Maestro a cargo</th>
                        <th>Fecha</th>
                        <th>Estatus</th>
                        <th>Acción</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    /**
                     * VALIDACION DE REGISTROS
                     * Se verifica si existen canalizaciones
                     * registradas para el alumno.
                     */
                    ?>

                    <!-- Verifica si existen canalizaciones registradas -->
                    <?php if (!empty($canalizaciones)): ?>

                        <?php
                        /**
                         * RECORRIDO DE CANALIZACIONES
                         * Cada registro se muestra en una fila
                         * dentro de la tabla.
                         */
                        ?>

                        <!-- Recorre cada canalizacion y la muestra en una fila -->
                        <?php foreach ($canalizaciones as $c): ?>
                            <tr>

                                <?php
                                /**
                                 * INFORMACION DEL ALUMNO
                                 * Nombre completo del alumno asociado
                                 * a la canalizacion.
                                 */
                                ?>

                                <!-- Muestra el nombre completo del alumno -->
                                <td><?= htmlspecialchars($c['alumno_nombre'] . ' ' . $c['alumno_apellidos']) ?></td>
                                
                                <?php
                                /**
                                 * MATERIA CANALIZADA
                                 */
                                ?>

                                <!-- Muestra la materia canalizada -->
                                <td><?= htmlspecialchars($c['materia']) ?></td>
                                
                                <?php
                                /**
                                 * MAESTRO RESPONSABLE
                                 */
                                ?>

                                <!-- Muestra el nombre del maestro a cargo -->
                                <td><?= htmlspecialchars($c['maestro_nombre']) ?></td>
                                
                                <?php
                                /**
                                 * FECHA DE REGISTRO
                                 */
                                ?>

                                <!-- Muestra la fecha de la canalizacion -->
                                <td><?= htmlspecialchars($c['fecha']) ?></td>
                                
                                <?php
                                /**
                                 * ESTATUS DE LA CANALIZACION
                                 */
                                ?>

                                <!-- Muestra el estatus actual -->
                                <td><?= htmlspecialchars($c['estatus']) ?></td>
                                
                                <?php
                                /**
                                 * ACCION DISPONIBLE
                                 * Permite abrir el formulario asociado
                                 * a la canalizacion.
                                 */
                                ?>

                                <!-- Boton para responder el formulario -->
                                <td>
                                    <a href="index.php?m=formulario&a=abrir&id=<?= $c['id'] ?>"
                                       class="btn btn-sm btn-success">
                                       Ver Formulario
                                    </a>
                                </td>

                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>

                        <?php
                        /**
                         * MENSAJE SIN REGISTROS
                         * Se muestra cuando el alumno no tiene
                         * canalizaciones registradas.
                         */
                        ?>

                        <!-- Mensaje que se muestra si no hay canalizaciones -->
                        <tr>
                            <td colspan="5" class="text-center">
                                El alumno no tiene canalizaciones.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>
        </div>
    </div>
</div>