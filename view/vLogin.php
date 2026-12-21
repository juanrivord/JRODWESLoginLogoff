<!-- Formulario de acceso a la aplicacion por inicio de sesion -->
 <h2>Log - in</h2>
    </header>
<main>
<form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post" name="formulario" novalidate>

            <label for="usuario">Usuario:</label>
            <input type="text" name="usuario" id="usuario" value="<?php echo !empty($_REQUEST["usuario"]) ? $_REQUEST["usuario"] : '' ?>" />

            <?php echo !empty($aError["usuario"]) ? "<span style='color:red;'>" . $aError['usuario'] . "</span>" : '' ?>

            <label for="contrasena">Contraseña:</label>
            <input type="password" name="contrasena" id="contrasena" value="<?php echo !empty($_REQUEST["contrasena"]) ? $_REQUEST["contrasena"] : '' ?>" />

            <?php echo !empty($aError["contrasena"]) ? "<span style='color:red;'>" . $aError['contrasena'] . "</span>" : '' ?>

            <br />

            <?php echo isset($usuarioEncontrado) && !$usuarioEncontrado ? "<span style='color:red;'>Usuario no encontrado, nombre de usuario o contrasena incorrecta</span>" : '' ?>

            <input type="submit" name="entrar" id="entrar" class="btn btn-login" value="Log in" />
            <input type="submit" name="cancelar" id="cancelar" class="btn btn-cancelar" value="Cancelar" />

        </form>