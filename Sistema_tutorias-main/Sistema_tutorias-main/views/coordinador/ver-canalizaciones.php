<?php
/**
 * ===========================================================
 * @file ver-canalizacion-view.php
 * -----------------------------------------------------------
 * Vista utilizada en el modulo coordinador para mostrar
 * las canalizaciones asociadas a un alumno dentro del
 * sistema de SISTEMA_TUTORIAS.
 *
 * Esta vista presenta una lista con la informacion
 * principal de cada canalizacion registrada, incluyendo
 * fecha, materia, motivo y estatus del proceso.
 *
 * En caso de que el alumno no tenga canalizaciones
 * registradas, se muestra un mensaje informativo.
 *
 * @var array $canalizaciones Lista de canalizaciones
 * asociadas al alumno seleccionado.
 * ===========================================================
 */
?>

<!-- Incluir CSS especifico para canalizaciones -->
<link rel="stylesheet" href="/SISTEMA_TUTORIAS/public/assets/css/expediente-canalizacion.css">

<?php
/**
 * -----------------------------------------------------------
 * VALIDACION DE CANALIZACIONES
 * -----------------------------------------------------------
 * Se verifica si existen canalizaciones registradas
 * para el alumno antes de mostrar la informacion.
 */
?>

<!-- Comprobar si el alumno tiene canalizaciones registradas -->
<?php if (!empty($canalizaciones)): ?>

    <div class="contenedor-canalizaciones">
        <?php
        /**
         * TITULO DE LA SECCION
         * Indica que se muestran las canalizaciones
         * registradas del alumno.
         */
        ?>
        <h3>Canalizaciones del alumno</h3>
        <?php
        /**
         * LISTA DE CANALIZACIONES
         * Muestra cada canalizacion con su informacion
         * principal dentro de una lista.
         */
        ?>
        <!-- Lista de canalizaciones -->
        <ul>

            <?php
            /**
             * RECORRER CANALIZACIONES
             * Permite mostrar cada registro de canalizacion.
             */
            ?>

            <?php foreach ($canalizaciones as $c): ?>
                <li>

                    <!-- Mostrar fecha de la canalizacion -->
                    <strong>Fecha:</strong> <?= htmlspecialchars($c['fecha'] ?? '') ?> |

                    <!-- Mostrar materia canalizada -->
                    <strong>Materia:</strong> <?= htmlspecialchars($c['materia'] ?? '') ?> |

                    <!-- Mostrar motivo de la canalizacion -->
                    <strong>Motivo:</strong> <?= htmlspecialchars($c['motivo'] ?? 'No especificado') ?> |

                    <!-- Mostrar estatus de la canalizacion -->
                    <strong>Estatus:</strong> <?= htmlspecialchars($c['estatus'] ?? '') ?>

                </li>
            <?php endforeach; ?>

        </ul>

    </div>

<?php else: ?>

    <?php
    /**
     * MENSAJE CUANDO NO EXISTEN CANALIZACIONES
     * Se muestra cuando el alumno no tiene
     * canalizaciones registradas en el sistema.
     */
    ?>

    <!-- Mensaje si no hay canalizaciones -->
    <div class="alert alert-secondary text-center p-4 rounded shadow-sm fw-bold" role="alert">
        No hay canalizaciones para este alumno.
    </div>

<?php endif; ?>