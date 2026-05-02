<?php
/**
 * ===========================================================
 * @file canalizaciones-view.php
 * -----------------------------------------------------------
 * Vista utilizada en el modulo maestro para mostrar la lista
 * de canalizaciones registradas en el sistema de SISTEMA_TUTORIAS.
 *
 * Esta vista permite:
 * - Visualizar canalizaciones registradas
 * - Consultar informacion del alumno y materia
 * - Ver el estatus del proceso de canalizacion
 * - Acceder al formulario asociado
 * - Eliminar una canalizacion
 *
 * @var array $canalizaciones Lista de canalizaciones del maestro
 * @var string $_SESSION['tipo_usuario'] Rol del usuario autenticado
 * ===========================================================
 */
?>

<link rel="stylesheet" href="/proyecto-SISTEMA_TUTORIAS-mvc/public/assets/css/canalizaciones.css">

<?php
/**
 * CONTENEDOR PRINCIPAL DE LA VISTA
 * Contiene la tabla con las canalizaciones registradas.
 */
?>

<div class="container mt-4">

    <h3 class="mb-4 fw-bold">Mis Canalizaciones</h3>

    <?php
    /**
     * BOTON PARA CREAR NUEVA CANALIZACION
     * Redirige al formulario para registrar una nueva canalizacion.
     */
    ?>

    <div class="text-end mb-3">
        <a href="/proyecto-SISTEMA_TUTORIAS-mvc/index.php?m=maestro&a=canalizacion_nueva"
           class="btn btn-outline-primary">
            + Agregar Canalización
        </a>
    </div>

    <?php
    /**
     * TABLA DE CANALIZACIONES
     * Muestra la informacion registrada de cada canalizacion.
     */
    ?>

    <div class="table-responsive">
        <table class="table align-middle">

            <thead class="bg-secondary text-white text-center">
                <tr>
                    <th>Alumno</th>
                    <th>Materia</th>
                    <th>Fecha</th>
                    <th>Motivo</th>
                    <th>Estatus</th>
                    <th>Documento</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

            <?php if (!empty($canalizaciones)) : ?>

                <?php
                /**
                 * RECORRER LISTA DE CANALIZACIONES
                 * Se muestran los datos de cada registro.
                 */
                ?>

                <?php foreach ($canalizaciones as $c): ?>
                    <tr>

                        <!-- Nombre del alumno -->
                        <td><?= htmlspecialchars($c['alumno']) ?></td>

                        <!-- Materia canalizada -->
                        <td><?= htmlspecialchars($c['materia']) ?></td>

                        <!-- Fecha formateada -->
                        <td class="text-center"><?= date('d/m/Y', strtotime($c['fecha'])) ?></td>

                        <!-- Motivo de la canalizacion -->
                        <td><?= htmlspecialchars($c['motivo']) ?></td>

                        <!-- Estatus con color -->
                        <td class="text-center">

                            <?php
                            /**
                             * ASIGNAR COLOR SEGUN ESTATUS
                             * Se utiliza una clase de badge para representar
                             * visualmente el estado de la canalizacion.
                             */
                            $estatus = $c['estatus'];

                            $badgeClass = match($estatus) {
                                'Pendiente'  => 'bg-secondary',
                                'En proceso' => 'bg-warning text-dark',
                                'Atendida'   => 'bg-success',
                                default      => 'bg-dark'
                            };
                            ?>

                            <span class="badge <?= $badgeClass ?>"><?= $estatus ?></span>
                        </td>

                        <!-- Boton Responder / Ver segun rol y estatus -->
                        <td class="text-center">

                            <?php
                            /**
                             * CONTROL DE BOTON DOCUMENTO
                             * Determina si el usuario puede responder o
                             * solo visualizar el formulario asociado.
                             */

                            $btnClass = 'btn-outline-secondary';
                            $btnText  = 'Ver';

                            // Rol actual del usuario
                            $rol = $_SESSION['tipo_usuario'];

                            if ($rol === 'maestro' && $estatus === 'Pendiente') {
                                $btnClass = 'btn-outline-warning';
                                $btnText  = 'Responder/Ver';
                            } elseif ($rol === 'tutor' && $estatus === 'En proceso') {
                                $btnClass = 'btn-outline-warning';
                                $btnText  = 'Responder/Ver';
                            } elseif ($rol === 'coordinador' && $estatus === 'Atendida') {
                                $btnClass = 'btn-outline-warning';
                                $btnText  = 'Responder/Ver';
                            }
                            ?>

                            <a href="index.php?m=formulario&a=abrir&id=<?= $c['id_canalizacion'] ?>"
                               class="btn <?= $btnClass ?> btn-sm">
                               <?= $btnText ?>
                            </a>
                        </td>

                        <!-- Boton eliminar canalizacion -->
                        <td class="text-center">

                            <?php
                            /**
                             * BOTON ELIMINAR
                             * Abre un modal de confirmacion antes de eliminar
                             * el registro de canalizacion.
                             */
                            ?>

                            <button
                                class="btn btn-outline-danger btn-sm btn-eliminar"
                                data-id="<?= $c['id_canalizacion'] ?>">
                                Eliminar
                            </button>

                        </td>

                    </tr>
                <?php endforeach; ?>

            <?php else : ?>

                <?php
                /**
                 * MENSAJE CUANDO NO EXISTEN CANALIZACIONES
                 */
                ?>

                <tr>
                    <td colspan="7" class="text-center py-4">
                        <div class="alert alert-info mb-0">
                            Aún no se asignan canalizaciones
                        </div>
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>
    </div>
</div>

<?php
/**
 * ===========================================================
 * MODAL DE CONFIRMACION
 * -----------------------------------------------------------
 * Se utiliza para confirmar la eliminacion de una canalizacion
 * antes de ejecutar la accion en el controlador.
 * ===========================================================
 */
?>

<!-- Modal Confirmación -->
<div id="modalConfirmacion" class="modal-confirmacion">
    <div class="modal-contenido">
        <h4 class="mb-3">Confirmar eliminacion</h4>
        <p>¿Seguro que deseas eliminar esta canalizacion?</p>

        <form id="formEliminar" method="POST"
              action="/proyecto-SISTEMA_TUTORIAS-mvc/index.php?m=maestro&a=eliminar_canalizacion">

            <input type="hidden" id="inputId" name="id">

            <div class="d-flex justify-content-end gap-2 mt-4">
                <button type="button" id="btnCancelar" class="btn btn-secondary">
                    Cancelar
                </button>
                <button type="submit" class="btn btn-danger">
                    Eliminar
                </button>
            </div>
        </form>
    </div>
</div>

<?php
/**
 * SCRIPT DE CONTROL DEL MODAL
 * Maneja la apertura del modal y la asignacion
 * del id de la canalizacion a eliminar.
 */
?>

<script src="/proyecto-SISTEMA_TUTORIAS-mvc/public/assets/js/canalizaciones-modal.js"></script>
