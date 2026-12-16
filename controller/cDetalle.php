<?php
/**
 * Proyecto Login Logoff Tema 6 - Inicio de sesion.
 *
 * Formulario de login. Valida el usuario y la contraseña, comprueba en la base de datos
 * que el usuario existe, actualiza su numero de conexiones y su ultima conexion,
 * lo guarda en la sesion y lo redirige al inicio privado.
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

// Array asociativo que agrupa todas las variables superglobales de PHP
$aSuperglobales = [
    '$_SESSION' => $_SESSION,
    '$_COOKIE'  => $_COOKIE,
    '$_SERVER'  => $_SERVER,
    '$_REQUEST' => $_REQUEST,
    '$_GET'     => $_GET,
    '$_POST'    => $_POST,
    '$_FILES'   => $_FILES,
    '$_ENV'     => $_ENV
];

// PHPINFO()
// Aqui me encuentro con un problema: cuando saco phpinfo() los estilos de mi pagina los modifica completamente, porque tiene su propio <style>
// Mi solucion es encapsular el html que genera el phpinfo con la funcion ob_start y ob_get_clean, una vez hecho eso, extraigo el contenido unicamente
// de <body> con preg_replace y lo muestro en un <div> a parte.

// ob_start atrapa el html que genera el phpinfo
ob_start();
phpinfo();
$phpinfo = ob_get_clean(); // HTML completo generado por phpinfo()

// Extraigo el contenido de las etiquetas <body> unicamente
$phpinfo = preg_replace('%^.*<body>(.*)</body>.*$%ms', '$1', $phpinfo);

// Informacion encontrada en:
// Comportamiento de phpinfo() y control de salida: https://www.php.net/manual/en/outcontrol.output-buffering.php
// Como encapsular el <style> y cambiarlo https://stackoverflow.com/questions/52865732/how-to-embed-phpinfo-within-a-page-without-affecting-that-pages-css-styles

require_once $aVistas['layout'];
?>
