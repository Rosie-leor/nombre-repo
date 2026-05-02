<?php
/**
 * ===========================================================
 * @file layout-coordinador-view.php
 * -----------------------------------------------------------
 * Layout principal utilizado para las vistas del modulo
 * coordinador dentro del sistema de SISTEMA_TUTORIAS.
 *
 * Este archivo define la estructura general de la interfaz
 * para el usuario coordinador, incluyendo el menu lateral,
 * encabezado superior, contenedor de contenido dinamico
 * y el pie de pagina del sistema.
 *
 * La vista especifica se carga dinamicamente mediante
 * la variable $section_view enviada desde el controlador.
 *
 * @var string $section_view Ruta de la vista que se cargara
 * @var string $_SESSION['nombre_usuario'] Nombre del usuario autenticado
 * ===========================================================
 */
?>

<!-- Incluir CSS general del layout de coordinador -->
<link rel="stylesheet" href="public/assets/css/layout-coordinador.css">

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">

  <!-- Configuracion responsive para dispositivos moviles -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Titulo mostrado en la pestaña del navegador -->
  <title>ITSAT - Tutorías</title>

  <!-- Bootstrap para estilos y componentes responsivos -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Boxicons para iconos -->
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

  <!-- CSS especifico del coordinador -->
  <link rel="stylesheet" href="public/assets/css/coordinador.css">

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  
</head>
<body>

  <!-- Incluir menu lateral del coordinador -->
  <?php include __DIR__ . '/../../mod/menu_coordinador.php'; ?>

  <!-- CONTENEDOR PRINCIPAL -->
  <div class="main-content" id="mainContent">

      <!-- Header o banner superior -->
      <div class="dashboard-header mb-4">

        <div class="header-box bg-white shadow-sm rounded p-3 d-flex align-items-center w-100">

          <!-- Logo institucional ITSAT -->
          <img src="/SISTEMA_TUTORIAS/public/assets/img/itsat.png" alt="Logo ITSAT" class="logo-login me-3">

          <!-- Mensaje de bienvenida con nombre del usuario -->
          <h2 class="m-0 text-dark">
            Bienvenido a la comunidad coordinador de SISTEMA_TUTORIAS, <?= htmlspecialchars($_SESSION['nombre_usuario'] ?? 'Usuario') ?>!
          </h2>

        </div>

      </div>

      <!-- CONTENIDO DINAMICO -->
      <div class="section-content text-center p-4">

        <!-- Se carga la vista especifica segun el controlador -->
        <?php if(isset($section_view)) include $section_view; ?>

      </div>

  </div>

  <!-- Footer comun del sistema -->
  <?php include_once __DIR__ . '/../../mod/footer.php'; ?>

  <!-- Scripts de Bootstrap y menu -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="public/assets/js/menu-toggle.js"></script>

</body>
</html>