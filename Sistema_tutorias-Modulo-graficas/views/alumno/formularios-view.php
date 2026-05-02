<!-- formularios-view -->
<link rel="stylesheet" href="/Sistema_tutorias/public/assets/css/formularios.css">

<?php
$rol = $_SESSION['tipo_usuario'] ?? 'alumno';
$modulo = ($rol === 'coordinador') ? 'coordinador' : ($rol === 'tutor' ? 'tutor' : 'alumno');
$idAlumno = $_GET['id_alumno'] ?? $_SESSION['alumno_id'];
?>

<div class="formularios-contenedor">
    <!-- FORMULARIO IDENTIFICACION -->
    <div class="formulario-card naranja">
        <div class="formulario-info">
            <h2>Formulario de Identificación</h2>
            <p>Datos generales del alumno</p>
        </div>
        <div class="formulario-accion">
            <?php if ($respondidoIdentificacion): ?>
                <?php if ($modulo === 'tutor'): ?>
                    <a href="index.php?m=tutor&a=ver_formulario&id_formulario=1&id_alumno=<?= $idAlumno ?>" class="btn-formulario btn-secundario">Ver formulario</a>
                <?php elseif ($modulo === 'coordinador'): ?>
                    <a href="index.php?m=coordinador&a=ver_formulario&id_formulario=1&id_alumno=<?= $idAlumno ?>" class="btn-formulario btn-secundario">Ver formulario</a>
                <?php else: ?>
                    <a href="index.php?m=alumno&a=ver_formulario&id_formulario=1" class="btn-formulario btn-secundario">Ver formulario</a>
                <?php endif; ?>
            <?php else: ?>
                <a href="index.php?m=<?= $modulo ?>&a=formulario_identificacion<?= ($modulo!=='alumno') ? "&id_alumno=$idAlumno" : "" ?>" class="btn-formulario">Responder formulario</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- FORMULARIO FAMILIAR -->
    <div class="formulario-card oscuro">
        <div class="formulario-info">
            <h2>Formulario Familiar</h2>
            <p>Informacion del entorno familiar</p>
        </div>
        <div class="formulario-accion">
            <?php if ($respondidoFamiliar): ?>
                <?php if ($modulo === 'tutor'): ?>
                    <a href="index.php?m=tutor&a=ver_formulario&id_formulario=2&id_alumno=<?= $idAlumno ?>" class="btn-formulario btn-secundario">Ver formulario</a>
                <?php elseif ($modulo === 'coordinador'): ?>
                    <a href="index.php?m=coordinador&a=ver_formulario&id_formulario=2&id_alumno=<?= $idAlumno ?>" class="btn-formulario btn-secundario">Ver formulario</a>
                <?php else: ?>
                    <a href="index.php?m=alumno&a=ver_formulario_familiar&id_formulario=2" class="btn-formulario btn-secundario">Ver formulario</a>
                <?php endif; ?>
            <?php else: ?>
                <a href="index.php?m=<?= $modulo ?>&a=formulario_familiar<?= ($modulo!=='alumno') ? "&id_alumno=$idAlumno" : "" ?>" class="btn-formulario">Responder formulario</a>
            <?php endif; ?>
        </div>
    </div>
</div>