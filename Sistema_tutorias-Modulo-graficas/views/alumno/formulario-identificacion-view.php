<link rel="stylesheet" href="/SISTEMA_TUTORIAS/public/assets/css/formularios.css">
<?php
$modulo = $_GET['m'] ?? 'alumno'; 
$readonly = isset($soloLectura) ? 'readonly' : '';
$disabled = isset($soloLectura) ? 'disabled' : '';
$datos = $datos ?? [];

function v($arr, $key) {
    return htmlspecialchars($arr[$key] ?? '');
}
?>

<link rel="stylesheet" href="/SISTEMA_TUTORIAS/public/assets/css/formularios.css">

<h2>Formulario de Identificación</h2>
<form method="post"
      action="<?= $modulo === 'alumno' ? 'index.php?m=alumno&a=guardar_identificacion' : '#' ?>"
      class="formulario">

<?php if ($soloLectura): ?>
  <fieldset disabled>
<?php endif; ?>


<!--DATOS ACADEMICOS -->
<div class="card mb-4">
  <div class="card-header bg-primary text-white fw-bold">
    DATOS ACADÉMICOS
  </div>
  <div class="card-body">

    <div class="mb-3">
      <label>Carrera a la que pertenece</label>
      <input type="text" name="identificacion[carrera]"
             class="form-control"
             value="<?= htmlspecialchars($datos['carrera'] ?? '') ?>" required>
    </div>

    <div class="mb-3">
      <label>Número de control</label>
      <input type="text" name="identificacion[numero_control]"
             class="form-control"
             value="<?= htmlspecialchars($datos['numero_control'] ?? '') ?>" required>
    </div>

    <div class="mb-3">
      <label>Semestre</label>
      <select name="identificacion[semestre]" class="form-select" required>
        <option value="">Seleccione</option>
        <?php for($i=1;$i<=8;$i++): ?>
          <option value="<?= $i ?>"
            <?= (($datos['semestre'] ?? '') == $i) ? 'selected' : '' ?>>
            <?= $i ?>°
          </option>
        <?php endfor; ?>
      </select>
    </div>

    <div class="mb-3">
      <label>Fecha</label>
      <input type="date" name="identificacion[fecha]"
             class="form-control"
             value="<?= htmlspecialchars($datos['fecha'] ?? '') ?>" required>
    </div>

  </div>
</div>

<!-- DATOS GENERALES -->
<div class="card mb-4">
  <div class="card-header bg-success text-white fw-bold">
    DATOS GENERALES
  </div>
  <div class="card-body">

    <div class="mb-3">
      <label>Apellido paterno</label>
      <input type="text" name="identificacion[apellido_paterno]"
             class="form-control"
             value="<?= htmlspecialchars($datos['apellido_paterno'] ?? '') ?>" required>
    </div>

    <div class="mb-3">
      <label>Apellido materno</label>
      <input type="text" name="identificacion[apellido_materno]"
             class="form-control"
             value="<?= htmlspecialchars($datos['apellido_materno'] ?? '') ?>">
    </div>

    <div class="mb-3">
      <label>Nombre(s)</label>
      <input type="text" name="identificacion[nombres]"
             class="form-control"
             value="<?= htmlspecialchars($datos['nombres'] ?? '') ?>" required>
    </div>

    <div class="mb-3">
      <label>Sexo</label>
      <select name="identificacion[sexo]" class="form-select">
        <?php
          $sexo = $datos['sexo'] ?? '';
        ?>
        <option value="">Seleccione</option>
        <option value="Femenino" <?= $sexo=='Femenino'?'selected':'' ?>>Femenino</option>
        <option value="Masculino" <?= $sexo=='Masculino'?'selected':'' ?>>Masculino</option>
        <option value="Otro" <?= $sexo=='Otro'?'selected':'' ?>>Otro</option>
      </select>
    </div>

    <div class="mb-3">
      <label>Correo electrónico</label>
      <input type="email" name="identificacion[correo]"
             class="form-control"
             value="<?= htmlspecialchars($datos['correo'] ?? '') ?>">
    </div>

    <div class="mb-3">
      <label>Teléfono domicilio</label>
      <input type="text" name="identificacion[tel_domicilio]"
             class="form-control"
             value="<?= htmlspecialchars($datos['tel_domicilio'] ?? '') ?>">
    </div>

    <div class="mb-3">
      <label>Celular 1</label>
      <input type="text" name="identificacion[celular1]"
             class="form-control"
             value="<?= htmlspecialchars($datos['celular1'] ?? '') ?>">
    </div>

    <div class="mb-3">
      <label>Celular 2</label>
      <input type="text" name="identificacion[celular2]"
             class="form-control"
             value="<?= htmlspecialchars($datos['celular2'] ?? '') ?>">
    </div>

    <div class="mb-3">
      <label>Fecha de nacimiento</label>
      <input type="date" name="identificacion[fecha_nacimiento]"
             class="form-control"
             value="<?= htmlspecialchars($datos['fecha_nacimiento'] ?? '') ?>">
    </div>

    <div class="mb-3">
      <label>Lugar de nacimiento</label>
      <input type="text" name="identificacion[lugar_nacimiento]"
             class="form-control"
             value="<?= htmlspecialchars($datos['lugar_nacimiento'] ?? '') ?>">
    </div>

    <div class="mb-3">
      <label>Estado civil</label>
      <select name="identificacion[estado_civil]" class="form-select">
        <?php $ec = $datos['estado_civil'] ?? ''; ?>
        <option value="">Seleccione</option>
        <option value="Casado" <?= $ec=='Casado'?'selected':'' ?>>Casado</option>
        <option value="Soltero" <?= $ec=='Soltero'?'selected':'' ?>>Soltero</option>
        <option value="Otros" <?= $ec=='Otros'?'selected':'' ?>>Otros</option>
        <option value="N. Hijos" <?= $ec=='N. Hijos'?'selected':'' ?>>N. Hijos</option>
        <option value="Otro" <?= $ec=='Otro'?'selected':'' ?>>Otro</option>
      </select>
    </div>

    <div class="mb-3">
      <label>Domicilio actual</label>
      <textarea name="identificacion[domicilio]" class="form-control"><?= htmlspecialchars($datos['domicilio'] ?? '') ?></textarea>
    </div>

  </div>
</div>

<!-- ESCOLARIDAD Y SITUACION -->
<div class="card mb-4">
  <div class="card-header bg-info text-white fw-bold">
    ESCOLARIDAD Y SITUACIÓN
  </div>
  <div class="card-body">

    <div class="mb-3">
      <label>Escolaridad</label>
      <?php $esc = $datos['escolaridad'] ?? ''; ?>
      <select name="identificacion[escolaridad]" class="form-select">
        <option value="">Seleccione</option>
        <option <?= $esc=='Preparatoria'?'selected':'' ?>>Preparatoria</option>
        <option <?= $esc=='Bachillerato Técnico'?'selected':'' ?>>Bachillerato Técnico</option>
      </select>
    </div>

    <div class="mb-3">
      <label>Nombre de la institución</label>
      <input type="text" name="identificacion[institucion]"
             class="form-control"
             value="<?= htmlspecialchars($datos['institucion'] ?? '') ?>">
    </div>

    <div class="mb-3">
      <label>¿Has estado becado?</label>
      <?php $beca = $datos['becado'] ?? ''; ?>
      <div class="form-check">
        <input type="radio" class="form-check-input"
               name="identificacion[becado]" value="Si"
               <?= $beca=='Si'?'checked':'' ?>>
        <label class="form-check-label">Sí</label>
      </div>
      <div class="form-check">
        <input type="radio" class="form-check-input"
               name="identificacion[becado]" value="No"
               <?= $beca=='No'?'checked':'' ?>>
        <label class="form-check-label">No</label>
      </div>
    </div>

    <div class="mb-3">
      <label>¿Por cuál beca?</label>
      <?php $tb = $datos['tipo_beca'] ?? ''; ?>
      <select name="identificacion[tipo_beca]" class="form-select">
        <option value="">Seleccione</option>
        <option value="Federal" <?= $tb=='Federal'?'selected':'' ?>>Gobierno federal</option>
        <option value="Estatal" <?= $tb=='Estatal'?'selected':'' ?>>Gobierno estatal</option>
        <option value="Bachillerato" <?= $tb=='Bachillerato'?'selected':'' ?>>Esfuerzos de bachillerato</option>
      </select>
    </div>

    <div class="mb-3">
      <label>¿Trabajas?</label>
      <?php $trab = $datos['trabaja'] ?? ''; ?>
      <div class="form-check">
        <input type="radio" class="form-check-input"
               name="identificacion[trabaja]" value="Si"
               <?= $trab=='Si'?'checked':'' ?>>
        <label class="form-check-label">Sí</label>
      </div>
      <div class="form-check">
        <input type="radio" class="form-check-input"
               name="identificacion[trabaja]" value="No"
               <?= $trab=='No'?'checked':'' ?>>
        <label class="form-check-label">No</label>
      </div>
    </div>

    <div class="mb-3">
      <label>Nombre de la empresa</label>
      <textarea name="identificacion[empresa]" class="form-control"><?= htmlspecialchars($datos['empresa'] ?? '') ?></textarea>
    </div>

    <div class="mb-3">
      <label>Horario</label>
      <textarea name="identificacion[horario_trabajo]" class="form-control"><?= htmlspecialchars($datos['horario_trabajo'] ?? '') ?></textarea>
    </div>

  </div>
</div>

<!--DATOS FAMILIARES-->
<div class="card mb-4">
  <div class="card-header bg-warning fw-bold">
    DATOS FAMILIARES
  </div>
  <div class="card-body">

    <div class="mb-3">
      <label>Máximo grado de escolaridad del padre</label>
      <?php $ep = $datos['escolaridad_padre'] ?? ''; ?>
      <select name="identificacion[escolaridad_padre]" class="form-select">
        <option value="">Seleccione</option>
        <?php foreach(['Primaria','Secundaria','Preparatoria','Técnico','Licenciatura','Posgrado','Sin estudios'] as $op): ?>
          <option <?= $ep==$op?'selected':'' ?>><?= $op ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="mb-3">
      <label>Máximo grado de escolaridad de la madre</label>
      <?php $em = $datos['escolaridad_madre'] ?? ''; ?>
      <select name="identificacion[escolaridad_madre]" class="form-select">
        <option value="">Seleccione</option>
        <?php foreach(['Primaria','Secundaria','Preparatoria','Técnico','Licenciatura','Posgrado','Sin estudios'] as $op): ?>
          <option <?= $em==$op?'selected':'' ?>><?= $op ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="mb-3">
      <label>¿El padre vive?</label>
      <?php $pv = $datos['padre_vive'] ?? ''; ?>
      <select name="identificacion[padre_vive]" class="form-select">
        <option value="">Seleccione</option>
        <option <?= $pv=='Vive'?'selected':'' ?>>Vive</option>
        <option <?= $pv=='Finado'?'selected':'' ?>>Finado</option>
      </select>
    </div>

    <div class="mb-3">
      <label>¿La madre vive?</label>
      <?php $mv = $datos['madre_vive'] ?? ''; ?>
      <select name="identificacion[madre_vive]" class="form-select">
        <option value="">Seleccione</option>
        <option <?= $mv=='Vive'?'selected':'' ?>>Vive</option>
        <option <?= $mv=='Finada'?'selected':'' ?>>Finada</option>
      </select>
    </div>

    <div class="mb-3">
      <label>En caso de accidente avisar a (nombre y teléfono)</label>
      <textarea name="identificacion[contacto_emergencia]" class="form-control"><?= htmlspecialchars($datos['contacto_emergencia'] ?? '') ?></textarea>
    </div>

  </div>
</div>
<?php if ($soloLectura): ?>
  </fieldset>
<?php endif; ?>


<div class="mt-4">
  <a href="<?php
      if ($modulo === 'tutor') {
          echo 'index.php?m=tutor&a=expedienteAlumnado';
      } elseif ($modulo === 'coordinador') {
          echo 'index.php?m=coordinador&a=expediente_alumnado';
      } else {
          echo 'index.php?m=alumno&a=formularios';
      }
  ?>" class="btn btn-secundario">
      Atrás
  </a>

  <?php if (!$soloLectura): ?>
    <button type="submit" class="btn btn-primary">
        Guardar
    </button>
    </div>
  <?php endif; ?>
</form>

