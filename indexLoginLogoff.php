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

$weekTime = 7 * 24 * 60 * 60; // 604800 segundos son una semana (duracion de la cookie de idioma)
$idiomasValidos = ['es/ES', 'en/GB', 'pt/PT']; // Idiomas que admite la aplicacion, el primero es el idioma por defecto

// Si se ha pulsado una bandera, guardamos el idioma elegido en la cookie
if (isset($_REQUEST['idioma']) && in_array($_REQUEST['idioma'], $idiomasValidos)) {
    setcookie('idioma', $_REQUEST['idioma'], time() + $weekTime);
    header('Location: ' . $_SERVER['PHP_SELF']); // recargamos para que $_COOKIE tenga el valor nuevo
    exit;
}

$idioma = $_COOKIE['idioma'] ?? ''; // Idioma actual, lo usa el layout para marcar la bandera activa

// Si no existe la cookie o su valor no es valido, ponemos español por defecto
if (!in_array($idioma, $idiomasValidos)) {
    $idioma = $idiomasValidos[0];
    setcookie('idioma', $idioma, time() + $weekTime);
}

require_once $aControladores[$_SESSION['paginaEnCurso']];
?>
