<?php
/**
 * Proyecto Login Logoff - Inicio privado.
 *
 * Pagina principal del area privada. Saluda al usuario en el idioma guardado en la cookie
 * y da acceso a detalle, departamentos, editar perfil y cerrar sesion.
 *
 * @author Juan Rivera Ordóñez
 * @since 11/12/2026
 * @version Última revisión: 16/12/2026
 */

// Si el usuario no ha iniciado la sesion, lo echamos al login
// if (!isset($_SESSION['usuarioJRODWESLoginLogoffTema5'])) {
//     $_SESSION['paginaEnCurso'] = 'inicioPublico';
//     header('Location: ' . $_SERVER['PHP_SELF']);
//     exit;
// }

// ------------------------------------------------------------------
// NAVEGACION: BOTONES DEL AREA PRIVADA
// ------------------------------------------------------------------

// comprueba si el boton cerrar sesion fue pulsado
if (isset($_REQUEST['btnCerrarSesion'])) {
    $_SESSION['paginaEnCurso'] = 'inicioPublico';
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}
// comprueba si el boton entrar detalle fue pulsado
if (isset($_REQUEST['btnDetalle'])) {
    $_SESSION['paginaEnCurso'] = 'detalle';
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// comprueba si el boton editar perfil fue pulsado
if (isset($_REQUEST['btnEditarPerfil'])) {
    $_SESSION['paginaEnCurso'] = 'miCuenta';
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// comprueba si el boton departamentos fue pulsado
if (isset($_REQUEST['btnDepartamentos'])) {
    $_SESSION['paginaEnCurso'] = 'wip';
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// $idioma = $_COOKIE['idioma'] ?? 'es/ES'; // Idioma actual, lo usa el layout para marcar la bandera activa

require_once $aVistas['layout'];
?>