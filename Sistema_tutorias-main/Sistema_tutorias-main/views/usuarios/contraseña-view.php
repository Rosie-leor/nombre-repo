<?php
/**
 * ===========================================================
 * @file contrasena-view.php
 * -----------------------------------------------------------
 * Vista utilizada para permitir al usuario cambiar su
 * contrasena dentro del sistema de SISTEMA_TUTORIAS.
 *
 * La vista contiene un formulario donde el usuario
 * introduce su contrasena actual, una nueva contrasena
 * y la confirmacion de la nueva contrasena.
 *
 * Tambien muestra mensajes de exito o error dependiendo
 * del resultado del proceso.
 *
 * @var string $mensaje Mensaje informativo mostrado al usuario
 * @var string $tipo Tipo de mensaje (success o error)
 * ===========================================================
 */
?>

<?php
/**
 * HOJA DE ESTILOS
 * Se enlaza el archivo CSS utilizado para el estilo
 * del layout del alumno.
 */
?>

<!-- Se enlaza la hoja de estilos especifica para el layout del alumno -->
<link rel="stylesheet" href="/SISTEMA_TUTORIAS/public/assets/css/layout-alumno.css">

<?php
/**
 * CONTENEDOR PRINCIPAL
 * Contiene el formulario utilizado para cambiar
 * la contrasena del usuario.
 */
?>

<!-- Contenedor principal del formulario para cambiar contraseña -->
<div class="password-container">
  <h2>Cambiar contraseña</h2>

  <?php
  /**
   * MENSAJE DE RESULTADO
   * Si existe un mensaje generado por el sistema,
   * se muestra al usuario indicando exito o error.
   */
  ?>

  <!-- Muestra un mensaje si existe (exito o error) -->
  <?php if (!empty($mensaje)): ?>
    <div class="alert <?= $tipo === 'success' ? 'alert-success' : 'alert-error' ?>">
        <?= htmlspecialchars($mensaje) ?>
    </div>
  <?php endif; ?>

  <?php
  /**
   * FORMULARIO DE CAMBIO DE CONTRASENA
   * Permite al usuario enviar los datos necesarios
   * para actualizar su contrasena en el sistema.
   */
  ?>

  <!-- Formulario para cambiar la contraseña -->
  <form method="POST" class="form-password">

      <?php
      /**
       * CAMPO CONTRASENA ACTUAL
       * Campo donde el usuario introduce
       * su contrasena actual para validacion.
       */
      ?>

      <!-- Campo para la contraseña actual -->
      <label for="password_actual">Contraseña actual</label>
      <input type="password" id="password_actual" name="password_actual" placeholder="Ingresa tu contraseña actual" required>

      <?php
      /**
       * CAMPO NUEVA CONTRASENA
       * Campo donde el usuario define
       * la nueva contrasena.
       */
      ?>

      <!-- Campo para la nueva contraseña -->
      <label for="password_nueva">Nueva contraseña</label>
      <input type="password" id="password_nueva" name="password_nueva" maxlength="8" placeholder="Ingresa tu nueva contraseña" required>

      <?php
      /**
       * CAMPO CONFIRMACION CONTRASENA
       * Campo donde el usuario repite
       * la nueva contrasena para confirmacion.
       */
      ?>

      <!-- Campo para confirmar la nueva contraseña -->
      <label for="password_confirmar">Confirmar nueva contraseña</label>
      <input type="password" id="password_confirmar" name="password_confirmar" placeholder="Repite tu nueva contraseña" required>

      <?php
      /**
       * BOTON DE ENVIO
       * Permite enviar el formulario para
       * guardar los cambios de contrasena.
       */
      ?>

      <!-- Boton para enviar el formulario -->
      <button type="submit">Guardar cambios</button>

  </form>
</div>