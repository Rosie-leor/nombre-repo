<?php
/**
 * ===========================================================
 * @file canalizacion-nueva-view.php
 * -----------------------------------------------------------
 * Vista utilizada en el modulo maestro para registrar
 * una nueva canalizacion dentro del sistema de SISTEMA_TUTORIAS.
 *
 * El formulario permite seleccionar la materia, el alumno,
 * la fecha de la canalizacion y el motivo por el cual se
 * realiza el proceso de canalizacion academica.
 *
 * @var array $materias Lista de materias asignadas al maestro
 * @var array $alumnos Lista de alumnos disponibles para canalizacion
 * ===========================================================
 */
?>

<!-- Se enlaza la hoja de estilos especifica para canalizaciones del alumno -->
<link rel="stylesheet" href="/proyecto-SISTEMA_TUTORIAS-mvc/public/assets/css/canalizaciones.css">

<?php
/**
 * CONTENEDOR PRINCIPAL DE LA VISTA
 * Agrupa el formulario para el registro de una nueva canalizacion.
 */
?>

<!-- Contenedor principal de la seccion -->
<div class="container mt-4">
    <h3>Nueva Canalización</h3>

    <?php
    /**
     * FORMULARIO DE REGISTRO DE CANALIZACION
     * Permite enviar los datos al controlador maestro
     * para guardar la nueva canalizacion en el sistema.
     */
    ?>

    <!-- Formulario para crear una nueva canalizacion -->
    <form action="/proyecto-SISTEMA_TUTORIAS-mvc/index.php?m=maestro&a=guardar_canalizacion" method="POST">

        <?php
        /**
         * SELECCION DE MATERIA
         * Muestra las materias asignadas al maestro
         * para seleccionar la materia relacionada con
         * la canalizacion.
         */
        ?>

        <!--SELECCION DE LA MATERIA-->
        <div class="mb-3">
            <label>Materia</label>
            <select name="materia" class="form-select" required>
                <option value="">Seleccione...</option>

                <?php
                /**
                 * RECORRER MATERIAS
                 * Se muestran todas las materias disponibles
                 * para el maestro autenticado.
                 */
                ?>

                <?php foreach ($materias as $m): ?>
                    <!-- Se muestran todas las materias asignadas al maestro -->
                    <option value="<?= $m['id_materia'] ?>">
                        <?= $m['nombre_materia'] ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <?php
        /**
         * SELECCION DE ALUMNO
         * Permite seleccionar el alumno al que se le
         * realizara la canalizacion academica.
         */
        ?>

        <!--SELECCION DEL ALUMNO-->
        <div class="mb-3">
            <label>Alumno</label>
            <select name="alumno" class="form-select" required>
                <option value="">Seleccione...</option>

                <?php
                /**
                 * RECORRER LISTA DE ALUMNOS
                 * Se muestran los alumnos disponibles
                 * dentro del sistema.
                 */
                ?>

                <?php foreach ($alumnos as $alumno): ?>
                    <option value="<?= $alumno['id_alumno'] ?>">
                        <?= htmlspecialchars($alumno['nombre_completo']) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <?php
        /**
         * FECHA DE CANALIZACION
         * Campo para seleccionar la fecha en la que
         * se realiza la canalizacion del alumno.
         */
        ?>

        <!-- FECHA DE LA CANALIZACION -->
        <div class="mb-3">
            <label>Fecha</label>
            <!-- Campo para seleccionar la fecha de la canalización -->
            <input type="date" name="fecha" class="form-control" required>
        </div>

        <?php
        /**
         * MOTIVO DE LA CANALIZACION
         * Area de texto donde el maestro describe
         * la problematica o razon de la canalizacion.
         */
        ?>

        <!--MOTIVO DE LA CANALIZACION-->
        <div class="mb-3">
            <label>Motivo</label>
            <!-- Área donde el maestro escribe el motivo de la canalización -->
            <textarea name="motivo" class="form-control" required></textarea>
        </div>

        <?php
        /**
         * BOTONES DE ACCION
         * Permiten guardar la canalizacion o cancelar
         * el registro y regresar a la vista anterior.
         */
        ?>

        <!--BOTONES DE ACCION-->
        <!-- Boton para guardar la canalizacion -->
        <button class="btn btn-success">Guardar</button>

        <!-- Boton para regresar sin guardar -->
        <a href="/proyecto-SISTEMA_TUTORIAS-mvc/index.php?m=maestro&a=canalizaciones" class="btn btn-secondary">Cancelar</a>

    </form>
</div>