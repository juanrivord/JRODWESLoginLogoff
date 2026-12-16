<?php
/**
 * Proyecto Login Logoff Tema 6 - index loginlogoff.
 *
 * Controlador principal de la aplicacion
 *
 * @author Juan Rivera Ordóñez
 * @since 11/12/2026
 * @version Última revisión: 11/12/2026
 */

// Configuración de la aplicación: Controladores y vistas
require_once 'config/configAPP.php';

session_start();

// La primera vez, o si la página guardada no existe, se empieza en el inicio público
if (!isset($_SESSION['paginaEnCurso']) || !isset($aControladores[$_SESSION['paginaEnCurso']])) {
    $_SESSION['paginaEnCurso'] = 'inicioPublico';
}

require_once $aControladores[$_SESSION['paginaEnCurso']];
?>
