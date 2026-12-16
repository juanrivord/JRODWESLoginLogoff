<?php
// ------------------------------------------------------------------
// DECLARACION E INICIALIZACION DE VARIABLES
// ------------------------------------------------------------------
$weekTime = 7 * 24 * 60 * 60; // 604800 segundos son una semana (duracion de la cookie de idioma)
$idiomasValidos = ['es/ES', 'en/GB', 'pt/PT']; // Idiomas que admite la aplicacion, el primero es el idioma por defecto

// ------------------------------------------------------------------
// GESTION DE LA COOKIE DE IDIOMA
// ------------------------------------------------------------------

// Si se ha pulsado una bandera, guardamos el idioma elegido en la cookie
if (isset($_REQUEST['idioma']) && in_array($_REQUEST['idioma'], $idiomasValidos)) {
    setcookie('idioma', $_REQUEST['idioma'], time() + $weekTime);
    header('Location: ' . $_SERVER['PHP_SELF']); // recargamos para que $_COOKIE tenga el valor nuevo
    exit;
}

// Si no existe la cookie, ponemos español por defecto
if (!isset($_COOKIE['idioma'])) {
    setcookie('idioma', $idiomasValidos[0], time() + $weekTime);
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

$idioma = $_COOKIE['idioma']; // Idioma actual guardado en la cookie, se usa para marcar la bandera activa

// ------------------------------------------------------------------
// NAVEGACION: BOTONES DE LOGIN Y REGISTRO
// ------------------------------------------------------------------

// Comprueba si el boton iniciar sesion fue pulsado
if (isset($_REQUEST['btnLogin'])) {
    $_SESSION['paginaEnCurso'] = 'login';
    header('Location: ' . $_SERVER['PHP_SELF']); // recargamos para que el index cargue el controlador del login
    exit;
}

// Comprueba si el boton registrarse fue pulsado
if (isset($_REQUEST['btnSignIn'])) {
    $_SESSION['paginaEnCurso'] = 'registro';
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}


require_once $aVistas['layout'];
?>
