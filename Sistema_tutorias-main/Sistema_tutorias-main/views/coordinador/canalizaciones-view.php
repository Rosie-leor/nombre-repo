<?php
/**
 * ===========================================================
 * @file canalizaciones-view.php
 * -----------------------------------------------------------
 * Vista utilizada por el modulo coordinador para mostrar
 * el listado de canalizaciones registradas en el Sistema_tutorias.
 *
 * Esta vista presenta una tabla con informacion relacionada
 * a cada canalizacion realizada por los maestros o tutores,
 * incluyendo datos del alumno, materia, maestro responsable,
 * fecha, estatus del proceso y acceso al formulario asociado.
 *
 * Tambien permite realizar acciones adicionales como abrir
 * el formulario correspondiente o exportar la informacion
 * en formatos PDF o Excel.
 *
 * @var array $canalizaciones Lista de canalizaciones
 * recuperadas desde el controlador.
 * ===========================================================
 */
?>

<!-- Incluir CSS especifico para la vista de canalizaciones -->
<link rel="stylesheet" href="/Sistema_tutorias/public/assets/css/canalizaciones-coordinador.css">

<div class="table-container">
    <?php
    /**
     * -----------------------------------------------------------
     * TITULO DE LA SECCION
     * -----------------------------------------------------------
     * Indica que se muestra el listado de canalizaciones
     * recibidas dentro del sistema.
     */
    ?>
    <h2>Canalizaciones Recibidas</h2>

    <table class="table">
        <?php
        /**
         * -----------------------------------------------------------
         * ENCABEZADO DE LA TABLA
         * -----------------------------------------------------------
         * Define las columnas que describen la informacion
         * de cada canalizacion registrada.
         */
        ?>
        <thead>
            <tr>
                <th>Alumno</th>
                <th>Materia canalizada</th>
                <th>Maestro a cargo</th>
                <th>Fecha</th>
                <th>Estatus</th>
                <th>Formulario</th>
                <th>Acción</th>
            </tr>
        </thead>

        <tbody>
            <?php
            /**
             * -----------------------------------------------------------
             * VALIDACION DE REGISTROS
             * -----------------------------------------------------------
             * Verifica si existen canalizaciones para mostrar
             * dentro de la tabla.
             */
            ?>
            <?php if(!empty($canalizaciones)): ?>
                <?php
                /**
                 * RECORRER LISTA DE CANALIZACIONES
                 */
                ?>
                <?php foreach($canalizaciones as $c): ?>

                    <tr>

                        <!-- Nombre del alumno -->
                        <td><?= htmlspecialchars($c['alumno'] ?? '-') ?></td>

                        <!-- Nombre de la materia -->
                         <td><?= htmlspecialchars($c['materia'] ?? '-') ?></td>

                        <!-- Maestro a cargo (si existe, sino guion) -->
                        <td><?= htmlspecialchars($c['maestro'] ?? '-') ?></td>

                        <!-- Fecha formateada -->
                        <td><?= date('d/m/Y', strtotime($c['fecha'] ?? '')) ?></td>

                        <!-- Estatus con badge de color -->
                        <td>

                            <?php
                                /**
                                 * -----------------------------------------------------------
                                 * ASIGNACION DE COLOR SEGUN ESTATUS
                                 * -----------------------------------------------------------
                                 * Se determina el color del badge dependiendo
                                 * del estado actual de la canalizacion.
                                 */
                                $estatus = $c['estatus'] ?? '-';

                                $color = match($estatus) {
                                    'Pendiente' => 'info',
                                    'En proceso' => 'warning',
                                    'Atendida' => 'success',
                                    default => 'secondary'
                                };
                            ?>

                            <span class="badge bg-<?= $color ?>"><?= $estatus ?></span>

                        </td>

                        <!-- Boton para abrir el formulario -->
                        <td>
                            <?php
                            /**
                             * Enlace para acceder al formulario
                             * asociado a la canalizacion.
                             */
                            ?>
                            <a href="index.php?m=formulario&a=abrir&id=<?= $c['id_canalizacion'] ?? $c['id'] ?>" 
                               class="btn btn-sm btn-primary">
                                Abrir Formulario
                            </a>
                        </td>

                        <!-- Botones para exportar PDF/Excel -->
                        <td>
                            <?php
                            /**
                             * Opciones de exportacion del registro
                             * en formatos PDF y Excel.
                             */
                            ?>
                            <a href="export_pdf.php?id=<?= $c['id_canalizacion'] ?? $c['id'] ?>" 
                               class="btn btn-sm btn-danger">PDF</a>

                            <a href="export_excel.php?id=<?= $c['id_canalizacion'] ?? $c['id'] ?>" 
                               class="btn btn-sm btn-success">Excel</a>

                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>
                <?php
                /**
                 * MENSAJE MOSTRADO CUANDO NO EXISTEN REGISTROS
                 */
                ?>

                <tr>
                    <td colspan="7" style="text-align:center;">No se encontraron canalizaciones.</td>
                </tr>

            <?php endif; ?>

        </tbody>
    </table>
</div>