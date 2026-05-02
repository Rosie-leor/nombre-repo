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

    <form class="row g-2 align-items-center mb-3" onsubmit="return false;">
        <div class="col-md-6">
            <input
                type="search"
                id="filtro-canalizaciones"
                class="form-control"
                placeholder="Buscar por alumno, materia, maestro, fecha o estatus"
                aria-label="Filtrar canalizaciones"
            >
        </div>

        <div class="col-md-4">
            <select id="filtro-estatus-canalizaciones" class="form-select" aria-label="Filtrar por estatus">
                <option value="">Todos los estatus</option>
                <option value="Pendiente">Pendiente</option>
                <option value="En proceso">En proceso</option>
                <option value="Atendida">Atendida</option>
            </select>
        </div>

        <div class="col-md-2 d-grid">
            <button type="button" id="limpiar-filtros-canalizaciones" class="btn btn-outline-secondary">
                Limpiar
            </button>
        </div>
    </form>

    <table class="table" id="tabla-canalizaciones">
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

        <tbody id="tabla-canalizaciones-body">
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
                    <?php
                        $estatus = $c['estatus'] ?? '-';

                        $color = match($estatus) {
                            'Pendiente' => 'info',
                            'En proceso' => 'warning',
                            'Atendida' => 'success',
                            default => 'secondary'
                        };
                    ?>

                    <tr class="fila-canalizacion" data-estatus="<?= htmlspecialchars($estatus) ?>">
                        <!-- Nombre del alumno -->
                        <td><?= htmlspecialchars($c['alumno'] ?? '-') ?></td>

                        <!-- Nombre de la materia -->
                        <td><?= htmlspecialchars($c['materia'] ?? '-') ?></td>

                        <!-- Maestro a cargo (si existe, sino guion) -->
                        <td><?= htmlspecialchars($c['maestro'] ?? '-') ?></td>

                        <!-- Fecha formateada -->
                        <td><?= !empty($c['fecha']) ? date('d/m/Y', strtotime($c['fecha'])) : '-' ?></td>

                        <!-- Estatus con badge de color -->
                        <td>
                            <span class="badge bg-<?= $color ?>"><?= htmlspecialchars($estatus) ?></span>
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

                <tr id="sin-coincidencias-canalizaciones" style="display: none;">
                    <td colspan="7" class="text-center">No se encontraron coincidencias con el filtro.</td>
                </tr>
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

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputBusqueda = document.getElementById('filtro-canalizaciones');
        const selectEstatus = document.getElementById('filtro-estatus-canalizaciones');
        const botonLimpiar = document.getElementById('limpiar-filtros-canalizaciones');
        const filas = Array.from(document.querySelectorAll('#tabla-canalizaciones-body .fila-canalizacion'));
        const filaSinCoincidencias = document.getElementById('sin-coincidencias-canalizaciones');

        if (!inputBusqueda || !selectEstatus || filas.length === 0) {
            return;
        }

        function normalizarTexto(valor) {
            return (valor || '')
                .toString()
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .trim();
        }

        function aplicarFiltros() {
            const busqueda = normalizarTexto(inputBusqueda.value);
            const estatusSeleccionado = normalizarTexto(selectEstatus.value);
            let visibles = 0;

            filas.forEach(function (fila) {
                const textoFila = normalizarTexto(fila.textContent);
                const estatusFila = normalizarTexto(fila.dataset.estatus);

                const coincideBusqueda = busqueda === '' || textoFila.includes(busqueda);
                const coincideEstatus = estatusSeleccionado === '' || estatusFila === estatusSeleccionado;
                const mostrar = coincideBusqueda && coincideEstatus;

                fila.style.display = mostrar ? '' : 'none';

                if (mostrar) {
                    visibles++;
                }
            });

            if (filaSinCoincidencias) {
                filaSinCoincidencias.style.display = visibles === 0 ? '' : 'none';
            }
        }

        inputBusqueda.addEventListener('input', aplicarFiltros);
        selectEstatus.addEventListener('change', aplicarFiltros);
        botonLimpiar.addEventListener('click', function () {
            inputBusqueda.value = '';
            selectEstatus.value = '';
            aplicarFiltros();
        });
    });
</script>
