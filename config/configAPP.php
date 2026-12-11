<?php
/**
 * @author Juan Rivera Ordóñez
 * @since 11/12/2026
 * Configuración de la aplicación LoginLogoff.
 * Relaciona el nombre de cada página con su controlador y con su vista.
 * Las rutas son relativas a indexLoginLogoff.php, porque todo se ejecuta desde él.
 */

// Controladores de la aplicación: el controlador principal carga el de la página en curso
$aControladores = [
    'inicioPublico' => 'controller/cInicioPublico.php'
];

// Vistas de la aplicación: el layout es común y dentro carga la vista de la página en curso
$aVistas = [
    'layout' => 'view/Layout.php',
    'inicioPublico' => 'view/vInicioPublico.php'
];
?>