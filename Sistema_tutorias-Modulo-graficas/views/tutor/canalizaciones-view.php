<?php
/**
 * ===========================================================
 * @file canalizaciones-view.php
 * -----------------------------------------------------------
 * Vista utilizada para mostrar la lista de canalizaciones
 * registradas en el sistema de SISTEMA_TUTORIAS.
 *
 * La vista presenta una tabla con informacion de cada
 * canalizacion, incluyendo alumno, materia, fecha y
 * estatus del proceso. Tambien permite acceder al
 * formulario correspondiente para responder o visualizar
 * la informacion registrada.
 *
 * @var array $lista Lista de canalizaciones disponibles
 * @var array $_SESSION Informacion del usuario autenticado
 * ===========================================================
 */
?>

<?php
/**
 * HOJA DE ESTILOS
 * Archivo CSS utilizado para aplicar estilos a la tabla
 * y a los elementos visuales de la vista.
 */
?>

<!-- Enlace al archivo CSS para dar estilo a esta vista -->
<link rel="stylesheet" href="public/assets/css/tutor-canalizaciones.css">

<?php
/**
 * OBTENER ROL DEL USUARIO
 * Se guarda el rol del usuario autenticado para poder
 * aplicar reglas de visualizacion en la interfaz.
 */
$rol = $_SESSION['tipo_usuario'];

/**
 * CONTADOR DE FILAS
 * Variable utilizada para numerar cada fila
 * dentro de la tabla de canalizaciones.
 */
$contador = 1;
?>

<?php
/**
 * CONTENEDOR PRINCIPAL
 * Tarjeta que agrupa la tabla con las canalizaciones
 * registradas en el sistema.
 */
?>

<!-- Tarjeta principal que contiene la tabla -->
<div class="card shadow-sm">
    <div class="card-body p-0">

        <?php
        /**
         * CONTENEDOR RESPONSIVE
         * Permite que la tabla se adapte a diferentes
         * tamaños de pantalla.
         */
        ?>

        <!-- Contenedor responsive para la tabla -->
        <div class="table-responsive">
            <table class="table align-middle mb-0 canalizaciones-table">

                <?php
                /**
                 * ENCABEZADO DE LA TABLA
                 * Define las columnas que se mostraran
                 * en la lista de canalizaciones.
                 */
                ?>

                <!-- Encabezado de la tabla -->
                <thead class="table-dark">
                    <tr>
                        <th style="width:50px">#</th>
                        <th>Alumno</th>
                        <th>Materia</th>
                        <th>Fecha</th>
                        <th>Estatus</th>
                        <th style="width:160px">Acción</th>
                    </tr>
                </thead>

                <tbody>

                <?php
                /**
                 * VALIDACION DE REGISTROS
                 * Verifica si existen canalizaciones
                 * disponibles para mostrar.
                 */
                ?>

                <?php if (!empty($lista)) : ?>

                    <?php
                    /**
                     * RECORRIDO DE CANALIZACIONES
                     * Se recorren todos los registros para
                     * mostrarlos dentro de la tabla.
                     */
                    ?>

                    <!-- Recorre la lista de canalizaciones -->
                    <?php foreach ($lista as $c): ?>

                        <?php
                        /**
                         * OBTENER ESTATUS DE LA CANALIZACION
                         */
                        $estatus = $c['estatus'];

                        /**
                         * DEFINIR COLOR DEL ESTATUS
                         * Se asigna una clase de color segun
                         * el estado actual de la canalizacion.
                         */
                        $colorEstatus = match($estatus) {
                            'Pendiente'  => 'info',
                            'En proceso' => 'warning',
                            'Atendida'   => 'success',
                            default      => 'secondary'
                        };

                        /**
                         * CONTROL DE BOTONES
                         * Determina si se debe mostrar la
                         * opcion de responder o solo visualizar.
                         */
                        $mostrarResponder = ($estatus === 'Pendiente');   
                        $mostrarVer       = ($estatus === 'En proceso' || $estatus === 'Atendida'); 
                        ?>

                        <tr>

                            <?php
                            /**
                             * NUMERO DE FILA
                             */
                            ?>

                            <!-- Muestra el numero de fila -->
                            <td><?= $contador++ ?></td>

                            <?php
                            /**
                             * INFORMACION DEL ALUMNO
                             */
                            ?>

                            <!-- Muestra el nombre del alumno -->
                            <td class="fw-bold"><?= htmlspecialchars($c['alumno']) ?></td>

                            <?php
                            /**
                             * INFORMACION DE LA MATERIA
                             */
                            ?>

                            <!-- Muestra el nombre de la materia -->
                            <td><?= htmlspecialchars($c['nombre_materia']) ?></td>

                            <?php
                            /**
                             * FECHA DE REGISTRO
                             * Se muestra con formato dia/mes/anio.
                             */
                            ?>

                            <!-- Muestra la fecha con formato dia/mes/año -->
                            <td><?= date('d/m/Y', strtotime($c['fecha'])) ?></td>

                            <?php
                            /**
                             * ESTATUS DE LA CANALIZACION
                             */
                            ?>

                            <!-- Muestra el estatus con una etiqueta de color -->
                            <td>
                                <span class="badge bg-<?= $colorEstatus ?>"><?= $estatus ?></span>
                            </td>

                            <?php
                            /**
                             * ACCIONES DISPONIBLES
                             * Permite responder o visualizar el
                             * formulario asociado a la canalizacion.
                             */
                            ?>

                            <!-- Columna de accion -->
                            <td>
                                <?php if ($mostrarResponder): ?>
                                    <a href="index.php?m=formulario&a=abrir&id=<?= $c['id_canalizacion'] ?>"
                                       class="btn btn-warning btn-sm">
                                       Responder
                                    </a>
                                <?php elseif ($mostrarVer): ?>
                                    <a href="index.php?m=formulario&a=abrir&id=<?= $c['id_canalizacion'] ?>"
                                       class="btn btn-outline-secondary btn-sm">
                                       Ver
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted small">No disponible</span>
                                <?php endif; ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else : ?>

                    <?php
                    /**
                     * MENSAJE CUANDO NO EXISTEN REGISTROS
                     */
                    ?>

                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <strong>Por el momento no se han realizado canalizaciones de tus tutorados.</strong>
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>
        </div>

    </div>
</div>