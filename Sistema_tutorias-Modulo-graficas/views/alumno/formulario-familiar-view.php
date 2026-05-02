<?php
$modulo = $_GET['m'] ?? 'alumno'; 
$readonly = isset($soloLectura) ? 'readonly' : '';
$disabled = isset($soloLectura) ? 'disabled' : '';
$datos = $datos ?? [];
?>

<link rel="stylesheet" href="/SISTEMA_TUTORIAS/public/assets/css/formularios.css">

<h2>Formato de Entrevista Familiar</h2>

<form method="post"
      action="<?= $modulo === 'alumno'
          ? 'index.php?m=alumno&a=guardar_familiar'
          : '#' ?>"
      class="formulario">

<?php if ($soloLectura): ?>
  <fieldset disabled>
<?php endif; ?>

<!-- DATOS GENERALES  -->
<div class="card mb-4">
  <div class="card-header bg-primary text-white fw-bold">
    DATOS GENERALES
  </div>

  <div class="card-body">

    <div class="grid-2 mb-3">
      <div class="form-group">
        <label>Nombre</label>
        <input type="text" name="familiar_nombre" class="form-control"
               value="<?= htmlspecialchars($datos['familiar_nombre'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Carrera</label>
        <input type="text" name="familiar_carrera" class="form-control"
               value="<?= htmlspecialchars($datos['familiar_carrera'] ?? '') ?>">
      </div>
    </div>

    <div class="grid-2 mb-3">
      <div class="form-group">
        <label>Estatura</label>
        <input type="text" name="familiar_estatura" class="form-control"
               value="<?= htmlspecialchars($datos['familiar_estatura'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Peso</label>
        <input type="text" name="familiar_peso" class="form-control"
               value="<?= htmlspecialchars($datos['familiar_peso'] ?? '') ?>">
      </div>
    </div>

    <div class="grid-3 mb-3">
      <div class="form-group">
        <label>Fecha de nacimiento</label>
        <input type="date" name="familiar_fecha_nacimiento" class="form-control"
               value="<?= htmlspecialchars($datos['familiar_fecha_nacimiento'] ?? '') ?>">
      </div>

      <div class="form-group">
        <label>Sexo</label>
        <?php $sexo = $datos['familiar_sexo'] ?? ''; ?>
        <select name="familiar_sexo" class="form-select">
          <option value="">Seleccione</option>
          <option value="Masculino" <?= $sexo === 'Masculino' ? 'selected' : '' ?>>Masculino</option>
          <option value="Femenino" <?= $sexo === 'Femenino' ? 'selected' : '' ?>>Femenino</option>
          <option value="Otro" <?= $sexo === 'Otro' ? 'selected' : '' ?>>Otro</option>
        </select>
      </div>

      <div class="form-group">
        <label>Edad</label>
        <input type="number" name="familiar_edad" class="form-control"
               value="<?= htmlspecialchars($datos['familiar_edad'] ?? '') ?>">
      </div>
    </div>

    <div class="mb-3">
      <label>Estado civil</label>
      <?php $ec = $datos['familiar_estado_civil'] ?? ''; ?>
      <select name="familiar_estado_civil" class="form-select">
        <option value="">Seleccione</option>
        <option value="Soltero" <?= $ec === 'Soltero' ? 'selected' : '' ?>>Soltero</option>
        <option value="Casado" <?= $ec === 'Casado' ? 'selected' : '' ?>>Casado</option>
        <option value="Otro" <?= $ec === 'Otro' ? 'selected' : '' ?>>Otro</option>
      </select>
    </div>

    <div class="mb-3">
      <label>¿Trabaja?</label>
      <?php $trab = $datos['familiar_trabaja'] ?? ''; ?>
      <select name="familiar_trabaja" class="form-select">
        <option value="">Seleccione</option>
        <option value="Si" <?= $trab === 'Si' ? 'selected' : '' ?>>Si</option>
        <option value="No" <?= $trab === 'No' ? 'selected' : '' ?>>No</option>
      </select>
    </div>

    <div class="mb-3">
      <label>Lugar de nacimiento</label>
      <input type="text" name="familiar_lugar_nacimiento" class="form-control"
             value="<?= htmlspecialchars($datos['familiar_lugar_nacimiento'] ?? '') ?>">
    </div>

    <div class="mb-3">
      <label>Domicilio actual</label>
      <textarea name="familiar_domicilio" class="form-control" rows="2"><?= htmlspecialchars($datos['familiar_domicilio'] ?? '') ?></textarea>
    </div>

    <div class="grid-3 mb-3">
      <div class="form-group">
        <label>Teléfono</label>
        <input type="text" name="familiar_telefono" class="form-control"
               value="<?= htmlspecialchars($datos['familiar_telefono'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Código Postal</label>
        <input type="text" name="familiar_cp" class="form-control"
               value="<?= htmlspecialchars($datos['familiar_cp'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="familiar_email" class="form-control"
               value="<?= htmlspecialchars($datos['familiar_email'] ?? '') ?>">
      </div>
    </div>

  </div>
</div>

<!-- VIVIENDA -->
<div class="card mb-4">
  <div class="card-header bg-success text-white fw-bold">
    VIVIENDA
  </div>

  <div class="card-body">

    <div class="mb-3">
      <label>Tipo de vivienda</label>
      <?php $tv = $datos['familiar_tipo_vivienda'] ?? ''; ?>
      <select name="familiar_tipo_vivienda" class="form-select">
        <option value="">Seleccione</option>
        <option value="Casa" <?= $tv === 'Casa' ? 'selected' : '' ?>>Casa</option>
        <option value="Departamento" <?= $tv === 'Departamento' ? 'selected' : '' ?>>Departamento</option>
      </select>
    </div>

    <div class="mb-3">
      <label>La vivienda es</label>
      <?php $pv = $datos['familiar_propiedad_vivienda'] ?? ''; ?>
      <select name="familiar_propiedad_vivienda" class="form-select">
        <option value="">Seleccione</option>
        <option value="Propia" <?= $pv === 'Propia' ? 'selected' : '' ?>>Propia</option>
        <option value="Rentada" <?= $pv === 'Rentada' ? 'selected' : '' ?>>Rentada</option>
        <option value="Prestada" <?= $pv === 'Prestada' ? 'selected' : '' ?>>Prestada</option>
        <option value="Otro" <?= $pv === 'Otro' ? 'selected' : '' ?>>Otro</option>
      </select>
    </div>

    <div class="mb-3">
      <label>Número de personas con las que vives y parentesco</label>
      <textarea name="familiar_personas_viven"
                class="form-control"
                rows="2"><?= htmlspecialchars($datos['familiar_personas_viven'] ?? '') ?></textarea>
    </div>

  </div>
</div>

<!--PADRES -->
<div class="card mb-4">
  <div class="card-header bg-warning fw-bold">
    PADRES
  </div>

  <div class="card-body">

    <!-- PADRE-->
    <h5 class="mb-3">Datos del padre</h5>

    <div class="grid-2 mb-3">
      <div class="form-group">
        <label>Nombre</label>
        <input type="text" name="familiar_padre_nombre"
               class="form-control"
               value="<?= htmlspecialchars($datos['familiar_padre_nombre'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Edad</label>
        <input type="number" name="familiar_padre_edad"
               class="form-control"
               value="<?= htmlspecialchars($datos['familiar_padre_edad'] ?? '') ?>">
      </div>
    </div>

    <div class="grid-2 mb-3">
      <div class="form-group">
        <label>¿Trabaja?</label>
        <input type="text" name="familiar_padre_trabaja"
               class="form-control"
               value="<?= htmlspecialchars($datos['familiar_padre_trabaja'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Profesión</label>
        <input type="text" name="familiar_padre_profesion"
               class="form-control"
               value="<?= htmlspecialchars($datos['familiar_padre_profesion'] ?? '') ?>">
      </div>
    </div>

    <div class="grid-2 mb-3">
      <div class="form-group">
        <label>Tipo de trabajo</label>
        <input type="text" name="familiar_padre_tipo_trabajo"
               class="form-control"
               value="<?= htmlspecialchars($datos['familiar_padre_tipo_trabajo'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Teléfono</label>
        <input type="text" name="familiar_padre_telefono"
               class="form-control"
               value="<?= htmlspecialchars($datos['familiar_padre_telefono'] ?? '') ?>">
      </div>
    </div>

    <div class="mb-4">
      <label>Domicilio</label>
      <input type="text" name="familiar_padre_domicilio"
             class="form-control"
             value="<?= htmlspecialchars($datos['familiar_padre_domicilio'] ?? '') ?>">
    </div>

    <hr>

    <!--MADRE-->
    <h5 class="mb-3">Datos de la madre</h5>

    <div class="grid-2 mb-3">
      <div class="form-group">
        <label>Nombre</label>
        <input type="text" name="familiar_madre_nombre"
               class="form-control"
               value="<?= htmlspecialchars($datos['familiar_madre_nombre'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Edad</label>
        <input type="number" name="familiar_madre_edad"
               class="form-control"
               value="<?= htmlspecialchars($datos['familiar_madre_edad'] ?? '') ?>">
      </div>
    </div>

    <div class="grid-2 mb-3">
      <div class="form-group">
        <label>¿Trabaja?</label>
        <input type="text" name="familiar_madre_trabaja"
               class="form-control"
               value="<?= htmlspecialchars($datos['familiar_madre_trabaja'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Profesión</label>
        <input type="text" name="familiar_madre_profesion"
               class="form-control"
               value="<?= htmlspecialchars($datos['familiar_madre_profesion'] ?? '') ?>">
      </div>
    </div>

    <div class="grid-2 mb-3">
      <div class="form-group">
        <label>Tipo de trabajo</label>
        <input type="text" name="familiar_madre_tipo_trabajo"
               class="form-control"
               value="<?= htmlspecialchars($datos['familiar_madre_tipo_trabajo'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Teléfono</label>
        <input type="text" name="familiar_madre_telefono"
               class="form-control"
               value="<?= htmlspecialchars($datos['familiar_madre_telefono'] ?? '') ?>">
      </div>
    </div>

    <div class="mb-3">
      <label>Domicilio</label>
      <input type="text" name="familiar_madre_domicilio"
             class="form-control"
             value="<?= htmlspecialchars($datos['familiar_madre_domicilio'] ?? '') ?>">
    </div>

  </div>
</div>

<!--INGRESOS -->
<div class="card mb-4">
  <div class="card-header bg-info text-white fw-bold">
    INGRESOS
  </div>

  <div class="card-body">

    <div class="mb-3">
      <label>Ingresos mensuales familiares</label>
      <input type="number"
             name="familiar_ingresos_familia"
             class="form-control"
             value="<?= htmlspecialchars($datos['familiar_ingresos_familia'] ?? '') ?>">
    </div>

    <div class="mb-3">
      <label>Ingreso personal (si eres independiente)</label>
      <input type="number"
             name="familiar_ingreso_personal"
             class="form-control"
             value="<?= htmlspecialchars($datos['familiar_ingreso_personal'] ?? '') ?>">
    </div>

  </div>
</div>

<!-- ESTUDIOS -->
<div class="card mb-4">
  <div class="card-header bg-secondary text-white fw-bold">
    ¿DÓNDE REALIZASTE TUS ESTUDIOS?
  </div>

  <div class="card-body">

    <div class="mb-3">
      <label>Primaria</label>
      <input type="text"
             name="familiar_primaria"
             class="form-control"
             value="<?= htmlspecialchars($datos['familiar_primaria'] ?? '') ?>">
    </div>

    <div class="mb-3">
      <label>Secundaria</label>
      <input type="text"
             name="familiar_secundaria"
             class="form-control"
             value="<?= htmlspecialchars($datos['familiar_secundaria'] ?? '') ?>">
    </div>

    <div class="mb-3">
      <label>Bachillerato</label>
      <input type="text"
             name="familiar_bachillerato"
             class="form-control"
             value="<?= htmlspecialchars($datos['familiar_bachillerato'] ?? '') ?>">
    </div>

    <div class="mb-3">
      <label>Estudios superiores</label>
      <input type="text"
             name="familiar_superiores"
             class="form-control"
             value="<?= htmlspecialchars($datos['familiar_superiores'] ?? '') ?>">
    </div>

    <hr>

    <label class="fw-bold">
      ¿Cuenta con prescripción médica por alguna deficiencia sensorial o funcional?
    </label>

    <?php $def = $datos['familiar_deficiencia'] ?? ''; ?>
    <div class="form-check">
      <input class="form-check-input"
             type="radio"
             name="familiar_deficiencia"
             value="Si"
             <?= $def === 'Si' ? 'checked' : '' ?>>
      <label class="form-check-label">Sí</label>
    </div>

    <div class="form-check mb-3">
      <input class="form-check-input"
             type="radio"
             name="familiar_deficiencia"
             value="No"
             <?= $def === 'No' ? 'checked' : '' ?>>
      <label class="form-check-label">No</label>
    </div>

    <div class="mb-3">
      <label>Indique cuál</label>
      <?php $td = $datos['familiar_tipo_deficiencia'] ?? ''; ?>
      <select name="familiar_tipo_deficiencia" class="form-select">
        <option value="">Seleccione</option>
        <option value="Vista" <?= $td === 'Vista' ? 'selected' : '' ?>>Vista</option>
        <option value="Oído" <?= $td === 'Oído' ? 'selected' : '' ?>>Oído</option>
        <option value="Lenguaje" <?= $td === 'Lenguaje' ? 'selected' : '' ?>>Lenguaje</option>
        <option value="Otra" <?= $td === 'Otra' ? 'selected' : '' ?>>Otra</option>
      </select>
    </div>

  </div>
</div>

<!-- ESTADO PSICOFISIOLÓGICOS-->
<div class="card mb-4">
  <div class="card-header bg-danger text-white fw-bold">
    ESTADO PSICOFISIOLÓGICOS
  </div>

  <div class="card-body tabla-psico">

    <table class="tabla-psico-table">
      <thead>
        <tr>
          <th>Indicadores</th>
          <th>Frecuente</th>
          <th>Muy Frecuente</th>
          <th>Nunca</th>
          <th>Antes</th>
          <th>A Veces</th>
        </tr>
      </thead>

      <tbody>
        <?php
        $indicadores = [
          'manos_pies'   => 'Manos y/o pies hinchados',
          'vientre'      => 'Dolores en el vientre',
          'cabeza'       => 'Dolores de cabeza y/o vómitos',
          'equilibrio'   => 'Pérdida del equilibrio',
          'fatiga'       => 'Fatiga y agotamiento',
          'vista_oido'   => 'Pérdida de vista u oído',
          'dormir'       => 'Dificultades para dormir',
          'pesadillas'   => 'Pesadillas o terrores nocturnos',
          'incontinencia'=> 'Incontinencia (orina, heces)'
        ];

        $opciones = ['frecuente','muy_frecuente','nunca','antes','a_veces'];

        foreach ($indicadores as $key => $label):
          $valorGuardado = $datos['psico_' . $key] ?? '';
        ?>
          <tr>
            <td><?= $label ?></td>

            <?php foreach ($opciones as $opcion): ?>
              <td class="text-center">
                <input type="radio"
                       name="psico_<?= $key ?>"
                       value="<?= $opcion ?>"
                       <?= $valorGuardado === $opcion ? 'checked' : '' ?>>
              </td>
            <?php endforeach; ?>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

  </div>
</div>
<!-- AREA FAMILIAR -->
<div class="card mb-4">
  <div class="card-header bg-primary text-white fw-bold">
    ÁREA FAMILIAR
  </div>

  <div class="card-body">

    <!-- RELACION GENERAL -->
    <div class="grid-2 mb-3">
      <div>
        <label>¿Cómo es la relación con tu familia?</label>
        <input type="text"
               name="familiar[relacion_familiar]"
               class="form-control"
               value="<?= $datos['familiar_relacion_familiar'] ?? '' ?>">
      </div>

      <div>
        <label>¿Existen dificultades? ¿De qué tipo?</label>
        <input type="text"
               name="familiar[dificultades_familia]"
               class="form-control"
               value="<?= $datos['familiar_dificultades_familia'] ?? '' ?>">
      </div>
    </div>

    <div class="mb-3">
      <label>¿Qué actitud tienes con tu familia?</label>
      <input type="text"
             name="familiar[actitud_familia]"
             class="form-control"
             value="<?= $datos['familiar_actitud_familia'] ?? '' ?>">
    </div>

    <hr>

    <!-- PADRE -->
    <h6 class="fw-bold">EL PADRE</h6>

    <div class="grid-2 mb-3">
      <div>
        <label>¿Cómo te relacionas con tu padre?</label>
        <input type="text"
               name="familiar[relacion_padre]"
               class="form-control"
               value="<?= $datos['familiar_relacion_padre'] ?? '' ?>">
      </div>

      <div>
        <label>¿Qué actitud tienes hacia tu padre?</label>
        <input type="text"
               name="familiar[actitud_padre]"
               class="form-control"
               value="<?= $datos['familiar_actitud_padre'] ?? '' ?>">
      </div>
    </div>

    <hr>

    <!-- MADRE -->
    <h6 class="fw-bold">LA MADRE</h6>

    <div class="grid-2 mb-3">
      <div>
        <label>¿Cómo te relacionas con tu madre?</label>
        <input type="text"
               name="familiar[relacion_madre]"
               class="form-control"
               value="<?= $datos['familiar_relacion_madre'] ?? '' ?>">
      </div>

      <div>
        <label>¿Qué actitud tienes hacia tu madre?</label>
        <input type="text"
               name="familiar[actitud_madre]"
               class="form-control"
               value="<?= $datos['familiar_actitud_madre'] ?? '' ?>">
      </div>
    </div>

    <hr>

    <!-- HERMANOS -->
    <h6 class="fw-bold">HERMANOS</h6>

    <div class="mb-3">
      <label>¿Cómo te relacionas con tus hermanos y qué actitudes tienes con ellos?</label>
      <input type="text"
             name="familiar[relacion_hermanos]"
             class="form-control"
             value="<?= $datos['familiar_relacion_hermanos'] ?? '' ?>">
    </div>

    <hr>

    
  </div>
</div>



<!-- AREA DE AFECTIVIDAD-->
<div class="card mb-4">
  <div class="card-header bg-primary text-white fw-bold">
    ÁREA DE AFECTIVIDAD
  </div>

  <div class="card-body">

    <div class="grid-2 mb-3">
      <div>
        <label>¿Con quién te sientes más ligado afectivamente?</label>
        <select name="familiar[afectividad]" class="form-select">
          <option value="">Seleccione</option>
          <option value="Madre" <?= ($datos['familiar_afectividad'] ?? '') === 'Madre' ? 'selected' : '' ?>>Madre</option>
          <option value="Padre" <?= ($datos['familiar_afectividad'] ?? '') === 'Padre' ? 'selected' : '' ?>>Padre</option>
          <option value="Hermanos" <?= ($datos['familiar_afectividad'] ?? '') === 'Hermanos' ? 'selected' : '' ?>>Hermanos</option>
          <option value="Otro" <?= ($datos['familiar_afectividad'] ?? '') === 'Otro' ? 'selected' : '' ?>>Otro</option>
        </select>
      </div>

      <div>
        <label>Especifica por qué</label>
        <input type="text"
               name="familiar[afectividad_motivo]"
               class="form-control"
               value="<?= $datos['familiar_afectividad_motivo'] ?? '' ?>">
      </div>
    </div>

    <hr>

    <div class="grid-2 mb-3">
      <div>
        <label>¿Quién se ocupa más directamente de tu educación?</label>
        <input type="text"
               name="familiar[responsable_educacion]"
               class="form-control"
               value="<?= $datos['familiar_responsable_educacion'] ?? '' ?>">
      </div>

      <div>
        <label>¿Quién ha influido en tu decisión para estudiar esta carrera?</label>
        <input type="text"
               name="familiar[influencia_carrera]"
               class="form-control"
               value="<?= $datos['familiar_influencia_carrera'] ?? '' ?>">
      </div>
    </div>

    <div class="mb-3">
      <label>¿Deseas agregar algún otro dato sobre tu ambiente familiar?</label>
      <input type="text"
             name="familiar[ambiente_familiar]"
             class="form-control"
             value="<?= $datos['familiar_ambiente_familiar'] ?? '' ?>">
    </div>

  </div>
</div>


<!-AREA SOCIAL->
<div class="card mb-4">
  <div class="card-header bg-secondary text-white fw-bold">
    ÁREA SOCIAL
  </div>

  <div class="card-body">

    <div class="mb-3">
      <label>Relación con compañeros</label>
      <select name="relacion_companeros" class="form-select">
        <option value="">Seleccione</option>
        <option value="Buena" <?= ($datos['relacion_companeros'] ?? '') === 'Buena' ? 'selected' : '' ?>>Buena</option>
        <option value="Regular" <?= ($datos['relacion_companeros'] ?? '') === 'Regular' ? 'selected' : '' ?>>Regular</option>
        <option value="Mala" <?= ($datos['relacion_companeros'] ?? '') === 'Mala' ? 'selected' : '' ?>>Mala</option>
      </select>
    </div>

    <div class="mb-3">
      <label>¿Por qué?</label>
      <input type="text"
             name="motivo_companeros"
             class="form-control"
             value="<?= $datos['motivo_companeros'] ?? '' ?>">
    </div>

    <div class="mb-3">
      <label>¿Cómo es tu relación con tus amigos?</label>
      <input type="text"
             name="relacion_amigos"
             class="form-control"
             value="<?= $datos['relacion_amigos'] ?? '' ?>">
    </div>

    <div class="grid-2 mb-3">
      <div>
        <label>¿Tienes pareja?</label>
        <select name="pareja" class="form-select">
          <option value="">Seleccione</option>
          <option value="Sí" <?= ($datos['pareja'] ?? '') === 'Sí' ? 'selected' : '' ?>>Sí</option>
          <option value="No" <?= ($datos['pareja'] ?? '') === 'No' ? 'selected' : '' ?>>No</option>
        </select>
      </div>

      <div>
        <label>¿Cómo es tu relación con tu pareja?</label>
        <input type="text"
               name="relacion_pareja"
               class="form-control"
               value="<?= $datos['relacion_pareja'] ?? '' ?>">
      </div>
    </div>

    <div class="mb-3">
      <label>¿Cómo es tu relación con los profesores?</label>
      <input type="text"
             name="relacion_profesores"
             class="form-control"
             value="<?= $datos['relacion_profesores'] ?? '' ?>">
    </div>

    <div class="mb-3">
      <label>¿Cómo es tu relación con las autoridades académicas?</label>
      <input type="text"
             name="relacion_autoridades"
             class="form-control"
             value="<?= $datos['relacion_autoridades'] ?? '' ?>">
    </div>

    <div class="grid-2">
      <div>
        <label>¿Qué haces en tu tiempo libre?</label>
        <input type="text"
               name="tiempo_libre"
               class="form-control"
               value="<?= $datos['tiempo_libre'] ?? '' ?>">
      </div>

      <div>
        <label>¿Cuál es tu actividad recreativa?</label>
        <input type="text"
               name="actividad_recreativa"
               class="form-control"
               value="<?= $datos['actividad_recreativa'] ?? '' ?>">
      </div>
    </div>

  </div>
</div>
<!-- CARACTERISTICAS PERSONALES -->
<div class="card mb-4">
  <div class="card-header bg-danger text-white fw-bold">
    CARACTERÍSTICAS PERSONALES (MADUREZ Y EQUILIBRIO)
  </div>

  <div class="card-body tabla-psico">

    <table class="tabla-psico-table">
      <thead>
        <tr>
          <th>Autopercepción</th>
          <th>No</th>
          <th>Poco</th>
          <th>Frecuente</th>
          <th>Mucho</th>
          <th>Observaciones</th>
        </tr>
      </thead>

      <tbody>
        <?php
        $items = [
          'puntual','timido','alegre','agresivo','abierto',
          'reflexivo','constante','optimista','impulsivo',
          'silencioso','generoso','inquieto','cambios_humor',
          'dominante','egoista','sumiso','confiado',
          'imaginativo','iniciativa','sociable','responsable',
          'perseverante','motivado','activo','independiente'
        ];

        foreach ($items as $item):
          $valor = $datos[$item] ?? '';
          $obs   = $datos[$item.'_obs'] ?? '';
        ?>
          <tr>
            <td><?= ucfirst(str_replace('_',' ', $item)) ?></td>

            <?php foreach (['no','poco','frecuente','mucho'] as $op): ?>
              <td class="text-center">
                <input type="radio"
                       name="<?= $item ?>"
                       value="<?= $op ?>"
                       <?= $valor === $op ? 'checked' : '' ?>>
              </td>
            <?php endforeach; ?>

            <td>
              <input type="text"
                     name="<?= $item ?>_obs"
                     class="form-control"
                     value="<?= htmlspecialchars($obs) ?>">
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

  </div>
</div>


<!-- AREA PSICOPEDAGOGICA-->
<div class="card mb-4">
  <div class="card-header bg-primary text-white fw-bold">
    ÁREA PSICOPEDAGÓGICA
  </div>

  <div class="card-body">

    <div class="grid-2 mb-3">
      <div>
        <label>¿Cómo te gustaría ser?</label>
        <input type="text"
               name="psico[ideal]"
               class="form-control"
               value="<?= $datos['psico_ideal'] ?? '' ?>">
      </div>

      <div>
        <label>¿Recibes ayuda en casa para tareas?</label>
        <input type="text"
               name="psico[ayuda_tareas]"
               class="form-control"
               value="<?= $datos['psico_ayuda_tareas'] ?? '' ?>">
      </div>
    </div>

    <div class="grid-2 mb-3">
      <div>
        <label>Problemas personales que influyen en tus estudios</label>
        <input type="text"
               name="psico[problemas]"
               class="form-control"
               value="<?= $datos['psico_problemas'] ?? '' ?>">
      </div>

      <div>
        <label>Rendimiento escolar</label>
        <input type="text"
               name="psico[rendimiento]"
               class="form-control"
               value="<?= $datos['psico_rendimiento'] ?? '' ?>">
      </div>
    </div>

    <div class="mb-3">
      <label>Asignaturas del semestre actual</label>
      <input type="text"
             name="psico[asignaturas_actuales]"
             class="form-control"
             value="<?= $datos['psico_asignaturas_actuales'] ?? '' ?>">
    </div>

    <div class="grid-2 mb-3">
      <div>
        <label>Asignatura preferida y por qué</label>
        <input type="text"
               name="psico[favorita]"
               class="form-control"
               value="<?= $datos['psico_favorita'] ?? '' ?>">
      </div>

      <div>
        <label>Asignatura en la que sobresales</label>
        <input type="text"
               name="psico[sobresaliente]"
               class="form-control"
               value="<?= $datos['psico_sobresaliente'] ?? '' ?>">
      </div>
    </div>

    <div class="grid-2 mb-3">
      <div>
        <label>Asignatura que te desagrada</label>
        <input type="text"
               name="psico[desagrada]"
               class="form-control"
               value="<?= $datos['psico_desagrada'] ?? '' ?>">
      </div>

      <div>
        <label>Asignatura con menor promedio</label>
        <input type="text"
               name="psico[bajo_promedio]"
               class="form-control"
               value="<?= $datos['psico_bajo_promedio'] ?? '' ?>">
      </div>
    </div>

    <div class="grid-2 mb-3">
      <div>
        <label>Motivo de ingreso al Tecnológico</label>
        <input type="text"
               name="psico[motivo_tecnologico]"
               class="form-control"
               value="<?= $datos['psico_motivo_tecnologico'] ?? '' ?>">
      </div>

      <div>
        <label>Promedio general anterior</label>
        <input type="text"
               name="psico[promedio]"
               class="form-control"
               value="<?= $datos['psico_promedio'] ?? '' ?>">
      </div>
    </div>

    <div class="mb-3">
      <label>¿Tienes materias reprobadas?</label>
      <input type="text"
             name="psico[reprobadas]"
             class="form-control"
             value="<?= $datos['psico_reprobadas'] ?? '' ?>">
    </div>

  </div>
</div>

<!-- PLAN DE VIDA Y CARRERA -->
<div class="card mb-4">
  <div class="card-header bg-primary text-white fw-bold">
    PLAN DE VIDA Y CARRERA
  </div>

  <div class="card-body">
    <div class="grid-2 mb-3">
      <div>
        <label>Planes inmediatos</label>
        <input type="text"
               name="vida_planes"
               class="form-control"
               value="<?= $datos['vida_planes'] ?? '' ?>">
      </div>

      <div>
        <label>Metas en la vida</label>
        <input type="text"
               name="vida_metas"
               class="form-control"
               value="<?= $datos['vida_metas'] ?? '' ?>">
      </div>
    </div>

    <div class="mb-3">
      <label>Nombre del entrevistador</label>
      <input type="text"
             name="vida_entrevistador"
             class="form-control"
             value="<?= $datos['vida_entrevistador'] ?? '' ?>">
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

