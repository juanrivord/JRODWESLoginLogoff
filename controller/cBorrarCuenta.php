<?php
/**
 * Proyecto Login Logoff Tema 6 - Borrar cuenta.
 *
 * Pagina pendiente de desarrollar, de momento solo tiene la navegacion.
 *
 * @author Juan Rivera Ordóñez
 * @since 16/12/2026
 * @version Última revisión: 16/12/2026
 */

// comprueba si el boton volver fue pulsado
if (isset($_REQUEST['btnVolver'])) {
    $_SESSION['paginaEnCurso'] = 'miCuenta';
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

if (isset($_REQUEST['btnBorrar'])) {
    $_SESSION['paginaEnCurso'] = 'inicioPublico';
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

require_once $aVistas['layout'];
?>
