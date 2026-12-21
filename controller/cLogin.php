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
 * @version Última revisión: 21/12/2026
 */
require_once 'config/configDBPDO.php'; // Constantes de conexion a la base de datos (HOST, USER, PASSWORD)
require_once 'core/231018libreriaValidacion.php'; // Libreria de validacion de formularios

// Si el usuario ya ha iniciado la sesion, lo redireccionamos al accesso privado
if (isset($_SESSION['usuarioJRODWESLoginLogoff'])) {
    // en caso de que si, vuelve al inicio privado
    $_SESSION['paginaEnCurso']='inicioPrivado';
    header("Location: indexLoginLogoff.php");
    exit;
}

// comprueba si el boton cancelar fue pulsado
if (isset($_REQUEST['cancelar'])) {
    // en caso de que si, vuelve al inicio publico
    $_SESSION['paginaEnCurso'] = 'inicioPublico';
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

$entradaOK = true; //Variable que nos indica que todo va bien
$oUsuario = null; // Variable para instanciar el objeto usuario
$aErrores = [  //Array donde recogemos los mensajes de error
    'nombre' => '', 
    'contrasena'=>''
];

$aRespuestas=[ //Array donde recogeremos la respuestas correctas (si $entradaOK)
    'nombre' => '',  
    'contrasena'=>''
]; 

//Para cada campo del formulario: Validar entrada y actuar en consecuencia
if (isset($_REQUEST["entrar"])) {//Código que se ejecuta cuando se envía el formulario

    // Validamos los datos del formulario
    $aErrores['usuario']= validacionFormularios::comprobarAlfabetico($_REQUEST['usuario'],100,0,1,);
    $aErrores['contrasena'] = validacionFormularios::validarPassword($_REQUEST['contrasena'],20,4,2);
    
    foreach($aErrores as $campo => $valor){
        if(!empty($valor)){ // Comprobar si el valor es válido
            $entradaOK = false;
        } 
    }
    
    if ($entradaOK) {
        $oUsuario = UsuarioPDO::validarUsuario($_REQUEST['usuario'], $_REQUEST['contrasena']);

        // si no esta en la BBDD ponemos a false
        if (!isset($oUsuario)) {
            $entradaOK = false;
        }
    }
    
} else {//Código que se ejecuta antes de rellenar el formulario
    $entradaOK = false;
}

// Si la validación de datos es correcta comprobamos si está en la BBDD
if ($entradaOK) {

    $oUsuario = UsuarioPDO::registrarUltimaConexion($oUsuario);
    
    $_SESSION['usuarioJRODWESLoginLogoff'] = $oUsuario;

    $_SESSION['paginaEnCurso'] = 'inicioPrivado';
    header('Location: indexLoginLogoff.php');
    exit;

}

require_once $aVistas['layout'];
?>