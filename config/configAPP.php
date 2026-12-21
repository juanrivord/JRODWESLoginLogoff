<?php
/**
 * @author Juan Rivera Ordóñez
 * @since 11/12/2026
 * @version Última revisión: 16/12/2026
 * Configuración de la aplicación LoginLogoff.
 * Relaciona el nombre de cada página con su controlador y con su vista.
 * Las rutas son relativas a indexLoginLogoff.php, porque todo se ejecuta desde él.
 */

// Configuracion para ver los errores mientras amor no lo configura ella
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

require_once 'core/231018libreriaValidacion.php';
require_once 'configDBPDO.php';
require_once 'model/DB.php';
require_once 'model/DBPDO.php';
require_once 'model/Usuario.php';
require_once 'model/UsuarioDB.php';
require_once 'model/UsuarioPDO.php';

// Zona horaria de la aplicacion: si no es la de Madrid, la establecemos
if (date_default_timezone_get()!="Europe/Madrid") date_default_timezone_set("Europe/Madrid");

// Controladores de la aplicación: el controlador principal carga el de la página en curso
$aControladores = [
    'inicioPublico' => 'controller/cInicioPublico.php',
    'login' => 'controller/cLogin.php',
    'inicioPrivado' => 'controller/cInicioPrivado.php',
    'detalle' => 'controller/cDetalle.php',
    'miCuenta' => 'controller/cMiCuenta.php',
    'registro' => 'controller/cRegistro.php',
    'borrarCuenta' => 'controller/cBorrarCuenta.php',
    'cambiarPassword' => 'controller/cCambiarPassword.php',
    'wip' => 'controller/cWIP.php'
];

// Vistas de la aplicación: el layout es común y dentro carga la vista de la página en curso
$aVistas = [
    'layout' => 'view/Layout.php',
    'inicioPublico' => 'view/vInicioPublico.php',
    'login' => 'view/vLogin.php',
    'inicioPrivado' => 'view/vInicioPrivado.php',
    'detalle' => 'view/vDetalle.php',
    'miCuenta' => 'view/vMiCuenta.php',
    'registro' => 'view/vRegistro.php',
    'borrarCuenta' => 'view/vBorrarCuenta.php',
    'cambiarPassword' => 'view/vCambiarPassword.php',
    'wip' => 'view/vWIP.php'
];

?>