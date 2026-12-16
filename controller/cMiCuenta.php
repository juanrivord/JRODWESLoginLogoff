<?php
/**
 * Proyecto Login Logoff Tema 6 - WIP.
 *
 *
 * @author Juan Rivera Ordóñez
 * @since 16/12/2026
 * @version Última revisión: 16/12/2026
 */
require_once 'config/configDBPDO.php'; // Constantes de conexion a la base de datos (HOST, USER, PASSWORD)
require_once 'core/231018libreriaValidacion.php'; // Libreria de validacion de formularios

// comprueba si el boton aplicar cambios fue pulsado
if (isset($_REQUEST['btnAplicar'])) {
    // en caso de que si, vuelve al inicio privado
    $_SESSION['paginaEnCurso'] = 'inicioPrivado';
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}
// comprueba si el boton cambiar password fue pulsado
if (isset($_REQUEST['btnCambiarPassword'])) {
    // en caso de que si, va a cambiar contraseña
    $_SESSION['paginaEnCurso'] = 'cambiarPassword';
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// Comprueba si el boton cancelar fue pulsado
if (isset($_REQUEST['btnCancelar'])) {
    // en caso de que si, vuelve al inicio privado
    $_SESSION['paginaEnCurso'] = 'inicioPrivado';
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// Comprueba si el boton eliminar cuenta fue pulsado
if (isset($_REQUEST['btnEliminarCuenta'])) {
    // en caso de que si, va a borrar cuenta
    $_SESSION['paginaEnCurso'] = 'borrarCuenta';
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

require_once $aVistas['layout'];
?>
