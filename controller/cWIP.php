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

// comprueba si el boton volver fue pulsado
if (isset($_REQUEST['btnVolver'])) {
    // en caso de que si, vuelve al inicio privado
    $_SESSION['paginaEnCurso'] = 'inicioPrivado';
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}
require_once $aVistas['layout'];
?>
