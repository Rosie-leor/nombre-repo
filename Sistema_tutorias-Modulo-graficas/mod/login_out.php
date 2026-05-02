<?php
/**
 * Archivo de cierre de sesion del sistema
 *
 * Este script se encarga de finalizar la sesion activa del usuario.
 * El proceso incluye la eliminacion de todas las variables de sesion,
 * la destruccion completa de la sesion y la redireccion al modulo
 * de inicio de sesion del sistema.
 *
 * Flujo de ejecucion:
 * 1. Iniciar la sesion actual
 * 2. Limpiar todas las variables almacenadas en la sesion
 * 3. Destruir la sesion del servidor
 * 4. Redirigir al login del sistema
 *
 * Este archivo es utilizado para cerrar sesion desde cualquier
 * rol del sistema (alumno, maestro, tutor o coordinador).
 *
 * @package SistemaTutorias
 * @subpackage Autenticacion
 */

session_start();        // Inicia la sesion
$_SESSION = array();    // Limpia todas las variables de sesion
session_destroy();      // Destruye la sesion

/**
 * Redireccion al modulo de autenticacion
 *
 * Despues de destruir la sesion el usuario es enviado
 * nuevamente al controlador de usuarios para mostrar
 * la vista de inicio de sesion.
 */
header('Location: /Sistema_tutorias/index.php?m=usuarios&a=login');
exit();
?>