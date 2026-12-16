<?php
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
