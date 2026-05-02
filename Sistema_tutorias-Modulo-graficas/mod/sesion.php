<?php
/**
 * Control de sesion del sistema
 *
 * Este script verifica y gestiona el estado de la sesion
 * del usuario dentro del Sistema_tutorias. Su funcion
 * principal es asegurar que solo los usuarios autenticados
 * puedan acceder a las secciones protegidas del sistema.
 *
 * Flujo de funcionamiento:
 * 1. Verifica si existe una sesion activa.
 * 2. Si no existe, inicia una nueva sesion.
 * 3. Comprueba si el usuario ha iniciado sesion.
 * 4. Si no existe usuario en sesion, redirige al login.
 * 5. Evita redireccion infinita cuando el usuario ya
 *    se encuentra en la pagina de inicio de sesion.
 *
 * @package Seguridad
 * @subpackage Sesion
 */

// Comprueba si no hay una sesion activa
if (session_status() == PHP_SESSION_NONE) {
    // Inicia la sesion si aun no esta iniciada
    session_start();
}

// Verifica si el usuario NO ha iniciado sesion
if (!isset($_SESSION['usuario_id'])) {
    // Evita redireccion infinita: solo redirige si NO estamos en la pagina de login
    $current_file = basename($_SERVER['PHP_SELF']); 
    
    if ($current_file !== 'index.php') {
        // Redirige al login si el usuario intenta acceder a otra pagina sin sesion
        header('Location: /Sistema_tutorias/index.php?m=usuarios&a=login');
        exit(); // Detiene la ejecucion del script despues de la redireccion
    }
}
?>