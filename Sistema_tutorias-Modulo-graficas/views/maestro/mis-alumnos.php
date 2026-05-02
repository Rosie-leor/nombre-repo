<?php
/**
 * ===========================================================
 * @file mis-alumnos-view.php
 * -----------------------------------------------------------
 * Vista utilizada en el modulo maestro para mostrar la lista
 * de alumnos asignados al docente dentro del sistema.
 *
 * La vista permite:
 * - Visualizar alumnos asignados al maestro
 * - Aplicar filtros por semestre, sede y carrera
 * - Consultar informacion academica del alumno
 * - Acceder a la accion de canalizacion
 *
 * @var array $alumnos Lista de alumnos asignados al maestro
 * ===========================================================
 */
?>

<!-- Se enlaza la hoja de estilos especifica para canalizaciones del alumno -->
<link rel="stylesheet" href="/SISTEMA_TUTORIAS/public/assets/css/global-maestro.css">

<?php
/**
 * CONTENEDOR PRINCIPAL
 * Agrupa todos los elementos visuales de la vista.
 */
?>

<!-- Contenedor principal de la seccion -->
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12">

            <?php
            /**
             * TARJETA PRINCIPAL
             * Contiene la lista completa de alumnos asignados.
             */
            ?>

            <!-- tarjeta principal que contiene toda la lista de alumnos -->
            <div class="card shadow mb-4">

                <?php
                /**
                 * ENCABEZADO DE LA TARJETA
                 * Muestra el titulo de la seccion y el numero
                 * total de alumnos registrados.
                 */
                ?>

                <!-- encabezado de la tarjeta con titulo y contador -->
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="m-0 text-primary">Alumnos</h4>
                    <span class="badge bg-primary"><?= count($alumnos) ?> alumnos</span>
                </div>

                <?php
                /**
                 * CUERPO DE LA TARJETA
                 * Contiene filtros y tabla de resultados.
                 */
                ?>

                <!-- cuerpo de la tarjeta donde va el contenido -->
                <div class="card-body">

                    <?php
                    /**
                     * OBTENER LISTA UNICA DE CARRERAS
                     * Se genera una lista de carreras sin duplicados
                     * a partir de los datos de los alumnos.
                     */
                    $carreras = array_unique(array_column($alumnos, 'carrera'));
                    sort($carreras);
                    ?>

                    <?php
                    /**
                     * FORMULARIO DE FILTROS
                     * Permite filtrar la lista de alumnos por
                     * semestre, sede y carrera.
                     */
                    ?>

                    <!-- formulario para aplicar filtros a la lista de alumnos -->
                    <form method="GET" class="d-flex flex-wrap mb-4">

                        <!-- se envia el modulo y la accion al controlador -->
                        <input type="hidden" name="m" value="maestro">
                        <input type="hidden" name="a" value="mis_alumnos">

                        <?php
                        /**
                         * FILTRO POR SEMESTRE
                         */
                        ?>

                        <!-- filtro por semestre -->
                        <div class="form-group mx-2 mb-2">
                            <label>Semestre</label>
                            <select name="semestre" class="form-select">
                                <option value="">Todos</option>
                                <?php for ($i=1; $i<=10; $i++): ?>
                                    <option value="<?= $i ?>" <?= (isset($_GET['semestre']) && $_GET['semestre']==$i)?'selected':'' ?>>
                                        <?= $i ?>°
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <?php
                        /**
                         * FILTRO POR SEDE
                         */
                        ?>

                        <!-- filtro por sede -->
                        <div class="form-group mx-2 mb-2">
                            <label>Sede</label>
                            <select name="sede" class="form-select">
                                <option value="">Todas</option>
                                <option value="alamo" <?= (isset($_GET['sede']) && $_GET['sede']=='alamo')?'selected':'' ?>>Alamo</option>
                                <option value="xoyotitla" <?= (isset($_GET['sede']) && $_GET['sede']=='xoyotitla')?'selected':'' ?>>Xoyotitla</option>
                            </select>
                        </div>

                        <?php
                        /**
                         * FILTRO POR CARRERA
                         */
                        ?>

                        <!-- filtro por carrera -->
                        <div class="form-group mx-2 mb-2">
                            <label>Carrera</label>
                            <select name="carrera" class="form-select">
                                <option value="">Todas</option>
                                <?php foreach($carreras as $c): ?>
                                    <option value="<?= $c ?>" <?= (isset($_GET['carrera']) && $_GET['carrera']==$c)?'selected':'' ?>>
                                        <?= $c ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <?php
                        /**
                         * BOTON PARA APLICAR FILTROS
                         */
                        ?>

                        <!-- boton para enviar el formulario y aplicar los filtros -->
                        <div class="form-group mx-2 mb-2 align-self-end">
                            <button type="submit" class="btn btn-primary">Filtrar</button>
                        </div>

                    </form>

                    <?php
                    /**
                     * MENSAJE CUANDO NO EXISTEN RESULTADOS
                     */
                    ?>

                    <!-- mensaje que se muestra si no hay alumnos despues de filtrar -->
                    <?php if(empty($alumnos)): ?>
                        <div class="alert alert-info text-center">
                            <i class="fas fa-info-circle"></i> No se encontraron alumnos.
                        </div>
                    <?php else: ?>

                        <?php
                        /**
                         * TABLA DE ALUMNOS
                         * Muestra los datos academicos de cada alumno
                         * asignado al maestro.
                         */
                        ?>

                        <!-- tabla responsiva con la lista de alumnos -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">

                                <!-- encabezados de la tabla -->
                                <thead class="thead-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Matrícula</th>
                                        <th>Nombre Completo</th>
                                        <th>Carrera</th>
                                        <th>Semestre</th>
                                        <th>Sede</th>
                                        <th>Materias</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>

                                <?php
                                /**
                                 * CUERPO DE LA TABLA
                                 * Se recorren todos los alumnos para mostrar
                                 * su informacion dentro de la tabla.
                                 */
                                ?>

                                <!-- cuerpo de la tabla con los datos de cada alumno -->
                                <tbody>
                                    <?php $n=1; foreach($alumnos as $a): ?>
                                        <tr>

                                            <td><?= $n++ ?></td>

                                            <!-- matricula del alumno -->
                                            <td><span class="badge bg-secondary"><?= $a['matricula'] ?></span></td>

                                            <!-- nombre completo del alumno -->
                                            <td><strong><?= $a['nombre_completo'] ?></strong></td>

                                            <!-- carrera del alumno -->
                                            <td><?= $a['carrera'] ?></td>

                                            <!-- semestre del alumno -->
                                            <td><span class="badge bg-info"><?= $a['semestre'] ?>°</span></td>

                                            <!-- sede donde estudia el alumno -->
                                            <td><span class="badge bg-warning"><?= ucfirst($a['sede']) ?></span></td>

                                            <!-- materias que cursa con el maestro -->
                                            <td><?= $a['materias_nombres'] ?></td>

                                            <?php
                                            /**
                                             * ACCIONES DISPONIBLES
                                             * Permite canalizar al alumno hacia el
                                             * modulo correspondiente.
                                             */
                                            ?>

                                            <!-- columna de acciones disponibles -->
                                            <td class="text-center">
                                                <!-- boton para canalizar al alumno -->
                                                <a href="?m=maestro&a=canalizaciones&id=<?= $a['id_alumno'] ?>" 
                                                   class="btn btn-info btn-sm">
                                                    <i class="fas fa-exchange-alt"></i> Canalizar
                                                </a>
                                            </td>

                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>

                            </table>
                        </div>

                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
/**
 * SCRIPT DE FUNCIONALIDAD
 * Maneja funciones dinamicas relacionadas con
 * la tabla de alumnos.
 */
?>

<!-- script js que maneja funcionalidades dinamicas de la tabla -->
<script src="/SISTEMA_TUTORIAS/public/assets/js/alumnos-maestro.js"></script>
