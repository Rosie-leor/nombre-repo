<?php
/**
 * ===========================================================
 * @file expediente-alumno-view.php
 * -----------------------------------------------------------
 * Vista utilizada en el modulo tutor para mostrar el
 * expediente del alumnado asignado al tutor.
 * 
 * Cambio prueba
 *
 * Esta vista permite:
 * - Filtrar alumnos por semestre, carrera y sede
 * - Visualizar informacion academica basica
 * - Acceder a canalizaciones y formularios del alumno
 *
 * @var array $lista Lista de alumnos asignados al tutor
 * ===========================================================
 */
?>

<?php
/**
 * HOJA DE ESTILOS
 * Archivo CSS utilizado para aplicar estilos
 * a la vista del expediente del alumnado.
 */
?>

<!-- Enlace al archivo CSS para dar estilo a esta vista -->
<link rel="stylesheet" href="public/assets/css/tutor-canalizaciones.css?v=1.2">

<?php
/**
 * CONTENEDOR PRINCIPAL
 * Agrupa todo el contenido visual de la pagina.
 */
?>

<!-- Contenedor principal del contenido -->
<div id="contenido-principal">

    <?php
    /**
     * TITULO DE LA PAGINA
     * Encabezado principal de la vista.
     */
    ?>

    <!-- Titulo de la pagina -->
    <h2 class="text-start mb-4 fw-bold">Expediente del Alumnado</h2>

    <?php
    /**
     * FORMULARIO DE FILTROS
     * Permite filtrar la lista de alumnos por
     * semestre, carrera y sede.
     */
    ?>

    <!--FILTROS-->
    <form method="GET" class="form-filtros" action="index.php">

        <?php
        /**
         * PARAMETROS OCULTOS
         * Mantienen el modulo y la accion al aplicar filtros.
         */
        ?>

        <!-- Mantener modulo y accion en la URL -->
        <input type="hidden" name="m" value="tutor">
        <input type="hidden" name="a" value="expedienteAlumnado">

        <?php
        /**
         * FILTRO POR SEMESTRE
         */
        ?>

        <!-- Selector de semestre -->
        <select name="semestre">
            <option value="">Semestre</option>
            <?php for ($i = 1; $i <= 8; $i++): ?>
                <option value="<?= $i ?>" <?= ($_GET['semestre'] ?? '') == $i ? 'selected' : '' ?>>
                    <?= $i ?>
                </option>
            <?php endfor; ?>
        </select>

        <?php
        /**
         * FILTRO POR CARRERA
         */
        ?>

        <!-- Selector de carrera -->
        <select name="carrera">
            <option value="">Carrera</option>
            <option value="Ingenieria en Sistemas Computacionales"
                <?= ($_GET['carrera'] ?? '') == 'Ingenieria en Sistemas Computacionales' ? 'selected' : '' ?>>
                Ingeniería en Sistemas Computacionales
            </option>
            <option value="Otra carrera"
                <?= ($_GET['carrera'] ?? '') == 'Otra carrera' ? 'selected' : '' ?>>
                Otra carrera
            </option>
        </select>

        <?php
        /**
         * FILTRO POR SEDE
         */
        ?>

        <!-- Selector de sede -->
        <select name="sede">
            <option value="">Sede</option>
            <option value="xoyotitla" <?= ($_GET['sede'] ?? '') == 'xoyotitla' ? 'selected' : '' ?>>
                Xoyotitla
            </option>
            <option value="alamo" <?= ($_GET['sede'] ?? '') == 'alamo' ? 'selected' : '' ?>>
                Álamo
            </option>
        </select>

        <?php
        /**
         * BOTON PARA APLICAR FILTROS
         */
        ?>

        <!-- Boton para aplicar los filtros -->
        <button type="submit" class="btn-naranja">Buscar</button>
    </form>

    <?php
    /**
     * TABLA DE RESULTADOS
     * Muestra la lista de alumnos filtrados
     * segun los parametros seleccionados.
     */
    ?>

    <!--TABLA-->
    <div class="table-responsive">
        <table class="table align-middle mb-0 expediente-table">
            
            <?php
            /**
             * ENCABEZADO DE LA TABLA
             */
            ?>

            <!-- Encabezado de la tabla -->
            <thead>
                <tr class="text-center">
                    <th>Nombre</th>
                    <th>Carrera</th>
                    <th>Semestre</th>
                    <th>Sede</th>
                    <th>Acción</th>
                </tr>
            </thead>

            <tbody>

                <?php
                /**
                 * VALIDACION DE REGISTROS
                 * Verifica si existen alumnos en la lista.
                 */
                ?>

                <!-- Verifica si hay alumnos en la lista -->
                <?php if (!empty($lista)): ?>

                    <?php
                    /**
                     * RECORRIDO DE ALUMNOS
                     * Muestra cada alumno en una fila de la tabla.
                     */
                    ?>

                    <!-- Recorre cada alumno y muestra sus datos -->
                    <?php foreach ($lista as $alumno): ?>
                        <tr>

                            <?php
                            /**
                             * DATOS BASICOS DEL ALUMNO
                             */
                            ?>

                            <td class="fw-bold"><?= htmlspecialchars($alumno['nombre_completo']) ?></td>
                            <td><?= htmlspecialchars($alumno['carrera']) ?></td>
                            <td><?= htmlspecialchars($alumno['semestre']) ?></td>
                            <td><?= htmlspecialchars($alumno['sede']) ?></td>

                            <?php
                            /**
                             * ACCIONES DISPONIBLES
                             * Permite consultar canalizaciones
                             * o formularios del alumno.
                             */
                            ?>

                            <td class="text-center">
                                <!-- Botones de accion para cada alumno -->
                                <div class="d-flex justify-content-center gap-2 flex-wrap">

                                    <!-- Boton para ver canalizaciones del alumno -->
                                    <a href="index.php?m=tutor&a=canalizacionesAlumno&id=<?= $alumno['id_alumno'] ?>"
                                       class="btn btn-outline-warning btn-sm">
                                        Canalizaciones
                                    </a>

                                    <!-- Boton para ver formularios del alumno -->
                                    <a href="index.php?m=tutor&a=formularios_alumno&id_alumno=<?= $alumno['id_alumno'] ?>"
                                       class="btn-naranja btn-sm">
                                        Formularios
                                    </a>

                                </div>
                            </td>

                        </tr>
                    <?php endforeach; ?>

               <?php else: ?>

                    <?php
                    /**
                     * MENSAJES CUANDO NO EXISTEN RESULTADOS
                     * Diferencia entre filtros aplicados
                     * o ausencia total de alumnos.
                     */
                    ?>

                    <?php if(!empty($_GET['semestre']) || !empty($_GET['carrera']) || !empty($_GET['sede'])): ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 text-dark fw-bold">
                            No tienes tutorados con los filtros seleccionados.
                        </td>
                    </tr>
                    <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            No tienes alumnos asignados actualmente.
                        </td>
                    </tr>
                    <?php endif; ?>

                <?php endif; ?>

            </tbody>
        </table>
    </div>
</div>