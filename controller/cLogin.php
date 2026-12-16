<?php
/**
 * Proyecto Login Logoff Tema 6 - Inicio de sesion.
 *
 * Formulario de login. Valida el usuario y la contraseña, comprueba en la base de datos
 * que el usuario existe, actualiza su numero de conexiones y su ultima conexion,
 * lo guarda en la sesion y lo redirige al inicio privado.
 *
 * @author Juan Rivera Ordóñez
 * @since 11/12/2026
 * @version Última revisión: 16/12/2026
 */
require_once 'config/configDBPDO.php'; // Constantes de conexion a la base de datos (HOST, USER, PASSWORD)
require_once 'core/231018libreriaValidacion.php'; // Libreria de validacion de formularios

//  Si el usuario ya ha iniciado la sesion, lo redireccionamos al accesso privado
// if (isset($_SESSION['usuarioJRODWESLoginLogoffTema5'])) {
//      header("Location: inicioPrivado.php");
//      exit;
// }

// comprueba si el boton cancelar fue pulsado
if (isset($_REQUEST['cancelar'])) {
    // en caso de que si, vuelve al inicio publico
    $_SESSION['paginaEnCurso'] = 'inicioPublico';
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// comprueba si el boton login fue pulsado
if (isset($_REQUEST['login'])) {
    // en caso de que si, viaja al inicio Privado
    $_SESSION['paginaEnCurso'] = 'inicioPrivado';
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

require_once $aVistas['layout'];
?>