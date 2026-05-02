<?php
/**
 * ===========================================================
 * @file datos-academicos-view.php
 * -----------------------------------------------------------
 * Vista utilizada para mostrar los datos academicos
 * del alumno dentro del modulo tutor del sistema
 * de SISTEMA_TUTORIAS.
 *
 * Presenta informacion basica del alumno como
 * nombre completo, matricula, carrera, semestre
 * y sede academica.
 *
 * @var array $alumno Informacion academica del alumno
 * ===========================================================
 */
?>

<?php
/**
 * CONTENEDOR PRINCIPAL
 * Tarjeta centrada utilizada para mostrar
 * la informacion academica del alumno.
 */
?>

<!-- Tarjeta centrada que muestra la informacion del alumno -->
<div class="card mx-auto mt-4" style="max-width:900px;">
    <div class="card-body">

        <?php
        /**
         * TITULO DE LA SECCION
         * Encabezado que identifica el perfil
         * academico del alumno.
         */
        ?>

        <!-- Titulo de la seccion -->
        <h3 class="mb-4">Perfil del alumno</h3>

        <?php
        /**
         * NOMBRE COMPLETO DEL ALUMNO
         */
        ?>

        <!-- Muestra el nombre completo del alumno -->
        <div class="row mb-2">
            <div class="col-4 fw-bold">Nombre completo:</div>
            <div class="col-8"><?= htmlspecialchars($alumno['nombre_completo']) ?></div>
        </div>

        <?php
        /**
         * MATRICULA DEL ALUMNO
         */
        ?>

        <!-- Muestra la matricula del alumno -->
        <div class="row mb-2">
            <div class="col-4 fw-bold">Matrícula:</div>
            <div class="col-8"><?= htmlspecialchars($alumno['matricula']) ?></div>
        </div>

        <?php
        /**
         * CARRERA DEL ALUMNO
         */
        ?>

        <!-- Muestra la carrera del alumno -->
        <div class="row mb-2">
            <div class="col-4 fw-bold">Carrera:</div>
            <div class="col-8"><?= htmlspecialchars($alumno['carrera']) ?></div>
        </div>

        <?php
        /**
         * SEMESTRE DEL ALUMNO
         */
        ?>

        <!-- Muestra el semestre del alumno -->
        <div class="row mb-2">
            <div class="col-4 fw-bold">Semestre:</div>
            <div class="col-8"><?= htmlspecialchars($alumno['semestre']) ?></div>
        </div>

        <?php
        /**
         * SEDE O EXTENSION DEL ALUMNO
         */
        ?>

        <!-- Muestra la extension o sede del alumno -->
        <div class="row mb-2">
            <div class="col-4 fw-bold">Extensión:</div>
            <div class="col-8"><?= htmlspecialchars($alumno['sede']) ?></div>
        </div>

        <?php
        /**
         * BOTON DE NAVEGACION
         * Permite regresar a la lista de expedientes
         * del modulo tutor.
         */
        ?>

        <!-- Boton para regresar a la lista de expedientes -->
        <a href="index.php?m=tutor&a=expedienteAlumnado" class="btn btn-secondary mt-3">
            Volver
        </a>

    </div>
</div>