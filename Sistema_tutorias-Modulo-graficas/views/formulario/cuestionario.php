<?php
/**
 * ===========================================================
 * @file cuestionario-view.php
 * -----------------------------------------------------------
 * Vista utilizada para mostrar y registrar las respuestas
 * del cuestionario asociado a una canalizacion dentro del
 * sistema de SISTEMA_TUTORIAS.
 *
 * El formulario se divide en tres secciones principales:
 * - Maestro: registro de datos generales y problematica
 * - Tutor: acciones y estrategias de seguimiento
 * - Coordinador: evaluacion final del proceso
 *
 * El sistema controla la edicion de cada seccion segun
 * el rol del usuario autenticado y el estatus actual
 * de la canalizacion.
 *
 * @var array $canalizacion Datos de la canalizacion
 * @var array $respuestas Respuestas registradas del formulario
 * @var string $_SESSION['tipo_usuario'] Rol del usuario autenticado
 * ===========================================================
 */

$rol = $_SESSION['tipo_usuario'];
$estatus = $canalizacion['estatus'];

/**
 * -----------------------------------------------------------
 * CONTROL DE EDICION DEL FORMULARIO
 * -----------------------------------------------------------
 * Se determina que secciones pueden ser editadas dependiendo
 * del rol del usuario y del flujo de la canalizacion.
 */

// Control de edicion por flujo
$yaRespondioMaestro = !empty($respuestas['maestro']);
$habilitaMaestro = ($rol === 'maestro' && !$yaRespondioMaestro);

$habilitaTutor = ($rol === 'tutor' && $estatus === 'Pendiente'); // tutor solo puede si maestro ya respondio
$habilitaCoordinador = ($rol === 'coordinador' && $estatus === 'En proceso'); // coordinador solo puede si tutor ya respondio
?>

<form method="POST" action="index.php?m=formulario&a=guardar">
<input type="hidden" name="id_canalizacion" value="<?= $canalizacion['id_canalizacion'] ?>">

<!--  MAESTRO -->
<div class="card mb-4">
  <div class="card-header bg-primary text-white fw-bold">
    DATOS GENERALES – MAESTRO
  </div>
  <div class="card-body">

    <div class="mb-3">
      <label>Nombre del tutor</label>
      <input type="text" name="maestro[nombre_tutor]" class="form-control"
        value="<?= $respuestas['maestro']['nombre_tutor'] ?? '' ?>"
        <?= !$habilitaMaestro ? 'disabled' : '' ?>>
    </div>

    <div class="mb-3">
      <label>Fecha</label>
      <input type="date" name="maestro[fecha]" class="form-control"
        value="<?= $respuestas['maestro']['fecha'] ?? '' ?>"
        <?= !$habilitaMaestro ? 'disabled' : '' ?>>
    </div>

    <div class="mb-3">
      <label>Carrera</label>
      <select name="maestro[carrera]" class="form-select"
        <?= !$habilitaMaestro ? 'disabled' : '' ?>>
        <option value="">Seleccione</option>

        <?php
        /**
         * LISTA DE CARRERAS DISPONIBLES
         * Utilizada para seleccionar la carrera del alumno.
         */
        $carreras = [
          'Ingeniería en Sistemas Computacionales',
          'Ingeniería en Industrias Alimentarias',
          'Ingeniería Ambiental',
          'Ingeniería en Administración',
          'Ingeniería Industrial',
          'Ingeniería en Innovación Agrícola'
        ];

        foreach ($carreras as $c): ?>

          <option <?= (($respuestas['maestro']['carrera'] ?? '') === $c) ? 'selected' : '' ?>>
            <?= $c ?>
          </option>

        <?php endforeach; ?>

      </select>
    </div>

    <div class="mb-3">
      <label>Nombre del plan de estudios</label>
      <input type="text" name="maestro[plan_estudios]" class="form-control"
        value="<?= $respuestas['maestro']['plan_estudios'] ?? '' ?>"
        <?= !$habilitaMaestro ? 'disabled' : '' ?>>
    </div>

    <div class="mb-3">
      <label>Semestre</label>
      <select name="maestro[semestre]" class="form-select"
        <?= !$habilitaMaestro ? 'disabled' : '' ?>>
        <option value="">Seleccione</option>

        <?php
        /**
         * GENERAR OPCIONES DE SEMESTRE
         * Se muestran del 1 al 8 semestre.
         */
        for($i=1;$i<=8;$i++): ?>

          <option <?= (($respuestas['maestro']['semestre'] ?? '') == $i.'°') ? 'selected' : '' ?>>
            <?= $i ?>°
          </option>

        <?php endfor; ?>

      </select>
    </div>

    <div class="mb-3">
      <label>Tipo de alumno</label>

      <?php
      /**
       * OPCIONES PARA TIPO DE ALUMNO
       */
      $tipoAlumno = $respuestas['maestro']['tipo_alumno'] ?? '';
      ?>

      <div class="form-check">
        <input class="form-check-input" type="radio"
          name="maestro[tipo_alumno]" value="Nuevo ingreso"
          <?= ($tipoAlumno === 'Nuevo ingreso') ? 'checked' : '' ?>
          <?= !$habilitaMaestro ? 'disabled' : '' ?>>
        <label class="form-check-label">Nuevo ingreso</label>
      </div>

      <div class="form-check">
        <input class="form-check-input" type="radio"
          name="maestro[tipo_alumno]" value="Semestre 2 en adelante"
          <?= ($tipoAlumno === 'Semestre 2 en adelante') ? 'checked' : '' ?>
          <?= !$habilitaMaestro ? 'disabled' : '' ?>>
        <label class="form-check-label">Semestre 2 en adelante</label>
      </div>
    </div>

    <div class="mb-3">
      <label>Tipo de tutoría</label>

      <?php
      /**
       * OPCIONES PARA TIPO DE TUTORIA
       */
      $tipoTutoria = $respuestas['maestro']['tipo_tutoria'] ?? '';
      ?>

      <div class="form-check">
        <input class="form-check-input" type="radio"
          name="maestro[tipo_tutoria]" value="Grupal"
          <?= ($tipoTutoria === 'Grupal') ? 'checked' : '' ?>
          <?= !$habilitaMaestro ? 'disabled' : '' ?>>
        <label class="form-check-label">Grupal</label>
      </div>

      <div class="form-check">
        <input class="form-check-input" type="radio"
          name="maestro[tipo_tutoria]" value="Individual"
          <?= ($tipoTutoria === 'Individual') ? 'checked' : '' ?>
          <?= !$habilitaMaestro ? 'disabled' : '' ?>>
        <label class="form-check-label">Individual</label>
      </div>
    </div>

    <div class="mb-3">
      <label>Si es grupal, cantidad de tutorados</label>
      <textarea name="maestro[grupal_detalle]" class="form-control"
        <?= !$habilitaMaestro ? 'disabled' : '' ?>><?= $respuestas['maestro']['grupal_detalle'] ?? '' ?></textarea>
    </div>

    <div class="mb-3">
      <label>Si es individual, nombre del tutorado y número de control</label>
      <textarea name="maestro[individual_detalle]" class="form-control"
        <?= !$habilitaMaestro ? 'disabled' : '' ?>><?= $respuestas['maestro']['individual_detalle'] ?? '' ?></textarea>
    </div>

    <div class="mb-3">
      <label>Problemática identificada</label>
      <textarea name="maestro[problematica]" class="form-control"
        <?= !$habilitaMaestro ? 'disabled' : '' ?>><?= $respuestas['maestro']['problematica'] ?? '' ?></textarea>
    </div>

  </div>
</div>

<!--TUTOR -->
<div class="card mb-4">
  <div class="card-header bg-success text-white fw-bold">
    ACCIONES – TUTOR
  </div>

  <div class="card-body">

    <div class="mb-3">
      <label>Objetivos</label>
      <textarea name="tutor[objetivos]" class="form-control"
        <?= !$habilitaTutor ? 'disabled' : '' ?>><?= $respuestas['tutor']['objetivos'] ?? '' ?></textarea>
    </div>

    <div class="mb-3">
      <label>Acciones</label>
      <textarea name="tutor[acciones]" class="form-control"
        <?= !$habilitaTutor ? 'disabled' : '' ?>><?= $respuestas['tutor']['acciones'] ?? '' ?></textarea>
    </div>

    <div class="mb-3">
      <label>Calendarización</label>
      <textarea name="tutor[calendarizacion]" class="form-control"
        <?= !$habilitaTutor ? 'disabled' : '' ?>><?= $respuestas['tutor']['calendarizacion'] ?? '' ?></textarea>
    </div>

  </div>
</div>

<!--COORDINADOR -->
<div class="card mb-4">
  <div class="card-header bg-warning fw-bold">
    EVALUACIÓN – COORDINADOR
  </div>

  <div class="card-body">

    <div class="mb-3">
      <label>Evaluación</label>
      <textarea name="coordinador[evaluacion]" class="form-control"
        <?= !$habilitaCoordinador ? 'disabled' : '' ?>><?= $respuestas['coordinador']['evaluacion'] ?? '' ?></textarea>
    </div>

  </div>
</div>

<!-- BOTONES -->
<div class="d-flex justify-content-end gap-2 mt-3">

  <?php
  /**
   * BOTON CANCELAR
   * Redirige al modulo correspondiente segun el rol del usuario.
   */
  ?>

  <a href="<?php
  if ($rol === 'maestro') {
    echo 'index.php?m=maestro&a=canalizaciones';
  } elseif ($rol === 'tutor') {
    echo 'index.php?m=tutor&a=canalizaciones';
  } else {
    echo 'index.php?m=coordinador&a=canalizaciones';
  }
?>" class="btn btn-secondary">
  Cancelar
</a>

  <?php
  /**
   * BOTON GUARDAR
   * Solo se muestra cuando el usuario tiene permiso
   * para editar su seccion correspondiente.
   */
  ?>

  <?php if (
    ($rol === 'maestro' && $habilitaMaestro) ||
    ($rol === 'tutor' && $habilitaTutor) ||
    ($rol === 'coordinador' && $habilitaCoordinador)
  ): ?>

    <button type="submit" class="btn btn-primary">
      Guardar
    </button>

  <?php endif; ?>

</div>
</form>