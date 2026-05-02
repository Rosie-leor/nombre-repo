<?php
/**
 * ===========================================================
 * @file login-view.php
 * -----------------------------------------------------------
 * Vista encargada de mostrar el formulario de inicio
 * de sesion del sistema de SISTEMA_TUTORIAS.
 *
 * Permite al usuario autenticarse ingresando:
 * - Nombre de usuario
 * - Contrasena
 * - Tipo de usuario dentro del sistema
 *
 * El formulario envia la informacion al controlador
 * encargado de validar las credenciales.
 * ===========================================================
 */
?>

<!DOCTYPE html>
<html lang="es">
<head>

  <?php
  /**
   * CONFIGURACION DEL DOCUMENTO
   * Define la codificacion de caracteres y
   * la configuracion para dispositivos moviles.
   */
  ?>

  <!-- Configuracion del documento -->
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Sistema de Tutorías</title>

  <?php
  /**
   * LIBRERIA DE ESTILOS
   * Se carga Bootstrap para el diseno visual
   * y componentes responsivos.
   */
  ?>

  <!-- Enlace a Bootstrap para estilos -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <?php
  /**
   * HOJA DE ESTILOS DEL LOGIN
   * Archivo CSS personalizado para el
   * diseno de la pantalla de inicio de sesion.
   */
  ?>

  <!-- Hoja de estilos propia del login -->
  <link rel="stylesheet" href="/SISTEMA_TUTORIAS/public/assets/css/login.css">
</head>
<body>

<?php
/**
 * CONTENEDOR PRINCIPAL
 * Estructura centrada vertical y horizontalmente
 * que contiene la tarjeta del formulario de login.
 */
?>

<!-- Contenedor principal centrado vertical y horizontalmente -->
<div class="container">
  <div class="row justify-content-center align-items-center vh-100">
    <div class="col-md-4">
      <div class="card login-card p-4 shadow-lg">

        <?php
        /**
         * ENCABEZADO DEL LOGIN
         * Muestra el titulo del sistema y el
         * logo institucional.
         */
        ?>

        <!-- Encabezado del login con titulo y logo -->
        <div class="text-center mb-3">
          <h3 class="titulo-login">Sistema Tutorías</h3>
          <img src="/SISTEMA_TUTORIAS/public/assets/img/itsat.png" alt="Logo ITSAT" class="img-fluid logo-login" style="max-width:100px;">
        </div>

        <?php
        /**
         * MENSAJE DE BIENVENIDA
         * Texto informativo para indicar al usuario
         * que debe iniciar sesion para continuar.
         */
        ?>

        <!-- Mensaje de bienvenida -->
        <h4 class="text-center mb-2">Bienvenido </h4>
        <p class="text-center text-muted mb-4">Ingrese su cuenta para continuar</p>

        <?php
        /**
         * FORMULARIO DE AUTENTICACION
         * Permite al usuario ingresar sus credenciales
         * para acceder al sistema.
         */
        ?>

        <!-- Formulario de inicio de sesion -->
        <form action="?m=usuarios&a=login" method="POST">

          <?php
          /**
           * CAMPO USUARIO
           * Campo donde el usuario introduce
           * su nombre de usuario o correo.
           */
          ?>

          <!-- Campo para el nombre de usuario -->
          <div class="mb-3">
            <label for="username" class="form-label">Usuario</label>
            <input type="text" class="form-control" id="username" name="username" placeholder="Ingrese su usuario o correo" required>
          </div>

          <?php
          /**
           * CAMPO CONTRASENA
           * Campo donde el usuario introduce
           * su contrasena de acceso.
           */
          ?>

          <!-- Campo para la contraseña -->
          <div class="mb-3">
            <label for="password" class="form-label">Contraseña</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="Ingrese su contraseña" required>
          </div>

          <?php
          /**
           * SELECCION DE ROL
           * Permite al usuario seleccionar el
           * tipo de cuenta con la que accedera.
           */
          ?>

          <!-- Selector para elegir el tipo de usuario -->
          <div class="mb-3">
            <label for="tipo_usuario" class="form-label">Tipo de Usuario</label>
            <select class="form-select" id="tipo_usuario" name="tipo_usuario" required>
              <option value="" disabled selected>Seleccione su rol</option>
              <option value="alumno">Alumno</option>
              <option value="tutor">Tutor</option>
              <option value="maestro">Maestro</option>
              <option value="coordinador">Coordinador de Tutorías</option>
            </select>
          </div>

          <?php
          /**
           * BOTON DE ACCESO
           * Envia el formulario para iniciar sesion
           * en el sistema de SISTEMA_TUTORIAS.
           */
          ?>

          <!-- Boton para enviar el formulario -->
          <button type="submit" class="btn btn-primary w-100">Acceder</button>
        </form>

        <?php
        /**
         * SCRIPT DE BOOTSTRAP
         * Permite el funcionamiento de los
         * componentes interactivos del framework.
         */
        ?>

        <!-- Script de Bootstrap -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
      </div>
    </div>
  </div>
</div>

</body>
</html>