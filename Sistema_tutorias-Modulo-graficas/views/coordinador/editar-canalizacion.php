<?php
/**
 * ===========================================================
 * @file editar-canalizacion-view.php
 * -----------------------------------------------------------
 * Vista utilizada en el modulo coordinador para permitir
 * la edicion de una canalizacion registrada en el SISTEMA_TUTORIAS.
 *
 * Esta vista muestra un formulario con los datos actuales
 * de la canalizacion seleccionada para que el coordinador
 * pueda modificar informacion como fecha, materia,
 * motivo y estatus del proceso.
 *
 * En caso de que no exista la canalizacion solicitada,
 * se muestra un mensaje informando que no fue encontrada.
 *
 * @var array $canalizacion Datos de la canalizacion a editar
 * ===========================================================
 */
?>

<!-- Incluir CSS especifico para esta vista -->
<link rel="stylesheet" href="/SISTEMA_TUTORIAS/public/assets/css/editar-canalizacion-coordinador.css">

<div class="edit-container">
    <?php
    /**
     * -----------------------------------------------------------
     * TITULO DE LA VISTA
     * -----------------------------------------------------------
     * Indica que el usuario se encuentra en la seccion
     * de edicion de canalizaciones.
     */
    ?>
    <h2>Editar Canalización</h2>
    <?php
    /**
     * -----------------------------------------------------------
     * VALIDACION DE EXISTENCIA DE LA CANALIZACION
     * -----------------------------------------------------------
     * Se verifica si el arreglo $canalizacion contiene
     * informacion antes de mostrar el formulario de edicion.
     */
    ?>
    <?php if (!empty($canalizacion)): ?>
        <?php
        /**
         * -----------------------------------------------------------
         * FORMULARIO DE ACTUALIZACION
         * -----------------------------------------------------------
         * Permite modificar los datos de la canalizacion
         * y enviarlos al controlador para actualizar el registro.
         */
        ?>
        <form class="edit-form" method="POST" action="index.php?m=coordinador&a=actualizar_canalizacion">

            <!-- ID de la canalizacion oculto (necesario para actualizar) -->
            <input type="hidden" name="id_canalizacion" 
                   value="<?= htmlspecialchars($canalizacion['id_canalizacion'] ?? '') ?>">

            <!--FECHA-->
            <label for="fecha">Fecha:</label>
            <input type="date" name="fecha" required
                   value="<?= htmlspecialchars($canalizacion['fecha'] ?? '') ?>">

            <!--MATERIA-->
            <label for="materia">Materia canalizada:</label>
            <input type="text" name="materia" required
                   value="<?= htmlspecialchars($canalizacion['materia'] ?? '') ?>">

            <!--MOTIVO-->
            <label for="motivo">Motivo:</label>
            <textarea name="motivo" required><?= htmlspecialchars($canalizacion['motivo'] ?? '') ?></textarea>

            <!--ESTATUS-->
            <label for="estatus">Estatus:</label>
            <select name="estatus" required>

                <option value="Pendiente" 
                    <?= ($canalizacion['estatus'] ?? '') === 'Pendiente' ? 'selected' : '' ?>>
                    Pendiente
                </option>

                <option value="En proceso" 
                    <?= ($canalizacion['estatus'] ?? '') === 'En proceso' ? 'selected' : '' ?>>
                    En proceso
                </option>

                <option value="Atendida" 
                    <?= ($canalizacion['estatus'] ?? '') === 'Atendida' ? 'selected' : '' ?>>
                    Atendida
                </option>

            </select>
             <?php
            /**
             * BOTON PARA GUARDAR LOS CAMBIOS REALIZADOS
             */
            ?>
            <button type="submit" class="btn-guardar">Guardar cambios</button>

        </form>
        <?php
        /**
         * BOTON PARA REGRESAR AL LISTADO DE CANALIZACIONES
         */
        ?>
        <a class="btn-regresar" href="index.php?m=coordinador&a=canalizaciones">Volver</a>

    <?php else: ?>
        <?php
        /**
         * MENSAJE MOSTRADO CUANDO NO SE ENCUENTRA
         * LA CANALIZACION SOLICITADA
         */
        ?>
        <p>No se encontró la canalización solicitada.</p>

    <?php endif; ?>

</div>