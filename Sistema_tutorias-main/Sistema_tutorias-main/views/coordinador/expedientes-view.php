<?php
/**
 * ===========================================================
 * @file expedientes-view.php
 * -----------------------------------------------------------
 * Vista utilizada en el modulo coordinador para mostrar
 * el listado de expedientes de alumnos registrados
 * dentro del sistema de SISTEMA_TUTORIAS.
 *
 * Esta vista permite aplicar filtros por semestre,
 * carrera y sede para localizar alumnos especificos.
 * Los resultados se muestran en una tabla que permite
 * acceder a los formularios y canalizaciones del alumno.
 *
 * @var array $semestres Lista de semestres disponibles
 * @var array $carreras Lista de carreras registradas
 * @var array $sedes Lista de sedes disponibles
 * @var array $resultados Lista de alumnos filtrados
 * ===========================================================
 */
?>

<!-- Incluir CSS especifico para la vista de expedientes -->
<link rel="stylesheet" href="public/assets/css/expedientes-coordinador.css?v=1.2">

<div id="contenido-principal">
    <?php
    /**
     * -----------------------------------------------------------
     * TITULO DE LA SECCION
     * -----------------------------------------------------------
     * Indica que se muestran los archivos o expedientes
     * de alumnos disponibles para consulta.
     */
    ?>
    <h2>Archivos</h2>

    <!--FILTROS-->
    <form id="filtros-expediente" method="GET" class="form-filtros" action="index.php">
        <?php
        /**
         * -----------------------------------------------------------
         * CAMPOS OCULTOS DEL FORMULARIO
         * -----------------------------------------------------------
         * Mantienen el modulo y la accion para que el
         * controlador procese correctamente la solicitud.
         */
        ?>
        <!-- Mantener el modulo y la accion para que el formulario funcione correctamente -->
        <input type="hidden" name="m" value="coordinador">
        <input type="hidden" name="a" value="expediente_alumnado">
        <?php
        /**
         * -----------------------------------------------------------
         * FILTRO POR SEMESTRE
         * -----------------------------------------------------------
         * Permite seleccionar un semestre especifico
         * para filtrar los resultados.
         */
        ?>
        <!-- Seleccion de semestre -->
        <select name="semestre">
            <option value="">Semestre</option>
            <?php foreach ($semestres as $s): ?>
                <option value="<?= $s['id_semestre'] ?>"
                    <?= ($_GET['semestre'] ?? '') == $s['id_semestre'] ? 'selected' : '' ?>>
                    <?= $s['numero'] ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php
        /**
         * -----------------------------------------------------------
         * FILTRO POR CARRERA
         * -----------------------------------------------------------
         * Permite seleccionar una carrera para limitar
         * los resultados mostrados.
         */
        ?>
        <!-- Seleccion de carrera -->
        <select name="carrera">
            <option value="">Carrera</option>
            <?php foreach ($carreras as $c): ?>
                <option value="<?= $c['id_carrera'] ?>"
                    <?= ($_GET['carrera'] ?? '') == $c['id_carrera'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php
        /**
         * -----------------------------------------------------------
         * FILTRO POR SEDE
         * -----------------------------------------------------------
         * Permite seleccionar la sede academica
         * para refinar la busqueda.
         */
        ?>
        <!-- Seleccion de sede -->
        <select name="sede">
            <option value="">Sede</option>
            <?php foreach ($sedes as $s): ?>
                <option value="<?= $s['id_sede'] ?>"
                    <?= ($_GET['sede'] ?? '') == $s['id_sede'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($s['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php
        /**
         * -----------------------------------------------------------
         * BOTON PARA APLICAR FILTROS
         * -----------------------------------------------------------
         * Envia el formulario para obtener los resultados
         * filtrados desde el controlador.
         */
        ?>
        <!-- Boton para aplicar filtros -->
        <button type="submit">Buscar</button>

    </form>
    <?php
    /**
     * -----------------------------------------------------------
     * TABLA DE RESULTADOS
     * -----------------------------------------------------------
     * Muestra la lista de alumnos que cumplen con los
     * filtros aplicados en el formulario.
     */
    ?>
    <!--TABLA DE RESULTADOS-->
    <table class="tabla-expedientes">

        <thead>
            <tr>
                <th>Nombre</th>
                <th>Carrera</th>
                <th>Sede</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            <?php
            /**
             * -----------------------------------------------------------
             * VALIDACION DE RESULTADOS
             * -----------------------------------------------------------
             * Se verifica si existen registros para mostrar
             * en la tabla.
             */
            ?>
            <!-- Comprobar si hay resultados -->
            <?php if (!empty($resultados)): ?>
                <?php
                /**
                 * RECORRER LISTA DE ALUMNOS
                 */
                ?>
                <!-- Recorrer cada alumno -->
                <?php foreach ($resultados as $r): ?>

                    <tr>

                        <td><?= htmlspecialchars($r['nombre'] . ' ' . $r['apellidos']) ?></td>
                        <td><?= htmlspecialchars($r['carrera']) ?></td>
                        <td><?= htmlspecialchars($r['sede']) ?></td>

                        <td class="acciones">
                            <?php
                            /**
                             * BOTON PARA VER FORMULARIOS DEL ALUMNO
                             */
                            ?>
                            <!-- Boton para ver los formularios del alumno -->
                            <a href="index.php?m=coordinador&a=formularios_alumno&id_alumno=<?= $r['id_alumno'] ?>"
                               class="btn-naranja">
                               Formularios
                            </a>
                            <?php
                            /**
                             * BOTON PARA VER CANALIZACIONES DEL ALUMNO
                             */
                            ?>
                            <!-- Boton para ver las canalizaciones del alumno -->
                            <a class="btn-ver"
                               href="index.php?m=coordinador&a=canalizacionesAlumno&id=<?= $r['id_alumno'] ?>">
                               Canalizaciones
                            </a>

                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>
                <?php
                /**
                 * MENSAJE MOSTRADO CUANDO NO EXISTEN RESULTADOS
                 */
                ?>
                <!-- Mensaje si no hay resultados -->
                <tr>
                    <td colspan="4" style="text-align:center;">
                        No se encontraron resultados
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</div>