<?php
/**
 * Funciones de encriptacion y validacion de contrasenas
 *
 * Este archivo contiene funciones auxiliares utilizadas
 * para generar hashes seguros de contrasenas y validar
 * si una contrasena en texto plano coincide con el hash
 * almacenado en la base de datos.
 *
 * Utiliza las funciones nativas password_hash y
 * password_verify de PHP.
 *
 * @package Seguridad
 */


/**
 * Genera un hash seguro de una contrasena
 *
 * Esta funcion recibe una cadena en texto plano
 * y devuelve un hash seguro utilizando el algoritmo
 * definido por PASSWORD_DEFAULT.
 *
 * El resultado puede almacenarse en la base de datos
 * para proteger las contrasenas de los usuarios.
 *
 * @param string $cadena Contrasena en texto plano
 * @return string Hash seguro de la contrasena
 */
function encriptar($cadena){
    // password_hash genera un hash seguro y aleatorio
    return password_hash($cadena, PASSWORD_DEFAULT);
}


/**
 * Valida una contrasena contra un hash almacenado
 *
 * Esta funcion compara una contrasena en texto plano
 * con el hash previamente almacenado en la base de datos.
 * Utiliza la funcion password_verify de PHP.
 *
 * @param string $cadena Contrasena en texto plano
 * @param string $hash Hash almacenado en base de datos
 * @return bool Retorna true si coinciden o false si no
 */
function validar($cadena, $hash){
    // password_verify compara la contrasena con el hash
    if (password_verify($cadena, $hash)) {
        return true;
    } else {
        return false;
    }
}
?>