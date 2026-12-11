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
 * @version Última revisión: 11/12/2026
 */
require_once 'config/configDBPDO.php'; // Constantes de conexion a la base de datos (HOST, USER, PASSWORD)
require_once 'core/231018libreriaValidacion.php'; // Libreria de validacion de formularios

// Si el usuario ya ha iniciado la sesion, lo redireccionamos al accesso privado
if (isset($_SESSION['usuarioJRODWESLoginLogoffTema5'])) {
    // header("Location: inicioPrivado.php");
    // exit;
}

// comprueba si el boton cancelar fue pulsado
if (isset($_REQUEST['cancelar'])) {
    // en caso de que si, vuelve al inicio publico
    $_SESSION['paginaEnCurso'] = 'inicioPublico';
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}


//Inicializacion de variables
$idioma = $_COOKIE['idioma'] ?? 'es/ES'; // Idioma actual, lo usa el layout para marcar la bandera activa
$entradaOK = true; // Variable que nos indica que todo va bien
$usuarioEncontrado = true; //Variable que nos indica si el usuario del login existe
//Array donde recogemos los mensajes de error
$aError = [
    'usuario' => "",
    'contrasena' => ""
];

// ------------------------------------------------------------------
// VALIDACION DEL FORMULARIO
// ------------------------------------------------------------------

// Comprueba si el boton login fue pulsado
if (isset($_REQUEST["login"])) {
    // Validar Entrada
    $aError["usuario"] = validacionFormularios::comprobarAlfaNumerico($_REQUEST["usuario"], 1000, 1, 1);
    // utilizar para la creacion de la contrasena, no la validacion
    //$aError["contrasena"] = validacionFormularios::validarPassword($passwd, $maximo, $minimo, $tipo, $obligatorio);
    $aError["contrasena"] = validacionFormularios::comprobarAlfaNumerico($_REQUEST["contrasena"], 1000, 1, 1);

    // Validar espacios en el usuario
    if (preg_match('/\s/', $_REQUEST['usuario'] ?? '')) {
        $aError['usuario'] = "El usuario no puede contener espacios en blanco.";
    }

    // Validar espacios en la contrasena
    if (preg_match('/\s/', $_REQUEST['contrasena'] ?? '')) {
        $aError['contrasena'] = "La contraseña no puede contener espacios en blanco.";
    }

    // Si hay algun mensaje de error, la entrada no es correcta
    foreach ($aError as $value) {
        if (!empty($value)) {
            $entradaOK = false;
        }
    }
}
// El formulario no se ha enviado nunca
else {
    $entradaOK = false;
}

// ------------------------------------------------------------------
// TRATAMIENTO: COMPROBACION DEL USUARIO EN LA BASE DE DATOS
// ------------------------------------------------------------------

// si los datos estan bien,
// comprueba si el usuario existe en la base de datos
if ($entradaOK) {
    try {

        $miDB = new PDO(HOST, USER, PASSWORD); // Conexion PDO con la base de datos

        // Consulta del usuario con su contraseña cifrada SHA2(usuario + contraseña)
        $sqlSelect = <<<sql
                SELECT * FROM T01_Usuario
                WHERE T01_CodUsuario = :codUsuario and T01_Password = SHA2(:password,256)
                sql;
        $selectUsuarioContrasena = $miDB->prepare($sqlSelect);
        // trim elimina espacios antes y despues del texto
        $selectUsuarioContrasena->execute([
            ':codUsuario' => trim($_REQUEST["usuario"]),
            ':password' => trim($_REQUEST["usuario"] . $_REQUEST["contrasena"])
        ]);

        if ($selectUsuarioContrasena->rowCount() != 1) {
            $usuarioEncontrado = false;
        } else {
            //actualizamos los datos del usuario
            $actualizarUsuario = $miDB->prepare(
                "UPDATE T01_Usuario
                            SET T01_NumConexiones = T01_NumConexiones + 1,
                                T01_FechaHoraUltimaConexion = NOW()
                            WHERE T01_CodUsuario = :usuarioUpdate"
            );
            $actualizarUsuario->execute([':usuarioUpdate' => $_REQUEST["usuario"]]);

            //creamos el objeto usuario
            $aUsuario = $selectUsuarioContrasena->fetch(); // Array con los datos del usuario que ha iniciado sesion
            // Guardamos en la sesion los datos requeridos para la vista privada en
            $_SESSION['usuarioJRODWESLoginLogoffTema5'] = $aUsuario;

            // Cerramos conexion y redirigimos al area privada
            unset($miDB);
            $_SESSION['paginaEnCurso'] = 'inicioPrivado';
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }
    } catch (PDOException $miExceptionPDO) {
        echo "<h3 style='margin-top:0;'>Error en la base de datos.</h3>";
        echo "<p><b>Mensaje:</b> " . $miExceptionPDO->getMessage() . "</p>";
        echo "<p><b>Código:</b> " . $miExceptionPDO->getCode() . "</p>";
    } finally {
        unset($miDB);
    }
}

require_once $aVistas['layout'];
?>