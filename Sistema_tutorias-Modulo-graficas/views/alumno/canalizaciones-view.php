<?php 
/**
 * ===========================================================
 * CANALIZACIONES VIEW
 * -----------------------------------------------------------
 * Vista encargada de mostrar al alumno el listado de
 * canalizaciones registradas dentro del sistema.
 * La informacion incluye fecha, materia canalizada,
 * motivo de la canalizacion y estatus actual.
 * Hola 
 * ===========================================================
 */
?>

<!-- Se enlaza la hoja de estilos especifica para canalizaciones del alumno -->
<link rel="stylesheet" href="/SISTEMA_TUTORIAS/public/assets/css/canalizaciones-alumno.css">

<!-- Contenedor principal de la seccion -->
<div class="canalizaciones-container">
    
    <!-- Titulo y descripcion -->
    <h2>Mis canalizaciones</h2>
    <p>Seguimiento de la canalizacion y observaciones del tutor</p>

    <?php if (!empty($canalizaciones)) : ?>
        <!-- Si existen canalizaciones, se muestra la tabla -->
        <table class="canalizaciones-table">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Materia canalizada</th>
                    <th>Motivo</th>
                    <th>Estatus</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                /**
                 * ===========================================================
                 * DEFINICION DE CLASES CSS PARA ESTATUS
                 * -----------------------------------------------------------
                 * Se asigna una clase CSS dependiendo del estatus
                 * de la canalizacion para mostrar diferentes estilos.
                 * ===========================================================
                 */
                $estatus_clases = [
                    'En proceso' => 'en-proceso',
                    'Pendiente' => 'pendiente',
                    'Atendida' => 'atendida'
                ];

                /**
                 * ===========================================================
                 * RECORRIDO DE CANALIZACIONES
                 * -----------------------------------------------------------
                 * Se recorren todos los registros de canalizaciones
                 * obtenidos desde el controlador para mostrarlos
                 * dentro de la tabla.
                 * ===========================================================
                 */
                foreach($canalizaciones as $c): 
                    $clase = $estatus_clases[$c['estatus']] ?? '';
                ?>
                <tr>
                    <!-- Mostrar la fecha en formato dia/mes/año o '-' si no existe -->
                    <td><?= !empty($c['fecha']) ? date('d/m/Y', strtotime($c['fecha'])) : '-' ?></td>
                    <td><?= htmlspecialchars($c['materia']) ?></td>
                    <td><?= htmlspecialchars($c['motivo']) ?></td>

                    <!-- Mostrar el estatus con un color segun su clase -->
                    <td>
                        <span class="estatus <?= $clase ?>">
                            <?= htmlspecialchars($c['estatus']) ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php else: ?>
        <!-- Mensaje cuando no existen canalizaciones -->
        <div class="alert alert-secondary text-center">
            No tienes canalizaciones registradas.
        </div>
    <?php endif; ?>
</div>